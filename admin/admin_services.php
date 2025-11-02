<?php
session_start();
// Assumes this file is in an 'admin' folder
include '../config/db.php';

// --- Image Resizing Function ---
// This function takes an uploaded image and resizes/crops it to 500x350
function resizeAndCropImage($source_path, $destination_path, $target_width, $target_height) {
    list($source_width, $source_height, $source_type) = getimagesize($source_path);

    switch ($source_type) {
        case IMAGETYPE_JPEG:
            $source_image = imagecreatefromjpeg($source_path);
            break;
        case IMAGETYPE_PNG:
            $source_image = imagecreatefrompng($source_path);
            break;
        case IMAGETYPE_GIF:
            $source_image = imagecreatefromgif($source_path);
            break;
        default:
            return false;
    }

    $source_aspect_ratio = $source_width / $source_height;
    $target_aspect_ratio = $target_width / $target_height;

    if ($source_aspect_ratio > $target_aspect_ratio) {
        $temp_height = $target_height;
        $temp_width = (int) ($target_height * $source_aspect_ratio);
    } else {
        $temp_width = $target_width;
        $temp_height = (int) ($target_width / $source_aspect_ratio);
    }

    $temp_image = imagecreatetruecolor($temp_width, $temp_height);
    imagecopyresampled($temp_image, $source_image, 0, 0, 0, 0, $temp_width, $temp_height, $source_width, $source_height);

    $x0 = ($temp_width - $target_width) / 2;
    $y0 = ($temp_height - $target_height) / 2;

    $final_image = imagecreatetruecolor($target_width, $target_height);
    imagecopy($final_image, $temp_image, 0, 0, $x0, $y0, $target_width, $target_height);

    imagejpeg($final_image, $destination_path, 90);

    imagedestroy($source_image);
    imagedestroy($temp_image);
    imagedestroy($final_image);

    return true;
}

