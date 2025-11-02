<?php
session_start();
include '../config/db.php'; // Ensure this path is correct

// --- CONFIGURATION ---
$uploadDir = '../uploads/categories/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- HELPER FUNCTION TO DELETE A FILE ---
function delete_image_file($path) {
    if ($path && file_exists('../' . $path)) {
        unlink('../' . $path);
    }
}

// --- AJAX UPLOAD HANDLING (for both category and sub-category) ---
if (isset($_FILES['image_file'])) {
    header('Content-Type: application/json');
    $imageFile = $_FILES['image_file'];
    // Sanitize filename
    $imageName = uniqid() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($imageFile['name']));
    $targetPath = $uploadDir . $imageName;
    $dbPath = 'uploads/categories/' . $imageName; // Relative path for DB

    if (move_uploaded_file($imageFile['tmp_name'], $targetPath)) {
        echo json_encode(['success' => true, 'filePath' => $dbPath]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file. Check permissions.']);
    }
    exit();
}

// --- FORM SUBMISSION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    try {
        $conn->begin_transaction();

        // --- CATEGORY ACTIONS ---
        if ($action == 'create_category') {
            $stmt = $conn->prepare("INSERT INTO categories (name, description, image_path) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $_POST['category_name'], $_POST['category_description'], $_POST['image_path']);
            $stmt->execute();
        } elseif ($action == 'update_category') {
            if (!empty($_POST['image_path'])) {
                $stmt_select = $conn->prepare("SELECT image_path FROM categories WHERE id = ?");
                $stmt_select->bind_param("i", $_POST['category_id']);
                $stmt_select->execute();
                $result = $stmt_select->get_result()->fetch_assoc();
                if ($result) delete_image_file($result['image_path']);
            }
            $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, image_path = COALESCE(?, image_path) WHERE id = ?");
            $new_image_path = !empty($_POST['image_path']) ? $_POST['image_path'] : NULL;
            $stmt->bind_param("sssi", $_POST['category_name'], $_POST['category_description'], $new_image_path, $_POST['category_id']);
            $stmt->execute();
        } elseif ($action == 'delete_category') {
            $category_id = $_POST['category_id'];
            $stmt_select_subs = $conn->prepare("SELECT image_path FROM sub_categories WHERE category_id = ?");
            $stmt_select_subs->bind_param("i", $category_id);
            $stmt_select_subs->execute();
            $sub_images = $stmt_select_subs->get_result();
            while($row = $sub_images->fetch_assoc()) {
                delete_image_file($row['image_path']);
            }
            $stmt_delete_subs = $conn->prepare("DELETE FROM sub_categories WHERE category_id = ?");
            $stmt_delete_subs->bind_param("i", $category_id);
            $stmt_delete_subs->execute();
            $stmt_select_cat = $conn->prepare("SELECT image_path FROM categories WHERE id = ?");
            $stmt_select_cat->bind_param("i", $category_id);
            $stmt_select_cat->execute();
            $cat_image = $stmt_select_cat->get_result()->fetch_assoc();
            if ($cat_image) delete_image_file($cat_image['image_path']);
            $stmt_delete_cat = $conn->prepare("DELETE FROM categories WHERE id = ?");
            $stmt_delete_cat->bind_param("i", $category_id);
            $stmt_delete_cat->execute();
        }

        // --- SUB-CATEGORY ACTIONS ---
        elseif ($action == 'create_sub_category') {
            $stmt = $conn->prepare("INSERT INTO sub_categories (category_id, name, description, image_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $_POST['category_id'], $_POST['sub_category_name'], $_POST['sub_category_description'], $_POST['image_path']);
            $stmt->execute();
        } elseif ($action == 'update_sub_category') {
            if (!empty($_POST['image_path'])) {
                $stmt_select = $conn->prepare("SELECT image_path FROM sub_categories WHERE id = ?");
                $stmt_select->bind_param("i", $_POST['sub_category_id']);
                $stmt_select->execute();
                $result = $stmt_select->get_result()->fetch_assoc();
                if ($result) delete_image_file($result['image_path']);
            }
            $stmt = $conn->prepare("UPDATE sub_categories SET name = ?, description = ?, image_path = COALESCE(?, image_path) WHERE id = ?");
            $new_image_path = !empty($_POST['image_path']) ? $_POST['image_path'] : NULL;
            $stmt->bind_param("sssi", $_POST['sub_category_name'], $_POST['sub_category_description'], $new_image_path, $_POST['sub_category_id']);
            $stmt->execute();
        } elseif ($action == 'delete_sub_category') {
            $stmt_select = $conn->prepare("SELECT image_path FROM sub_categories WHERE id = ?");
            $stmt_select->bind_param("i", $_POST['sub_category_id']);
            $stmt_select->execute();
            $result = $stmt_select->get_result()->fetch_assoc();
            if ($result) delete_image_file($result['image_path']);
            $stmt = $conn->prepare("DELETE FROM sub_categories WHERE id = ?");
            $stmt->bind_param("i", $_POST['sub_category_id']);
            $stmt->execute();
        }
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        // Optional: Add error logging here, e.g., error_log($e->getMessage());
        // For debugging, you can output the error: die('Database Error: ' . $e->getMessage());
    }
    header("Location: manage_categories.php");
    exit();
}

