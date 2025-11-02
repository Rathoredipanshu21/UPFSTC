<?php
session_start();

// 1. Check if the admin is logged in. If not, redirect to the login page.
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Include the database configuration file
include '../config/db.php';

$success_message = '';
$error_message = '';

// 2. Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $username = $_SESSION['admin'];

    // 3. Validate the input
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error_message = "Please fill in all fields.";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "The new passwords do not match.";
    } else {
        // 4. Verify the old password
        $stmt = $conn->prepare("SELECT password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            
            // IMPORTANT: In a real-world application, use password_verify() to check hashed passwords.
            // We are doing a direct comparison based on your current setup.
            if ($old_password === $admin['password']) {
                
                // 5. Update the password in the database
                // SECURITY NOTE: You should hash the new password before storing it.
                // Example: $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
                $update_stmt->bind_param("ss", $new_password, $username);

                if ($update_stmt->execute()) {
                    $success_message = "Password has been changed successfully!";
                } else {
                    $error_message = "Error updating password. Please try again.";
                }
                $update_stmt->close();

            } else {
                $error_message = "Incorrect old password.";
            }
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Vastu House Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex flex-col items-center justify-center bg-lime-50/50 p-4">
        <div class="w-full max-w-md">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <a href="../index.php" class="inline-block">
                     <img class="h-20 w-auto mx-auto" src="../Assets/logo.jpg" alt="Vastu House Design Logo">
                </a>
                <h1 class="mt-4 text-2xl font-bold text-slate-800 tracking-wide">
                    Admin Panel
                </h1>
                <p class="text-gray-500">Change Your Password</p>
            </div>

            <!-- Change Password Form Card -->
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-xl font-semibold text-center text-gray-700 mb-6">Update Password</h2>
                
                <form method="post" action="change-password.php" class="space-y-5">
                    
                    <!-- Old Password Input -->
                    <div>
                        <label for="old_password" class="block text-sm font-medium text-gray-600 mb-2">Old Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-key text-gray-400"></i>
                            </span>
                            <input type="password" id="old_password" name="old_password" class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-lime-500 focus:border-lime-500 transition" placeholder="Enter your old password" required>
                        </div>
                    </div>

                    <!-- New Password Input -->
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-600 mb-2">New Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-lock text-gray-400"></i>
                            </span>
                            <input type="password" id="new_password" name="new_password" class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-lime-500 focus:border-lime-500 transition" placeholder="Enter a new password" required>
                        </div>
                    </div>
                    
                    <!-- Confirm New Password Input -->
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-600 mb-2">Confirm New Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-lock text-gray-400"></i>
                            </span>
                            <input type="password" id="confirm_password" name="confirm_password" class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-lime-500 focus:border-lime-500 transition" placeholder="Confirm your new password" required>
                        </div>
                    </div>

                    <!-- Success Message Display -->
                    <?php if (!empty($success_message)): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative text-sm" role="alert">
                            <span><?php echo htmlspecialchars($success_message); ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Error Message Display -->
                    <?php if (!empty($error_message)): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative text-sm" role="alert">
                            <span><?php echo htmlspecialchars($error_message); ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="w-full bg-lime-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-500 transition-colors duration-300 mt-2">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
             <div class="text-center mt-6">
                <a href="index.php" class="text-sm text-lime-600 hover:text-lime-800 hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Admin Home
                </a>
            </div>
        </div>
    </div>

</body>
</html>
