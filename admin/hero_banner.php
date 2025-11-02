<?php
session_start();
// Include database connection.
include '../config/db.php';

// Define the target upload directory
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- HANDLE FORM SUBMISSIONS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- Handle Content UPDATE ---
    if (isset($_POST['update_content'])) {
        $id_to_update = $_POST['edit_image_id'];
        $headline = !empty($_POST['headline']) ? trim($_POST['headline']) : null;
        $description = !empty($_POST['description']) ? trim($_POST['description']) : null;

        $stmt = $conn->prepare("UPDATE hero_images SET headline = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $headline, $description, $id_to_update);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Content updated successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error updating content: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
        header("Location: hero_banner.php");
        exit();
    }

    // --- Handle Image DELETION ---
    if (isset($_POST['delete_image'])) {
        $id_to_delete = $_POST['image_id'];
        $path_to_delete = $_POST['image_path'];

        $stmt = $conn->prepare("DELETE FROM hero_images WHERE id = ?");
        $stmt->bind_param("i", $id_to_delete);
        if ($stmt->execute()) {
            if (file_exists($path_to_delete)) {
                unlink($path_to_delete);
            }
            $_SESSION['message'] = "Image deleted successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error deleting record: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
        header("Location: hero_banner.php");
        exit();
    }

    // --- Handle Image UPLOAD (AJAX response) ---
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $imageFile = $_FILES['banner_image'];
        $imageName = uniqid() . '_' . basename($imageFile['name']);
        $targetPath = $uploadDir . $imageName;
        // The path stored in DB should be relative from the `hero.php` file's location
        $dbPath = 'uploads/' . $imageName;

        $headline = !empty($_POST['headline']) ? trim($_POST['headline']) : null;
        $description = !empty($_POST['description']) ? trim($_POST['description']) : null;

        if (move_uploaded_file($imageFile['tmp_name'], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO hero_images (image_path, headline, description) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $dbPath, $headline, $description);
            if ($stmt->execute()) {
                 $_SESSION['message'] = "New image uploaded successfully!";
                 $_SESSION['message_type'] = "success";
                 // Respond to AJAX request
                 echo json_encode(['success' => true]);
                 exit();
            } else {
                 $_SESSION['message'] = "Error saving to database: " . $conn->error;
                 $_SESSION['message_type'] = "error";
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Error uploading file.";
            $_SESSION['message_type'] = "error";
        }
        // Respond to AJAX request with an error
        echo json_encode(['success' => false, 'message' => $_SESSION['message']]);
        exit();
    }
}

// --- FETCH EXISTING IMAGES ---
$result = $conn->query("SELECT * FROM hero_images ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Hero Banners</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --lime-600: #65a30d;
            --lime-700: #4d7c0f;
            --lime-800: #3f6212;
            --green-50: #f0fdf4;
            --red-600: #dc2626;
            --red-700: #b91c1c;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --border-radius: 0.75rem;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--green-50);
            color: var(--gray-700);
            margin: 0;
            padding: 2rem;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid #d1fae5; }
        h1 { color: var(--lime-800); font-weight: 700; font-size: 2.25rem; display: flex; align-items: center; gap: 1rem; }
        h1 i { color: var(--lime-600); }
        .btn-add { background-color: var(--lime-600); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: var(--border-radius); cursor: pointer; font-size: 1rem; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem; box-shadow: var(--shadow); }
        .btn-add:hover { background-color: var(--lime-700); transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .image-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; }
        .image-card { background-color: #fff; border-radius: var(--border-radius); overflow: hidden; position: relative; box-shadow: var(--shadow); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column; }
        .image-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .image-card img { width: 100%; height: 200px; object-fit: cover; }
        .card-content { padding: 1.5rem; flex-grow: 1; }
        .card-content h4 { margin: 0 0 0.5rem 0; font-weight: 600; color: var(--lime-800); font-size: 1.125rem; }
        .card-content p { margin: 0; font-size: 0.9rem; color: var(--gray-500); line-height: 1.5; }
        .card-actions { position: absolute; top: 1rem; right: 1rem; display: flex; gap: 0.5rem; opacity: 0; transition: opacity 0.3s ease; }
        .image-card:hover .card-actions { opacity: 1; }
        .icon-btn { background-color: rgba(0,0,0,0.5); color: white; border: none; border-radius: 50%; width: 40px; height: 40px; cursor: pointer; font-size: 1rem; display: flex; justify-content: center; align-items: center; transition: all 0.3s ease; }
        .edit-btn { background-color: var(--lime-600); }
        .edit-btn:hover { background-color: var(--lime-700); transform: scale(1.1); }
        .delete-btn { background-color: var(--red-600); }
        .delete-btn:hover { background-color: var(--red-700); transform: scale(1.1); }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); justify-content: center; align-items: center; backdrop-filter: blur(5px); }
        .modal-content { background-color: #fff; padding: 2.5rem; border-radius: var(--border-radius); width: 90%; max-width: 500px; position: relative; box-shadow: var(--shadow-lg); }
        .modal-close { position: absolute; top: 1rem; right: 1rem; color: var(--gray-500); font-size: 1.5rem; cursor: pointer; }
        .modal-form h2 { margin-top: 0; margin-bottom: 1.5rem; text-align: center; font-weight: 600; color: var(--lime-800); }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem; box-sizing: border-box; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--lime-600); box-shadow: 0 0 0 3px rgba(101, 163, 13, 0.15); }
        .btn-submit { width: 100%; margin-top: 1rem; padding: 0.875rem; background-color: var(--lime-600); color: white; border: none; border-radius: 0.5rem; cursor: pointer; font-size: 1.125rem; font-weight: 600; transition: background-color 0.3s ease; }
        .btn-submit:hover:not(:disabled) { background-color: var(--lime-700); }
        .btn-submit:disabled { background-color: var(--gray-500); cursor: not-allowed; }
        .message { padding: 1rem; margin-bottom: 2rem; border-radius: var(--border-radius); color: white; text-align: center; }
        .message.success { background-color: var(--lime-600); }
        .message.error { background-color: var(--red-600); }
        .upload-suggestion { background-color: #e0f2fe; border-left: 4px solid #38bdf8; padding: 1rem; margin-bottom: 1rem; font-size: 0.9rem; color: #075985; }
        
        /* Upload Progress Styles */
        #uploadProgressContainer { display: none; align-items: center; gap: 1rem; margin-top: 1rem; }
        .progress-spinner {
            width: 40px; height: 40px;
            border: 4px solid #f3f3f3; border-top: 4px solid var(--lime-600);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        #progressText { font-weight: 600; color: var(--lime-800); }
    </style>
</head>
<body>
    <div class="container">
        <header class="header" data-aos="fade-down">
            <h1><i class="fas fa-images"></i> Manage Hero Banners</h1>
            <button class="btn-add" id="addBannerBtn"><i class="fas fa-plus"></i> Add New Banner</button>
        </header>

        <?php if (isset($_SESSION['message'])) { echo '<div class="message ' . $_SESSION['message_type'] . '">' . $_SESSION['message'] . '</div>'; unset($_SESSION['message'], $_SESSION['message_type']); } ?>

        <div class="image-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="image-card" data-aos="fade-up">
                        <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="Banner Image">
                        <div class="card-content">
                            <h4><?php echo htmlspecialchars($row['headline'] ?: 'No Headline'); ?></h4>
                            <p><?php echo htmlspecialchars($row['description'] ?: 'No description provided.'); ?></p>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn edit-btn" title="Edit Content"
                                data-id="<?php echo $row['id']; ?>"
                                data-headline="<?php echo htmlspecialchars($row['headline']); ?>"
                                data-description="<?php echo htmlspecialchars($row['description']); ?>">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form method="POST" action="hero_banner.php" onsubmit="return confirm('Are you sure you want to delete this banner?');" style="display:inline;">
                                <input type="hidden" name="image_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="image_path" value="../<?php echo htmlspecialchars($row['image_path']); ?>">
                                <button type="submit" name="delete_image" class="icon-btn delete-btn" title="Delete Image">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No banners found. Click "Add New Banner" to get started!</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Banner Modal -->
    <div id="addBannerModal" class="modal">
        <div class="modal-content">
            <span class="modal-close add-modal-close">&times;</span>
            <form id="uploadForm" action="hero_banner.php" method="POST" enctype="multipart/form-data" class="modal-form">
                <h2>Upload New Banner</h2>
                <div class="upload-suggestion">
                    <i class="fas fa-info-circle"></i> <b>Recommended Size:</b> 1920px width &times; 1080px height for best quality.
                </div>
                <div class="form-group">
                    <label for="banner_image">Banner Image</label>
                    <input type="file" name="banner_image" id="banner_image_input" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label for="headline">Headline (Optional)</label>
                    <input type="text" name="headline" placeholder="e.g., Designing Your Dreams">
                </div>
                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea name="description" rows="3" placeholder="A short, catchy description of the banner..."></textarea>
                </div>
                <button type="submit" class="btn-submit" id="uploadBtn">Upload Banner</button>
                <div id="uploadProgressContainer">
                    <div class="progress-spinner"></div>
                    <span id="progressText">Uploading... 0%</span>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Banner Modal -->
    <div id="editBannerModal" class="modal">
        <div class="modal-content">
            <span class="modal-close edit-modal-close">&times;</span>
            <form action="hero_banner.php" method="POST" class="modal-form">
                <h2>Edit Content</h2>
                <input type="hidden" id="edit_image_id" name="edit_image_id">
                <div class="form-group">
                    <label for="edit_headline">Headline</label>
                    <input type="text" id="edit_headline" name="headline" placeholder="e.g., Welcome to Our World">
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="3" placeholder="A short, catchy description..."></textarea>
                </div>
                <button type="submit" name="update_content" class="btn-submit">Save Changes</button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true, delay: 100 });

        const addModal = document.getElementById('addBannerModal');
        const editModal = document.getElementById('editBannerModal');
        const uploadForm = document.getElementById('uploadForm');
        const uploadBtn = document.getElementById('uploadBtn');
        const progressContainer = document.getElementById('uploadProgressContainer');
        const progressText = document.getElementById('progressText');

        document.getElementById('addBannerBtn').onclick = () => { addModal.style.display = 'flex'; };

        // Handle Upload with Progress
        uploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const fileInput = document.getElementById('banner_image_input');
            if(fileInput.files.length === 0) {
                alert('Please select an image to upload.');
                return;
            }

            const formData = new FormData(this);
            const xhr = new XMLHttpRequest();

            xhr.open('POST', 'hero_banner.php', true);

            xhr.upload.onprogress = function(event) {
                if (event.lengthComputable) {
                    const percentComplete = Math.round((event.loaded / event.total) * 100);
                    progressText.textContent = `Uploading... ${percentComplete}%`;
                }
            };

            xhr.onloadstart = function() {
                progressContainer.style.display = 'flex';
                uploadBtn.disabled = true;
                uploadBtn.textContent = 'Uploading...';
            };

            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if(response.success) {
                            // Reload the page to see the new banner and success message
                            window.location.reload();
                        } else {
                            alert('Upload failed: ' + response.message);
                        }
                    } catch (e) {
                         // If response is not JSON, it might be an error dump from PHP
                        console.error("Could not parse JSON response:", xhr.responseText);
                        alert("An unexpected error occurred. Please check the console.");
                    }
                } else {
                    alert('An error occurred during the upload. Please try again.');
                }
                // Reset form state regardless of outcome
                progressContainer.style.display = 'none';
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Upload Banner';
            };
            
            xhr.onerror = function() {
                alert("An error occurred during the request. Check your network connection.");
                progressContainer.style.display = 'none';
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Upload Banner';
            };

            xhr.send(formData);
        });

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.onclick = () => {
                document.getElementById('edit_image_id').value = btn.dataset.id;
                document.getElementById('edit_headline').value = btn.dataset.headline;
                document.getElementById('edit_description').value = btn.dataset.description;
                editModal.style.display = 'flex';
            }
        });

        const closeBtns = document.querySelectorAll('.modal-close');
        closeBtns.forEach(btn => btn.onclick = () => {
            addModal.style.display = 'none';
            editModal.style.display = 'none';
        });

        window.onclick = (event) => {
            if (event.target == addModal) addModal.style.display = 'none';
            if (event.target == editModal) editModal.style.display = 'none';
        };
    </script>
</body>
</html>
<?php $conn->close(); ?>

