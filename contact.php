<?php
session_start(); // Start the session to use for flash messages
include 'config/db.php'; // Include your database connection

$message_sent = null;
$message_type = null;

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. Get Form Data (and sanitize) ---
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // --- 2. Validate Data (Simple) ---
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        // --- 3. Use Prepared Statements (Security) ---
        $sql = "INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
            
            // --- 4. Execute and Give Feedback ---
            if ($stmt->execute()) {
                // Success
                $_SESSION['flash_message'] = "Thank you! Your message has been sent successfully.";
                $_SESSION['message_type'] = "success";
            } else {
                // Database error
                $_SESSION['flash_message'] = "Oops! Something went wrong. Please try again later.";
                $_SESSION['message_type'] = "error";
            }
            $stmt->close();
        } else {
            // SQL prepare error
            $_SESSION['flash_message'] = "Error preparing the statement. Please try again.";
            $_SESSION['message_type'] = "error";
        }
    } else {
        // Validation error
        $_SESSION['flash_message'] = "Please fill out all required fields correctly.";
        $_SESSION['message_type'] = "error";
    }

    $conn->close();
    
    // --- 5. Redirect to prevent form resubmission (PRG Pattern) ---
    header("Location: contact.php");
    exit();
}

// Check for a flash message from the session
if (isset($_SESSION['flash_message'])) {
    $message_sent = $_SESSION['flash_message'];
    $message_type = $_SESSION['message_type'];
    // Unset them so they don't show up again on refresh
    unset($_SESSION['flash_message']);
    unset($_SESSION['message_type']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Brainingsafe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        .contact-page-container {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        /* Custom Colors from your other files */
        .bg-custom-teal { background-color: #115E59; }
        .text-custom-teal { color: #115E59; }
        .border-custom-teal { border-color: #115E59; }
        .hover\:bg-custom-teal-dark:hover { background-color: #0d4a46; }
        .focus\:ring-custom-teal:focus {
            --tw-ring-color: #115E59;
        }

        /* Hero Background */
        .contact-hero {
            /* Replace with your own high-quality image */
            background-image: linear-gradient(rgba(17, 94, 89, 0.7), rgba(17, 94, 89, 0.7)), url('https://images.unsplash.com/photo-1558021211-651403979402?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="contact-page-container bg-gray-50">

    <?php include 'navbar.php'; ?>

    <section class="contact-hero h-[50vh] min-h-[300px] flex items-center justify-center text-white relative overflow-hidden">
        <div class="text-center z-10 p-4">
            <i class="fas fa-envelope-open-text text-6xl mb-4" data-aos="fade-down"></i>
            <h1 class="text-4xl md:text-6xl font-extrabold mb-2" data-aos="fade-up" data-aos-delay="100">
                Get In Touch
            </h1>
            <p class="text-lg md:text-2xl font-light text-gray-200" data-aos="fade-up" data-aos-delay="200">
                We're here to help. Contact us for any query.
            </p>
        </div>
    </section>

    <section class="py-24">
        <div class="container mx-auto max-w-7xl px-6">
            
            <div class="bg-white shadow-2xl rounded-2xl overflow-hidden lg:grid lg:grid-cols-5">
                
                <div class="lg:col-span-2 bg-custom-teal text-white p-8 md:p-12" data-aos="fade-right">
                    <h2 class="text-3xl font-bold mb-4">Contact Information</h2>
                    <p class="text-gray-200 mb-10 leading-relaxed">
                        Our team is ready to answer your questions about our courses, consultancy, and services.
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start space-x-4">
                            <div class="pt-1">
                                <i class="fas fa-map-marker-alt text-2xl text-white opacity-90"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold">Our Address</h3>
                                <p class="text-gray-200">
                                    Brainingsafe Training, 123 Safety Lane, Mavelikara, Kerala, 690101
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="pt-1">
                                <i class="fas fa-phone-alt text-2xl text-white opacity-90"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold">Call Us</h3>
                                <p class="text-gray-200">+91 987 654 3210</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="pt-1">
                                <i class="fas fa-envelope text-2xl text-white opacity-90"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold">Email Us</h3>
                                <p class="text-gray-200">info@brainingsafe.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 border-t border-teal-500 pt-8">
                        <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
                        <div class="flex space-x-5">
                            <a href="#" class="text-gray-200 hover:text-white transition-transform duration-300 transform hover:scale-125">
                                <i class="fab fa-facebook-f text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-200 hover:text-white transition-transform duration-300 transform hover:scale-125">
                                <i class="fab fa-twitter text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-200 hover:text-white transition-transform duration-300 transform hover:scale-125">
                                <i class="fab fa-linkedin-in text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-200 hover:text-white transition-transform duration-300 transform hover:scale-125">
                                <i class="fab fa-instagram text-2xl"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3 p-8 md:p-12" data-aos="fade-left">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Send Us a Message</h2>

                    <?php if ($message_sent): ?>
                        <div class="p-4 mb-6 rounded-lg <?php echo ($message_type == 'success') ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>" role="alert">
                            <i class="fas <?php echo ($message_type == 'success') ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> mr-2"></i>
                            <?php echo $message_sent; ?>
                        </div>
                    <?php endif; ?>
                    <form action="contact.php" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="name" id="name" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-teal focus:border-transparent">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="email" id="email" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-teal focus:border-transparent">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number (Optional)</label>
                                <input type="tel" name="phone" id="phone"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-teal focus:border-transparent">
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                                <input type="text" name="subject" id="subject" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-teal focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                            <textarea name="message" id="message" rows="5" required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-teal focus:border-transparent"></textarea>
                        </div>

                        <div>
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-semibold rounded-lg shadow-lg text-white bg-custom-teal hover:bg-custom-teal-dark transition-all duration-300 transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-teal">
                                Send Message <i class="fas fa-paper-plane ml-3"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full" data-aos="fade-up" data-aos-delay="300">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509!2d144.9537353153164!3d-37.8172099797517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0x5045675218ce7e0!2sMavelikara%2C%20Kerala%2C%20India!5e0!3m2!1sen!2sus!4v1699999999999!5m2!1sen!2sus" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </section>


    <?php include 'footer.php'; ?>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800, // values from 0 to 3000, with step 50ms
            once: true,     // whether animation should happen only once - while scrolling down
        });
    </script>

</body>
</html>