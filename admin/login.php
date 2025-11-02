<?php
session_start();

// Redirect if the admin is already logged in
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // It's better to include the database connection only when needed.
    include '../config/db.php';

    // Using prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT password FROM admin WHERE username = ?");
    if ($stmt) {
        $stmt->bind_param("s", $_POST['username']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            // Verifying the password. Use password_hash() and password_verify() in a real application.
            // For this example, we'll stick to the original direct comparison.
            if ($_POST['password'] === $admin['password']) {
                $_SESSION['admin'] = $_POST['username'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid Username or Password";
            }
        } else {
            $error = "Invalid Username or Password";
        }
        $stmt->close();
    } else {
        $error = "Database query failed. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - UP Fire Service Training Center</title>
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
                     <img class="h-20 w-auto mx-auto" src="../Assets/logo.png" alt="UP Fire Service Training Center Logo">
                </a>
                <h1 class="mt-4 text-2xl font-bold text-slate-800 tracking-wide">
                    UP Fire Service Training Center
                </h1>
                <p class="text-gray-500">Admin Panel Login</p>
            </div>

            <!-- Login Form Card -->
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-xl font-semibold text-center text-gray-700 mb-6">Welcome Back</h2>
                
                <form method="post" action="Login.php" class="space-y-6">
                    <!-- Username Input -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-600 mb-2">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-user text-gray-400"></i>
                            </span>
                            <input type="text" id="username" name="username" class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-lime-500 focus:border-lime-500 transition" placeholder="Enter your username" required>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-600 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-lock text-gray-400"></i>
                            </span>
                            <input type="password" id="password" name="password" class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-lime-500 focus:border-lime-500 transition" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <!-- Error Message Display -->
                    <?php if (!empty($error)): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative text-sm" role="alert">
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="w-full bg-lime-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-500 transition-colors duration-300">
                            Login
                        </button>
                    </div>
                </form>
            </div>
             <div class="text-center mt-6">
                <a href="../index.php" class="text-sm text-lime-600 hover:text-lime-800 hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Website
                </a>
            </div>
        </div>
    </div>

</body>
</html>
