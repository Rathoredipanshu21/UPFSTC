<?php
session_start();
include '../config/db.php';

// Define the target upload directory
$uploadDir = '../course_uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- HANDLE FORM SUBMISSIONS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- Handle Content UPDATE ---
    if (isset($_POST['update_content'])) {
        $id_to_update = $_POST['edit_course_id'];
        $course_name = trim($_POST['course_name']);
        $short_description = !empty($_POST['short_description']) ? trim($_POST['short_description']) : null;
        $long_description = !empty($_POST['long_description']) ? trim($_POST['long_description']) : null;

        // NOTE: This only updates text fields. Image editing is not supported to keep logic simple.
        $stmt = $conn->prepare("UPDATE courses SET course_name = ?, short_description = ?, long_description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $course_name, $short_description, $long_description, $id_to_update);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Course updated successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error updating course: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
        header("Location: manage_courses.php");
        exit();
    }

    // --- Handle Course DELETION ---
    if (isset($_POST['delete_course'])) {
        $id_to_delete = $_POST['course_id'];
        $hero_path = $_POST['hero_image_path'];
        $card_path = $_POST['card_image_path'];

        $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->bind_param("i", $id_to_delete);
        if ($stmt->execute()) {
            if (file_exists($hero_path)) {
                unlink($hero_path);
            }
            if (file_exists($card_path)) {
                unlink($card_path);
            }
            $_SESSION['message'] = "Course deleted successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error deleting record: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
        header("Location: manage_courses.php");
        exit();
    }

    // --- Handle Course UPLOAD (AJAX response) ---
    if (isset($_FILES['hero_image']) && isset($_FILES['card_image'])) {
        
        $course_name = trim($_POST['course_name']);
        $short_description = !empty($_POST['short_description']) ? trim($_POST['short_description']) : null;
        $long_description = !empty($_POST['long_description']) ? trim($_POST['long_description']) : null;
        
        $heroImageFile = $_FILES['hero_image'];
        $cardImageFile = $_FILES['card_image'];

        // --- Validation ---
        if ($heroImageFile['error'] != 0 || $cardImageFile['error'] != 0) {
            echo json_encode(['success' => false, 'message' => 'Error in file upload. Please select both images.']);
            exit();
        }
        if (empty($course_name)) {
             echo json_encode(['success' => false, 'message' => 'Course Name is required.']);
             exit();
        }

        // --- Process Hero Image ---
        $heroImageName = uniqid('hero_') . '_' . basename($heroImageFile['name']);
        $heroTargetPath = $uploadDir . $heroImageName;
        $heroDbPath = 'course_uploads/' . $heroImageName; // Path from root

        // --- Process Card Image ---
        $cardImageName = uniqid('card_') . '_' . basename($cardImageFile['name']);
        $cardTargetPath = $uploadDir . $cardImageName;
        $cardDbPath = 'course_uploads/' . $cardImageName; // Path from root
        
        // --- Move Files & Save to DB ---
        if (move_uploaded_file($heroImageFile['tmp_name'], $heroTargetPath) && move_uploaded_file($cardImageFile['tmp_name'], $cardTargetPath)) {
            
            $stmt = $conn->prepare("INSERT INTO courses (course_name, short_description, long_description, hero_image_path, card_image_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $course_name, $short_description, $long_description, $heroDbPath, $cardDbPath);
            
            if ($stmt->execute()) {
                 $_SESSION['message'] = "New course uploaded successfully!";
                 $_SESSION['message_type'] = "success";
                 echo json_encode(['success' => true]);
                 exit();
            } else {
                 $_SESSION['message'] = "Error saving to database: " . $conn->error;
                 // Clean up uploaded files if DB insert fails
                 unlink($heroTargetPath);
                 unlink($cardTargetPath);
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Error uploading one or both files.";
        }
        
        echo json_encode(['success' => false, 'message' => $_SESSION['message']]);
        exit();
    }
}

// --- FETCH EXISTING COURSES ---
$result = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #115E59; --primary-hover: #134e4a; --primary-dark: #042f2e; --primary-light-bg: #f0fdfa;
            --red-600: #dc2626; --red-700: #b91c1c; --gray-500: #6b7280; --gray-700: #374151;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --border-radius: 0.75rem;
        }
        body { font-family: 'Poppins', sans-serif; background-color: var(--primary-light-bg); color: var(--gray-700); margin: 0; padding: 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid #ccfbf1; }
        h1 { color: var(--primary-dark); font-weight: 700; font-size: 2.25rem; display: flex; align-items: center; gap: 1rem; }
        h1 i { color: var(--primary-color); }
        .btn-add { background-color: var(--primary-color); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: var(--border-radius); cursor: pointer; font-size: 1rem; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem; box-shadow: var(--shadow); }
        .btn-add:hover { background-color: var(--primary-hover); transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; }
        .course-card { background-color: #fff; border-radius: var(--border-radius); overflow: hidden; position: relative; box-shadow: var(--shadow); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column; }
        .course-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .course-card img { width: 100%; height: 200px; object-fit: cover; }
        .card-content { padding: 1.5rem; flex-grow: 1; }
        .card-content h4 { margin: 0 0 0.5rem 0; font-weight: 600; color: var(--primary-dark); font-size: 1.125rem; }
        .card-content p { margin: 0; font-size: 0.9rem; color: var(--gray-500); line-height: 1.5; }
        .card-actions { position: absolute; top: 1rem; right: 1rem; display: flex; gap: 0.5rem; opacity: 0; transition: opacity 0.3s ease; }
        .course-card:hover .card-actions { opacity: 1; }
        .icon-btn { background-color: rgba(0,0,0,0.5); color: white; border: none; border-radius: 50%; width: 40px; height: 40px; cursor: pointer; font-size: 1rem; display: flex; justify-content: center; align-items: center; transition: all 0.3s ease; }
        .edit-btn { background-color: var(--primary-color); }
        .edit-btn:hover { background-color: var(--primary-hover); transform: scale(1.1); }
        .delete-btn { background-color: var(--red-600); }
        .delete-btn:hover { background-color: var(--red-700); transform: scale(1.1); }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); justify-content: center; align-items: center; backdrop-filter: blur(5px); }
        .modal-content { background-color: #fff; padding: 2.5rem; border-radius: var(--border-radius); width: 90%; max-width: 600px; position: relative; box-shadow: var(--shadow-lg); max-height: 90vh; overflow-y: auto; }
        .modal-close { position: absolute; top: 1rem; right: 1rem; color: var(--gray-500); font-size: 1.5rem; cursor: pointer; }
        .modal-form h2 { margin-top: 0; margin-bottom: 1.5rem; text-align: center; font-weight: 600; color: var(--primary-dark); }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem; box-sizing: border-box; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(17, 94, 89, 0.15); }
        .btn-submit { width: 100%; margin-top: 1rem; padding: 0.875rem; background-color: var(--primary-color); color: white; border: none; border-radius: 0.5rem; cursor: pointer; font-size: 1.125rem; font-weight: 600; transition: background-color 0.3s ease; }
        .btn-submit:hover:not(:disabled) { background-color: var(--primary-hover); }
        .btn-submit:disabled { background-color: var(--gray-500); cursor: not-allowed; }
        .message { padding: 1rem; margin-bottom: 2rem; border-radius: var(--border-radius); color: white; text-align: center; }
        .message.success { background-color: var(--primary-color); }
        .message.error { background-color: var(--red-600); }
        #uploadProgressContainer { display: none; align-items: center; gap: 1rem; margin-top: 1rem; }
        .progress-spinner { width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        #progressText { font-weight: 600; color: var(--primary-dark); }
    </style>
</head>
<body>
    <div class="container">
        <header class="header" data-aos="fade-down">
            <h1><i class="fas fa-graduation-cap"></i> Manage Courses</h1>
            <button class="btn-add" id="addCourseBtn"><i class="fas fa-plus"></i> Add New Course</button>
        </header>

        <?php if (isset($_SESSION['message'])) { echo '<div class="message ' . $_SESSION['message_type'] . '">' . $_SESSION['message'] . '</div>'; unset($_SESSION['message'], $_SESSION['message_type']); } ?>

        <div class="course-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="course-card" data-aos="fade-up">
                        <!-- Use card_image_path for the grid -->
                        <img src="../<?php echo htmlspecialchars($row['card_image_path']); ?>" alt="Course Card Image">
                        <div class="card-content">
                            <h4><?php echo htmlspecialchars($row['course_name']); ?></h4>
                            <p><?php echo htmlspecialchars($row['short_description'] ?: 'No short description.'); ?></p>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn edit-btn" title="Edit Course"
                                data-id="<?php echo $row['id']; ?>"
                                data-course_name="<?php echo htmlspecialchars($row['course_name']); ?>"
                                data-short_description="<?php echo htmlspecialchars($row['short_description']); ?>"
                                data-long_description="<?php echo htmlspecialchars($row['long_description']); ?>">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form method="POST" action="manage_courses.php" onsubmit="return confirm('Are you sure you want to delete this course?');" style="display:inline;">
                                <input type="hidden" name="course_id" value="<?php echo $row['id']; ?>">
                                <!-- Pass both image paths for deletion -->
                                <input type="hidden" name="hero_image_path" value="../<?php echo htmlspecialchars($row['hero_image_path']); ?>">
                                <input type="hidden" name="card_image_path" value="../<?php echo htmlspecialchars($row['card_image_path']); ?>">
                                <button type="submit" name="delete_course" class="icon-btn delete-btn" title="Delete Course">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No courses found. Click "Add New Course" to get started!</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Course Modal -->
    <div id="addCourseModal" class="modal">
        <div class="modal-content">
            <span class="modal-close add-modal-close">&times;</span>
            <form id="addCourseForm" class="modal-form">
                <h2>Add New Course</h2>
                
                <div class="form-group">
                    <label for="hero_image_input">Hero Image (for Details Page)</label>
                    <input type="file" name="hero_image" id="hero_image_input" accept="image/*" required>
                </div>
                
                <div class="form-group">
                    <label for="card_image_input">Card Image (for Course List)</label>
                    <input type="file" name="card_image" id="card_image_input" accept="image/*" required>
                </div>

                <div class="form-group">
                    <label for="course_name">Course Name</label>
                    <input type="text" name="course_name" id="course_name" placeholder="e.g., NEBOSH IGC" required>
                </div>
                <div class="form-group">
                    <label for="short_description">Short Description</label>
                    <textarea name="short_description" id="short_description" rows="3" placeholder="A brief summary for the course card..."></textarea>
                </div>
                <div class="form-group">
                    <label for="long_description">Long Description / Paragraphs</label>
                    <textarea name="long_description" id="long_description" rows="8" placeholder="The full details for the course page..."></textarea>
                </div>
                
                <button type="submit" class="btn-submit" id="uploadBtn">Add Course</button>
                <div id="uploadProgressContainer">
                    <div class="progress-spinner"></div>
                    <span id="progressText">Uploading... 0%</span>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div id="editCourseModal" class="modal">
        <div class="modal-content">
            <span class="modal-close edit-modal-close">&times;</span>
            <form action="manage_courses.php" method="POST" class="modal-form">
                <h2>Edit Course Details (Text Only)</h2>
                <p class_="text-sm text-gray-500 mb-4">To change images, please delete and re-add the course.</p>
                
                <input type="hidden" id="edit_course_id" name="edit_course_id">
                <div class="form-group">
                    <label for="edit_course_name">Course Name</label>
                    <input type="text" id="edit_course_name" name="course_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_short_description">Short Description</label>
                    <textarea id="edit_short_description" name="short_description" rows="3"></textarea>
                </div>
                 <div class="form-group">
                    <label for="edit_long_description">Long Description / Paragraphs</label>
                    <textarea id="edit_long_description" name="long_description" rows="8"></textarea>
                </div>
                <button type="submit" name="update_content" class="btn-submit">Save Changes</button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true, delay: 100 });

        const addModal = document.getElementById('addCourseModal');
        const editModal = document.getElementById('editCourseModal');
        const addCourseForm = document.getElementById('addCourseForm');
        const uploadBtn = document.getElementById('uploadBtn');
        const progressContainer = document.getElementById('uploadProgressContainer');
        const progressText = document.getElementById('progressText');

        document.getElementById('addCourseBtn').onclick = () => { addModal.style.display = 'flex'; };

        // Handle Upload with Progress
        addCourseForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const heroInput = document.getElementById('hero_image_input');
            const cardInput = document.getElementById('card_image_input');
            const courseNameInput = document.getElementById('course_name');
            
            if (heroInput.files.length === 0 || cardInput.files.length === 0) {
                alert('Please select BOTH images to upload.');
                return;
            }
             if (courseNameInput.value.trim() === '') {
                alert('Please enter a course name.');
                return;
            }

            // We MUST use FormData to send files via AJAX
            const formData = new FormData(this);
            const xhr = new XMLHttpRequest();

            xhr.open('POST', 'manage_courses.php', true);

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
                            window.location.reload();
                        } else {
                            alert('Upload failed: ' + (response.message || 'Unknown error'));
                        }
                    } catch (e) {
                        console.error("Could not parse JSON response:", xhr.responseText);
                        alert("An unexpected error occurred. Please check the console.");
                    }
                } else {
                    alert('An error occurred during the upload. Please try again.');
                }
                progressContainer.style.display = 'none';
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Add Course';
            };
            
            xhr.onerror = function() {
                alert("An error occurred during the request. Check your network connection.");
                progressContainer.style.display = 'none';
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Add Course';
            };

            xhr.send(formData);
        });

        // Handle Edit Button Click
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.onclick = () => {
                document.getElementById('edit_course_id').value = btn.dataset.id;
                document.getElementById('edit_course_name').value = btn.dataset.course_name;
                document.getElementById('edit_short_description').value = btn.dataset.short_description;
                document.getElementById('edit_long_description').value = btn.dataset.long_description;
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
