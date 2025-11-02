<?php
session_start();
// --- DATABASE & UPLOAD CONFIGURATION ---
include '../config/db.php'; // Ensure this path is correct
$uploadDir = '../uploads/gallery/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- AJAX UPLOAD HANDLING (Handles both new and added images) ---
if (!empty($_FILES['images'])) {
    header('Content-Type: application/json');
    // We get album_id from the POST data, sent by JavaScript
    $album_id = isset($_POST['album_id']) ? (int)$_POST['album_id'] : 0;
    $files = $_FILES['images'];
    $errors = [];

    if ($album_id > 0) {
        foreach ($files['name'] as $key => $name) {
            if ($files['error'][$key] === UPLOAD_ERR_OK) {
                $imageName = uniqid() . '_' . basename($name);
                $targetPath = $uploadDir . $imageName;
                // Path to store in DB should be relative to the web root
                $dbPath = 'uploads/gallery/' . $imageName;

                if (move_uploaded_file($files['tmp_name'][$key], $targetPath)) {
                    $stmt = $conn->prepare("INSERT INTO album_images (album_id, image_path) VALUES (?, ?)");
                    $stmt->bind_param("is", $album_id, $dbPath);
                    $stmt->execute();
                } else {
                    $errors[] = "Failed to move file: $name";
                }
            }
        }
    } else {
        $errors[] = "Invalid Album ID.";
    }

    if (empty($errors)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    }
    exit();
}

// --- STANDARD FORM SUBMISSION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    try {
        if ($action == 'create_album') {
            $album_title = !empty(trim($_POST['album_title'])) ? trim($_POST['album_title']) : null;
            $stmt = $conn->prepare("INSERT INTO albums (title) VALUES (?)");
            $stmt->bind_param("s", $album_title);
            $stmt->execute();
            
            // Return the new album ID for the AJAX image upload
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'album_id' => $conn->insert_id]);
            exit();

        } elseif ($action == 'delete_album') {
            $album_id = (int)$_POST['album_id'];
            // First, delete image files from server
            $stmt_select = $conn->prepare("SELECT image_path FROM album_images WHERE album_id = ?");
            $stmt_select->bind_param("i", $album_id);
            $stmt_select->execute();
            $result = $stmt_select->get_result();
            while($row = $result->fetch_assoc()) {
                if ($row['image_path'] && file_exists('../' . $row['image_path'])) {
                    unlink('../' . $row['image_path']);
                }
            }
            // Now, delete the album record
            $stmt_delete_album = $conn->prepare("DELETE FROM albums WHERE id = ?");
            $stmt_delete_album->bind_param("i", $album_id);
            $stmt_delete_album->execute();

             // Also delete image records from the database
            $stmt_delete_images = $conn->prepare("DELETE FROM album_images WHERE album_id = ?");
            $stmt_delete_images->bind_param("i", $album_id);
            $stmt_delete_images->execute();
        }
    } catch (Exception $e) {
        // Log error properly in a real application
    }
    header("Location: admin_gallery.php");
    exit();
}