// --- DATA FETCHING FOR PAGE DISPLAY ---
$categories = [];
$category_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
while ($cat = $category_result->fetch_assoc()) {
    $sub_categories = [];
    $stmt_sub = $conn->prepare("SELECT * FROM sub_categories WHERE category_id = ? ORDER BY name ASC");
    $stmt_sub->bind_param("i", $cat['id']);
    $stmt_sub->execute();
    $sub_result = $stmt_sub->get_result();
    while ($sub = $sub_result->fetch_assoc()) {
        $sub_categories[] = $sub;
    }
    $cat['sub_categories'] = $sub_categories;
    $categories[] = $cat;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Categories & Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .admin-dashboard { font-family: 'Poppins', sans-serif; background-color: #f0fdf4; }
        .btn-primary { background-color: #65A30D; }
        .btn-primary:hover { background-color: #4d7c0f; }
        .upload-progress-container { display: none; }
        .description-scroll {
            max-height: 60px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #a3e635 #f1f5f9;
        }
    </style>
</head>
<body class="admin-dashboard text-gray-800">

    <div class="container mx-auto p-4 md:p-8">
        <header class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4" data-aos="fade-down">
            <h1 class="text-3xl md:text-4xl font-bold text-lime-900 flex items-center gap-3">
                <i class="fas fa-sitemap text-lime-600"></i> Manage Services
            </h1>
            <button id="addCategoryBtn" class="bg-lime-600 hover:bg-lime-800 text-white font-bold py-3 px-6 rounded-lg shadow-md transition-transform transform hover:scale-105 flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Add New Category
            </button>
        </header>

        <div id="categories-container" class="space-y-8">
            <?php if (empty($categories)): ?>
                <div class="text-center bg-white p-12 rounded-2xl shadow-lg" data-aos="fade-up">
                    <i class="fas fa-folder-open text-5xl text-gray-300 mb-4"></i>
                    <h2 class="text-2xl font-semibold text-gray-700">No Categories Found</h2>
                    <p class="text-gray-500 mt-2">Click the 'Add New Category' button to get started.</p>
                </div>
            <?php else: ?>
                <?php foreach($categories as $category): ?>
                <div class="category-card bg-white rounded-2xl shadow-lg" data-aos="fade-up" data-aos-once="true">
                    <div class="p-6 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="flex items-start gap-5">
                            <img src="../<?= htmlspecialchars($category['image_path'] ?? 'https://via.placeholder.com/100x100.png?text=No+Image') ?>" alt="<?= htmlspecialchars($category['name']) ?>" class="w-24 h-24 object-cover rounded-lg shadow-md">
                            <div>
                                <h2 class="text-2xl font-bold text-lime-800 category-name"><?= htmlspecialchars($category['name']) ?></h2>
                                <p class="text-gray-600 mt-1 description-scroll"><?= nl2br(htmlspecialchars($category['description'])) ?></p>
                            </div>
                        </div>
                        <div class="flex-shrink-0 flex items-center gap-2 mt-4 md:mt-0 self-start md:self-center">
                            <button class="edit-category-btn text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-100 transition-all duration-300" data-category='<?= htmlspecialchars(json_encode($category), ENT_QUOTES, 'UTF-8') ?>' title="Edit Category"><i class="fas fa-pencil-alt"></i></button>
                            <form method="POST" onsubmit="return confirm('Are you sure? This will delete the category and ALL its sub-categories.');">
                                <input type="hidden" name="action" value="delete_category">
                                <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-100 transition-all duration-300" title="Delete Category"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="p-6 bg-lime-50/50">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-lime-700">Sub-Categories</h3>
                            <button class="add-subcategory-btn bg-lime-500 hover:bg-lime-700 text-white text-sm font-bold py-2 px-3 rounded-lg shadow-sm flex items-center gap-1.5 transition-transform transform hover:scale-105" data-category-id="<?= $category['id'] ?>"><i class="fas fa-plus"></i> Add New</button>
                        </div>
                        <?php if (empty($category['sub_categories'])): ?>
                            <p class="text-gray-500 text-center py-4"><i class="fas fa-info-circle mr-2"></i>No sub-categories yet. Click 'Add New' to create one.</p>
                        <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            <?php foreach($category['sub_categories'] as $sub): ?>
                                <div class="relative bg-white p-4 rounded-xl shadow-md flex flex-col text-center group transition-transform transform hover:-translate-y-2" data-aos="zoom-in" data-aos-once="true">
                                    <img src="../<?= htmlspecialchars($sub['image_path'] ?? 'https://via.placeholder.com/200x150.png?text=No+Image') ?>" alt="<?= htmlspecialchars($sub['name']) ?>" class="w-full h-36 object-cover rounded-lg mb-3 shadow-inner">
                                    <h4 class="font-bold text-gray-800"><?= htmlspecialchars($sub['name']) ?></h4>
                                    <p class="text-sm text-gray-500 mt-1 flex-grow description-scroll"><?= htmlspecialchars($sub['description']) ?></p>
                                    <div class="absolute top-2 right-2 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <button class="edit-subcategory-btn bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition-all" data-sub-category='<?= htmlspecialchars(json_encode($sub), ENT_QUOTES, 'UTF-8') ?>' title="Edit Sub-Category"><i class="fas fa-pencil-alt text-xs"></i></button>
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this sub-category?');" class="m-0">
                                            <input type="hidden" name="action" value="delete_sub_category">
                                            <input type="hidden" name="sub_category_id" value="<?= $sub['id'] ?>">
                                            <button type="submit" class="bg-red-600 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg hover:bg-red-700 transition-all" title="Delete Sub-Category"><i class="fas fa-trash-alt text-xs"></i></button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="categoryModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4 transition-opacity duration-300" style="display: none;">
        <div class="bg-white w-full max-w-lg mx-auto rounded-xl shadow-2xl p-8" data-aos="zoom-in-up">
            <h2 id="categoryModalTitle" class="text-2xl font-bold text-gray-800 mb-6"></h2>
            <form id="categoryForm" method="POST" novalidate>
                <input type="hidden" name="action" id="categoryAction">
                <input type="hidden" name="category_id" id="category_id">
                <input type="hidden" name="image_path" id="category_image_path">
                <div class="space-y-4">
                    <input type="text" name="category_name" id="category_name" placeholder="Category Name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-lime-500 focus:border-lime-500" required>
                    <textarea name="category_description" id="category_description" rows="3" placeholder="Description" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-lime-500 focus:border-lime-500"></textarea>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Image</label>
                        <input type="file" id="category_image_input" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-lime-50 file:text-lime-700 hover:file:bg-lime-100 cursor-pointer">
                        <div id="category_image_preview" class="mt-4"></div>
                        <div class="upload-progress-container mt-4 items-center gap-3">
                            <div class="w-full bg-gray-200 rounded-full h-2.5"><div class="progress-bar bg-lime-600 h-2.5 rounded-full" style="width: 0%"></div></div>
                            <span class="progress-text text-sm font-medium text-lime-700">0%</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="cancel-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition-colors">Cancel</button>
                    <button type="submit" class="save-btn btn-primary text-white px-6 py-2 rounded-md transition-colors">Save Category</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="subCategoryModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4 transition-opacity duration-300" style="display: none;">
        <div class="bg-white w-full max-w-lg mx-auto rounded-xl shadow-2xl p-8" data-aos="zoom-in-up">
            <h2 id="subCategoryModalTitle" class="text-2xl font-bold text-gray-800 mb-6"></h2>
            <form id="subCategoryForm" method="POST" novalidate>
                <input type="hidden" name="action" id="subCategoryAction">
                <input type="hidden" name="category_id" id="sub_category_parent_id">
                <input type="hidden" name="sub_category_id" id="sub_category_id">
                <input type="hidden" name="image_path" id="sub_category_image_path">
                <div class="space-y-4">
                    <input type="text" name="sub_category_name" id="sub_category_name" placeholder="Sub-Category Name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-lime-500 focus:border-lime-500" required>
                    <textarea name="sub_category_description" id="sub_category_description" rows="3" placeholder="Description" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-lime-500 focus:border-lime-500"></textarea>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sub-Category Image</label>
                        <input type="file" id="sub_category_image_input" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-lime-50 file:text-lime-700 hover:file:bg-lime-100 cursor-pointer">
                        <div id="sub_category_image_preview" class="mt-4"></div>
                        <div class="upload-progress-container mt-4 items-center gap-3">
                            <div class="w-full bg-gray-200 rounded-full h-2.5"><div class="progress-bar bg-lime-600 h-2.5 rounded-full" style="width: 0%"></div></div>
                            <span class="progress-text text-sm font-medium text-lime-700">0%</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="cancel-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition-colors">Cancel</button>
                    <button type="submit" class="save-btn btn-primary text-white px-6 py-2 rounded-md transition-colors">Save Sub-Category</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ once: true, duration: 600, easing: 'ease-out-quad' });

        const categoryModal = document.getElementById('categoryModal');
        const subCategoryModal = document.getElementById('subCategoryModal');
        
        const openModal = (modal) => {
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.add('opacity-100'), 10);
        };
        const closeModal = () => {
            document.querySelectorAll('.modal').forEach(modal => {
                modal.classList.remove('opacity-100');
                setTimeout(() => {
                    // Check if style was added before trying to remove it
                    if (modal.style) {
                        modal.style.display = 'none';
                    }
                }, 300);
            });
        };

        const handleFileUpload = (fileInput, form, imagePathInput) => {
            const saveBtn = form.querySelector('.save-btn');
            saveBtn.disabled = true; // Disable button immediately
            if (fileInput.files.length === 0) {
                form.submit();
                return;
            }
            const file = fileInput.files[0];
            const formData = new FormData();
            formData.append('image_file', file);
            
            const progressContainer = form.querySelector('.upload-progress-container');
            const progressBar = form.querySelector('.progress-bar');
            const progressText = form.querySelector('.progress-text');
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'manage_categories.php', true);
            
            xhr.upload.onprogress = (event) => {
                if (event.lengthComputable) {
                    const percent = Math.round((event.loaded / event.total) * 100);
                    progressBar.style.width = percent + '%';
                    progressText.innerText = percent + '%';
                }
            };

            xhr.onloadstart = () => {
                progressContainer.style.display = 'flex';
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            };

            xhr.onload = () => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = form.id.includes('subCategory') ? 'Save Sub-Category' : 'Save Category';
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            imagePathInput.value = response.filePath;
                            form.submit();
                        } else {
                            alert('Upload failed: ' + response.message);
                        }
                    } catch (e) {
                        alert('An error occurred during upload. Server response was not valid JSON.');
                        console.error("Server Response:", xhr.responseText);
                    }
                } else {
                    alert('An error occurred during upload. Status: ' + xhr.status);
                }
            };
            xhr.send(formData);
        };

        const resetModal = (modal) => {
            const form = modal.querySelector('form');
            form.reset();
            form.querySelector('[name="image_path"]').value = '';
            modal.querySelector('.upload-progress-container').style.display = 'none';
            modal.querySelector('.progress-bar').style.width = '0%';
            modal.querySelector('.progress-text').innerText = '0%';
            const preview = modal.querySelector('[id$="_image_preview"]');
            if (preview) preview.innerHTML = '';
            modal.querySelector('.save-btn').disabled = false;
        }

        // --- Category Modal Logic ---
        document.getElementById('addCategoryBtn').addEventListener('click', () => {
            resetModal(categoryModal);
            document.getElementById('categoryModalTitle').innerText = 'Add New Category';
            document.getElementById('categoryAction').value = 'create_category';
            openModal(categoryModal);
        });

        document.querySelectorAll('.edit-category-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const data = JSON.parse(btn.dataset.category);
                resetModal(categoryModal);
                document.getElementById('categoryModalTitle').innerText = 'Edit Category';
                document.getElementById('categoryAction').value = 'update_category';
                document.getElementById('category_id').value = data.id;
                document.getElementById('category_name').value = data.name;
                document.getElementById('category_description').value = data.description;
                
                const preview = document.getElementById('category_image_preview');
                if (data.image_path) {
                    preview.innerHTML = `<img src="../${data.image_path}" class="w-32 h-32 object-cover rounded-md shadow-sm">`;
                }
                openModal(categoryModal);
            });
        });

        document.getElementById('categoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            handleFileUpload(document.getElementById('category_image_input'), this, document.getElementById('category_image_path'));
        });

        // --- Sub-Category Modal Logic ---
        document.querySelectorAll('.add-subcategory-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                resetModal(subCategoryModal);
                const categoryCard = btn.closest('.category-card');
                const categoryName = categoryCard.querySelector('.category-name').innerText;
                document.getElementById('subCategoryModalTitle').innerHTML = `Add Sub-Category to <span class="text-lime-600">'${categoryName}'</span>`;
                document.getElementById('subCategoryAction').value = 'create_sub_category';
                document.getElementById('sub_category_parent_id').value = btn.dataset.categoryId;
                openModal(subCategoryModal);
            });
        });

        document.querySelectorAll('.edit-subcategory-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const data = JSON.parse(btn.dataset.subCategory);
                resetModal(subCategoryModal);
                document.getElementById('subCategoryModalTitle').innerText = 'Edit Sub-Category';
                document.getElementById('subCategoryAction').value = 'update_sub_category';
                document.getElementById('sub_category_id').value = data.id;
                document.getElementById('sub_category_parent_id').value = data.category_id;
                document.getElementById('sub_category_name').value = data.name;
                document.getElementById('sub_category_description').value = data.description;
                
                const preview = document.getElementById('sub_category_image_preview');
                if (data.image_path) {
                    preview.innerHTML = `<img src="../${data.image_path}" class="w-32 h-32 object-cover rounded-md shadow-sm">`;
                }
                openModal(subCategoryModal);
            });
        });

         document.getElementById('subCategoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            handleFileUpload(document.getElementById('sub_category_image_input'), this, document.getElementById('sub_category_image_path'));
        });

        // --- General Modal Closing & File Preview ---
        document.querySelectorAll('.cancel-btn').forEach(btn => btn.addEventListener('click', closeModal));
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });
        });
        
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(event) {
                const previewContainer = this.parentElement.querySelector('[id$="_image_preview"]');
                if (this.files && this.files[0] && previewContainer) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.innerHTML = `<img src="${e.target.result}" class="w-32 h-32 object-cover rounded-md shadow-sm">`;
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });
    });
    </script>
</body>
</html>