$uploadDir = '../uploads/services/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- HANDLE FORM SUBMISSIONS (ADD/EDIT/DELETE) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- Handle Service DELETION ---
    if (isset($_POST['delete_service'])) {
        $id_to_delete = $_POST['service_id'];
        $path_to_delete = $_POST['image_path'];
        $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
        $stmt->bind_param("i", $id_to_delete);
        if ($stmt->execute()) {
            if (file_exists($path_to_delete)) {
                unlink($path_to_delete);
            }
            $_SESSION['message'] = "Service deleted successfully!";
        }
        $stmt->close();
        header("Location: admin_services.php");
        exit();
    }
    
    // --- Handle Service UPDATE ---
    if (isset($_POST['update_service'])) {
        $id = $_POST['edit_service_id'];
        $name = $_POST['edit_service_name'];
        $description = $_POST['edit_service_description'];
        $current_db_path = $_POST['current_image_path'];

        $dbPath = $current_db_path; // Default to old path

        // Check if a new image is uploaded
        if (isset($_FILES['edit_service_image']) && $_FILES['edit_service_image']['error'] == 0) {
            $imageFile = $_FILES['edit_service_image'];
            $imageName = uniqid() . '.jpg';
            $tempPath = $imageFile['tmp_name'];
            $targetPath = $uploadDir . $imageName; // Server path e.g., ../uploads/services/..
            $newDbPath = 'uploads/services/' . $imageName; // DB path e.g., uploads/services/..

            if (resizeAndCropImage($tempPath, $targetPath, 500, 350)) {
                $dbPath = $newDbPath; // Set the new path for the DB query
                // Delete the old image file
                $old_server_path = '../' . $current_db_path;
                if (file_exists($old_server_path) && $current_db_path) {
                    unlink($old_server_path);
                }
            } else {
                 $_SESSION['message'] = "Error updating image. Please use a valid JPG, PNG, or GIF.";
                 header("Location: admin_services.php");
                 exit();
            }
        }

        // Update database record
        $stmt = $conn->prepare("UPDATE services SET name = ?, description = ?, image_path = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $description, $dbPath, $id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Service updated successfully!";
        }
        $stmt->close();
        header("Location: admin_services.php");
        exit();
    }


    // --- Handle Service ADDITION ---
    if (isset($_POST['add_service']) && isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {
        $imageFile = $_FILES['service_image'];
        $imageName = uniqid() . '.jpg';
        $tempPath = $imageFile['tmp_name'];
        $targetPath = $uploadDir . $imageName;
        $dbPath = 'uploads/services/' . $imageName;

        if (resizeAndCropImage($tempPath, $targetPath, 500, 350)) {
            $name = $_POST['service_name'];
            $description = $_POST['service_description'];

            $stmt = $conn->prepare("INSERT INTO services (name, description, image_path) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $description, $dbPath);
            if ($stmt->execute()) {
                 $_SESSION['message'] = "New service added successfully!";
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Error processing image. Please upload a valid JPG, PNG, or GIF.";
        }
        header("Location: admin_services.php");
        exit();
    }
}

// --- FETCH EXISTING SERVICES ---
$result = $conn->query("SELECT * FROM services ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f9fafb; }
        .modal { display: none; }
        .modal.active { display: flex; }
        /* Custom scrollbar for service description */
        .service-description {
            height: 96px; /* 6rem */
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #a0aec0 #edf2f7;
        }
        .service-description::-webkit-scrollbar { width: 8px; }
        .service-description::-webkit-scrollbar-track { background: #edf2f7; border-radius: 10px; }
        .service-description::-webkit-scrollbar-thumb { background-color: #a0aec0; border-radius: 10px; border: 2px solid #edf2f7; }
    </style>
</head>
<body>
    <div class="container mx-auto p-8">
        <div class="flex justify-between items-center mb-8" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3"><i class="fas fa-concierge-bell text-teal-800"></i> Manage Services</h1>
            <button id="addServiceBtn" class="bg-teal-800 text-white font-semibold py-2 px-5 rounded-lg shadow-md hover:bg-teal-700 transition-colors flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Add New Service
            </button>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert" data-aos="fade-in">
                <span class="block sm:inline"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col" data-aos="fade-up">
                    <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <div class="service-description text-gray-600 text-sm mb-4 pr-2">
                            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                        </div>
                        <div class="mt-auto flex items-center gap-2">
                            <button type="button" class="edit-btn w-1/2 bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700 transition-colors flex items-center justify-center gap-2"
                                data-id="<?php echo $row['id']; ?>"
                                data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                data-image-path="<?php echo htmlspecialchars($row['image_path']); ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" action="admin_services.php" onsubmit="return confirm('Are you sure you want to delete this service?');" class="w-1/2">
                                <input type="hidden" name="service_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="image_path" value="../<?php echo htmlspecialchars($row['image_path']); ?>">
                                <button type="submit" name="delete_service" class="w-full bg-red-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="addServiceModal" class="modal fixed inset-0 bg-black bg-opacity-50 justify-center items-center p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-lg" data-aos="zoom-in-up">
            <form action="admin_services.php" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">Add a New Service</h2>
                    <button type="button" class="close-modal-btn text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
                </div>
                <div>
                    <label for="service_name" class="block text-sm font-medium text-gray-700">Service Name</label>
                    <input type="text" name="service_name" id="service_name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500" required>
                </div>
                <div>
                    <label for="service_description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="service_description" id="service_description" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500" required></textarea>
                </div>
                <div>
                    <label for="service_image" class="block text-sm font-medium text-gray-700">Service Image</label>
                    <input type="file" name="service_image" id="service_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100" required>
                    <p class="text-xs font-bold text-teal-800 mt-2"><i class="fas fa-info-circle"></i> IMPORTANT: Images are auto-resized to 500x350 pixels.</p>
                </div>
                <div class="flex justify-end gap-4">
                    <button type="button" class="cancel-modal-btn bg-gray-200 text-gray-800 font-semibold py-2 px-5 rounded-lg hover:bg-gray-300 transition-colors">Cancel</button>
                    <button type="submit" name="add_service" class="bg-teal-800 text-white font-semibold py-2 px-5 rounded-lg shadow-md hover:bg-teal-700 transition-colors">Save Service</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="editServiceModal" class="modal fixed inset-0 bg-black bg-opacity-50 justify-center items-center p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-lg" data-aos="zoom-in-up">
            <form action="admin_services.php" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                 <input type="hidden" name="edit_service_id" id="edit_service_id">
                 <input type="hidden" name="current_image_path" id="current_image_path">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">Edit Service</h2>
                    <button type="button" class="close-modal-btn text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
                </div>
                <div>
                    <label for="edit_service_name" class="block text-sm font-medium text-gray-700">Service Name</label>
                    <input type="text" name="edit_service_name" id="edit_service_name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500" required>
                </div>
                <div>
                    <label for="edit_service_description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="edit_service_description" id="edit_service_description" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Current Image</label>
                    <img id="current_image_preview" src="" alt="Current Image" class="mt-2 rounded-lg border w-32 h-auto">
                </div>
                <div>
                    <label for="edit_service_image" class="block text-sm font-medium text-gray-700">Upload New Image (Optional)</label>
                    <input type="file" name="edit_service_image" id="edit_service_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs font-bold text-blue-800 mt-2"><i class="fas fa-info-circle"></i> Leave empty to keep the current image. New uploads are resized to 500x350.</p>
                </div>
                <div class="flex justify-end gap-4">
                    <button type="button" class="cancel-modal-btn bg-gray-200 text-gray-800 font-semibold py-2 px-5 rounded-lg hover:bg-gray-300 transition-colors">Cancel</button>
                    <button type="submit" name="update_service" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg shadow-md hover:bg-blue-700 transition-colors">Update Service</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        
        // --- Modal Handling ---
        const addModal = document.getElementById('addServiceModal');
        const editModal = document.getElementById('editServiceModal');
        const addBtn = document.getElementById('addServiceBtn');
        const editBtns = document.querySelectorAll('.edit-btn');
        const closeBtns = document.querySelectorAll('.close-modal-btn');
        const cancelBtns = document.querySelectorAll('.cancel-modal-btn');

        // Open Add Modal
        addBtn.addEventListener('click', () => addModal.classList.add('active'));
        
        // Open Edit Modal & Populate Data
        editBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const description = btn.dataset.description;
                const imagePath = btn.dataset.imagePath; // DB Path: "uploads/services/..."

                // Populate the modal form
                document.getElementById('edit_service_id').value = id;
                document.getElementById('edit_service_name').value = name;
                document.getElementById('edit_service_description').value = description;
                document.getElementById('current_image_path').value = imagePath; 
                document.getElementById('current_image_preview').src = '../' + imagePath;

                editModal.classList.add('active');
            });
        });

        // Close Modals
        const closeModal = (modal) => modal.classList.remove('active');
        closeBtns.forEach(btn => btn.addEventListener('click', () => {
            closeModal(addModal);
            closeModal(editModal);
        }));
        cancelBtns.forEach(btn => btn.addEventListener('click', () => {
            closeModal(addModal);
            closeModal(editModal);
        }));

    </script>
</body>
</html>