// --- DATA FETCHING FOR PAGE DISPLAY ---
$albums = [];
$result = $conn->query("SELECT * FROM albums ORDER BY created_at DESC");
while ($album = $result->fetch_assoc()) {
    $stmt_img = $conn->prepare("SELECT * FROM album_images WHERE album_id = ?");
    $stmt_img->bind_param("i", $album['id']);
    $stmt_img->execute();
    $album['images'] = $stmt_img->get_result()->fetch_all(MYSQLI_ASSOC);
    $albums[] = $album;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0fdf4; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; color: white; font-weight: 600; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary { background-color: #65A30D; }
        .btn-primary:hover { background-color: #4d7c0f; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .btn-info { background-color: #0891B2; }
        .btn-info:hover { background-color: #0e7490; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        /* Modal Styles */
        .modal { display: none; }
        .modal.is-open { display: flex; }
        .upload-progress-container { display: none; }
    </style>
</head>
<body class="text-gray-800">

    <div class="container mx-auto p-4 md:p-8">
        <header class="flex justify-between items-center mb-8" data-aos="fade-down">
            <h1 class="text-3xl md:text-4xl font-bold text-lime-900 flex items-center gap-3"><i class="fas fa-images text-lime-600"></i> Manage Gallery</h1>
            <button id="openCreateModalBtn" class="btn btn-primary"><i class="fas fa-plus"></i> Create New Album</button>
        </header>

        <div class="space-y-8">
             <?php foreach($albums as $album): ?>
             <div class="bg-white rounded-xl shadow-lg" data-aos="fade-up">
                <div class="p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h2 class="text-2xl font-bold text-lime-800"><?= htmlspecialchars($album['title'] ?: 'Untitled Album') ?></h2>
                    <div class="flex items-center gap-4">
                        <button class="add-images-btn btn btn-info text-sm py-2 px-4" data-album-id="<?= $album['id'] ?>" data-album-title="<?= htmlspecialchars($album['title'] ?: 'Untitled Album') ?>">
                            <i class="fas fa-plus"></i> Add Images
                        </button>
                        <form method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to delete this entire album and all its images?');">
                            <input type="hidden" name="action" value="delete_album">
                            <input type="hidden" name="album_id" value="<?= $album['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold flex items-center gap-2"><i class="fas fa-trash-alt"></i> Delete Album</button>
                        </form>
                    </div>
                </div>
                <div class="p-6 border-t grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <?php if (empty($album['images'])): ?>
                        <p class="col-span-full text-gray-500 italic">This album is empty.</p>
                    <?php else: ?>
                        <?php foreach($album['images'] as $image): ?>
                            <div data-aos="zoom-in">
                                <img src="../<?= htmlspecialchars($image['image_path']) ?>" class="w-full aspect-square object-cover rounded-lg shadow-md">
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
             </div>
             <?php endforeach; ?>
        </div>
    </div>

    <div id="createAlbumModal" class="modal fixed inset-0 bg-black bg-opacity-60 items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl transform transition-all" data-aos="zoom-in-up">
            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold text-lime-800">Create New Album</h2>
            </div>
            <form id="createAlbumForm" class="p-6 space-y-4">
                <div>
                    <label for="album_title" class="block text-sm font-medium text-gray-700 mb-1">Album Title (Optional)</label>
                    <input type="text" name="album_title" id="album_title" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-lime-500 focus:border-lime-500" placeholder="e.g., Residential Projects 2025">
                </div>
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Upload Images</label>
                     <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-800 p-3 rounded-md text-sm mb-2">
                        <i class="fas fa-info-circle mr-1"></i> <b>Instruction:</b> Recommended image size is 800px &times; 800px. You can select multiple images at once.
                     </div>
                    <input type="file" name="images[]" id="create_images_input" multiple required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-lime-50 file:text-lime-700 hover:file:bg-lime-100">
                </div>
                <div class="upload-progress-container mt-4 items-center gap-3">
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                       <div id="create-progress-bar" class="bg-lime-600 h-2.5 rounded-full" style="width: 0%"></div>
                   </div>
                   <span id="create-progress-text" class="text-sm font-medium text-lime-700">0%</span>
               </div>
                <div class="flex justify-end gap-4 pt-4 border-t">
                    <button type="button" class="modal-cancel-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Cancel</button>
                    <button type="submit" id="saveAlbumBtn" class="btn btn-primary">Create Album & Upload</button>
                </div>
            </form>
        </div>
    </div>

    <div id="addImagesModal" class="modal fixed inset-0 bg-black bg-opacity-60 items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl transform transition-all" data-aos="zoom-in-up">
             <div class="p-6 border-b">
                <h2 class="text-2xl font-bold text-cyan-800">Add Images to "<span id="add-images-album-title"></span>"</h2>
            </div>
            <form id="addImagesForm" class="p-6 space-y-4">
                <input type="hidden" id="album_id_to_add" name="album_id">
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Upload New Images</label>
                     <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-800 p-3 rounded-md text-sm mb-2">
                        <i class="fas fa-info-circle mr-1"></i> You can select multiple images to add to this album.
                     </div>
                    <input type="file" name="images[]" id="add_images_input" multiple required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                </div>
                <div class="upload-progress-container mt-4 items-center gap-3">
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                       <div id="add-progress-bar" class="bg-cyan-600 h-2.5 rounded-full" style="width: 0%"></div>
                   </div>
                   <span id="add-progress-text" class="text-sm font-medium text-cyan-700">0%</span>
               </div>
                <div class="flex justify-end gap-4 pt-4 border-t">
                    <button type="button" class="modal-cancel-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Cancel</button>
                    <button type="submit" id="addImagesBtn" class="btn btn-info">Add & Upload Images</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 600 });

        // --- GENERAL MODAL HANDLING ---
        const createModal = document.getElementById('createAlbumModal');
        const addImagesModal = document.getElementById('addImagesModal');
        const openCreateModalBtn = document.getElementById('openCreateModalBtn');

        openCreateModalBtn.addEventListener('click', () => createModal.classList.add('is-open'));

        // Close modal when cancel button is clicked
        document.querySelectorAll('.modal-cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                createModal.classList.remove('is-open');
                addImagesModal.classList.remove('is-open');
            });
        });

        // --- CREATE NEW ALBUM LOGIC ---
        const createAlbumForm = document.getElementById('createAlbumForm');
        createAlbumForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const saveBtn = document.getElementById('saveAlbumBtn');
            const progressContainer = createAlbumForm.querySelector('.upload-progress-container');
            
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Album...';

            // Step 1: Create the album record to get an album_id
            const albumData = new FormData();
            albumData.append('action', 'create_album');
            albumData.append('album_title', document.getElementById('album_title').value);

            fetch('admin_gallery.php', { method: 'POST', body: albumData })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.album_id) {
                    const album_id = data.album_id;
                    const files = document.getElementById('create_images_input').files;
                    if (files.length === 0) {
                        window.location.reload(); // Reload even if no images
                        return;
                    }

                    // Step 2: Upload images with progress bar to the new album_id
                    uploadImages(album_id, files, saveBtn, progressContainer, 'create');
                } else {
                    alert('Failed to create album.');
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = 'Create Album & Upload';
                }
            }).catch(() => {
                alert('An error occurred.');
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Create Album & Upload';
            });
        });

        // --- ADD MORE IMAGES LOGIC ---
        const addImagesForm = document.getElementById('addImagesForm');
        // Use event delegation for buttons on dynamically loaded content
        document.body.addEventListener('click', function(e) {
            if (e.target.matches('.add-images-btn')) {
                const albumId = e.target.dataset.albumId;
                const albumTitle = e.target.dataset.albumTitle;
                
                // Populate and show the modal
                document.getElementById('album_id_to_add').value = albumId;
                document.getElementById('add-images-album-title').innerText = albumTitle;
                addImagesModal.classList.add('is-open');
            }
        });

        addImagesForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const addBtn = document.getElementById('addImagesBtn');
            const progressContainer = addImagesForm.querySelector('.upload-progress-container');
            const album_id = document.getElementById('album_id_to_add').value;
            const files = document.getElementById('add_images_input').files;

            if (files.length === 0) {
                alert('Please select files to upload.');
                return;
            }

            addBtn.disabled = true;
            addBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            
            uploadImages(album_id, files, addBtn, progressContainer, 'add');
        });

        // --- REUSABLE UPLOAD FUNCTION ---
        function uploadImages(album_id, files, button, progressContainer, type) {
            const imageData = new FormData();
            imageData.append('album_id', album_id);
            for(let i = 0; i < files.length; i++) {
                imageData.append('images[]', files[i]);
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'admin_gallery.php', true);

            xhr.upload.onprogress = function(event) {
                if (event.lengthComputable) {
                    const percent = Math.round((event.loaded / event.total) * 100);
                    document.getElementById(type + '-progress-bar').style.width = percent + '%';
                    document.getElementById(type + '-progress-text').innerText = percent + '%';
                }
            };
            
            xhr.onloadstart = () => {
                 progressContainer.style.display = 'flex';
                 button.innerHTML = '<i class="fas fa-upload"></i> Uploading...';
            };
            
            xhr.onload = () => {
                if (xhr.status === 200) {
                    // Try to parse JSON to see if backend reported an error
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                             window.location.reload();
                        } else {
                            alert('Upload failed: ' + response.message);
                            button.disabled = false;
                            button.innerHTML = 'Try Again';
                        }
                    } catch(e) {
                        alert('An unexpected error occurred during upload.');
                        button.disabled = false;
                        button.innerHTML = 'Try Again';
                    }
                } else {
                    alert('An error occurred: Server responded with status ' + xhr.status);
                    button.disabled = false;
                    button.innerHTML = 'Try Again';
                }
            };

            xhr.onerror = () => {
                alert('A network error occurred. Please check your connection.');
                button.disabled = false;
                button.innerHTML = 'Try Again';
            };

            xhr.send(imageData);
        }
    </script>
</body>
</html>