<?php
/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION & DYNAMIC CONTENT
|--------------------------------------------------------------------------
|
| 1. Includes your 'config/db.php' file to get the $conn variable.
| 2. Fetches courses from the database to populate the navbar.
|
*/

// Include your database configuration file
require_once 'config/db.php'; // <-- This is your requested include

$courses = []; // Initialize an empty array for courses

// Check if the connection variable $conn exists and is valid
if (isset($conn) && $conn->connect_error) {
    // Log the error but don't kill the page
    error_log("Connection failed: " . $conn->connect_error);
} elseif (isset($conn)) {
    // We only need the ID and name for the navbar
    $sql = "SELECT id, course_name FROM courses";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Fetch all courses into the array
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
    }
    // Close the connection
    $conn->close();
} else {
    // This else block runs if 'config/db.php' did not create a $conn variable
    error_log("Database connection variable \$conn is not set. Check config/db.php.");
}


/*
|--------------------------------------------------------------------------
| ACTIVE PAGE HELPER FUNCTION
|--------------------------------------------------------------------------
*/

// Get the current path from the server request
$current_page = $_SERVER['REQUEST_URI'];

// Helper function to check if a link is active
function is_active($link_path, $current_page)
{
    // Check if the current page is exactly the link path
    // Or if the current page is '/' (homepage) and the link is '/home'
    if ($current_page == $link_path || ($current_page == '/' && $link_path == '/home')) {
        return 'text-white bg-custom-teal px-3 py-2 rounded-md'; // Active link style
    }
    // Default link style
    return 'text-gray-700 hover:text-custom-teal transition-colors duration-300';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stylish Navbar</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'custom-teal': '#115E59',
                    }
                }
            }
        }
    </script>

    <style>
        /* A small style to make the dropdown animations smoother */
        .group .dropdown-menu {
            display: none;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease-out;
        }

        .group:hover .dropdown-menu {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        /* Styles for the new full-screen mobile menu */
        #mobile-menu {
            transition: opacity 0.3s ease-out;
        }
    </style>
</head>

<body class="font-sans">

    <header class="shadow-lg sticky top-0 z-50 bg-white" data-aos="fade-down">

        <div class="bg-custom-teal text-white px-4 sm:px-6 lg:px-8 py-2">
            <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center text-sm">
                <div class="flex items-center mb-1 sm:mb-0" data-aos="fade-right" data-aos-delay="200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>Mavelikara +91 8191958853</span>
                </div>
                <div class="flex items-center" data-aos="fade-left" data-aos-delay="200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>admin@upfstc.com</span>
                </div>
            </div>
        </div>

        <nav class="bg-white px-4 sm:px-6 lg:px-8 py-4">
            <div class="container mx-auto flex justify-between items-center">

                <a href="/" class="flex items-center" data-aos="fade-in" data-aos-delay="300">
                    <img src="Assets/logo.png" alt="UP FIRE SERVICE TRAINING CENTER Logo" class="h-14 w-auto">
                </a>
             <span>
UP FIRE SERVICE TRAINING CENTER
</span>
                <div class="hidden md:flex items-center space-x-6 font-medium">
                    <a href="/home" class="<?php echo is_active('/home', $current_page); ?>">Home</a>
                    <a href="about-us" class="<?php echo is_active('/about-us', $current_page); ?>">About Us</a>

                    <div class="relative group">
                        <button class="<?php echo is_active('/courses', $current_page); ?> flex items-center">
                            <span>Courses</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div class="dropdown-menu absolute z-10 w-64 bg-white shadow-lg rounded-md py-2 mt-2">
                            <?php if (!empty($courses)) : ?>
                                <?php foreach ($courses as $course) : ?>
                                    <a href="course_details.php?id=<?php echo htmlspecialchars($course['id']); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-custom-teal hover:text-white transition-colors">
                                        <?php echo htmlspecialchars($course['course_name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <span class="block px-4 py-2 text-sm text-gray-500">No courses available.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <a href="placement" class="<?php echo is_active('/placement', $current_page); ?>">Placement</a>
                    <a href="contact" class="<?php echo is_active('/contact', $current_page); ?>">Contact</a>
                </div>

                <div class="hidden md:block" data-aos="fade-in" data-aos-delay="300">
                    <a href="/register" class="bg-custom-teal text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-opacity-90 transition-all duration-300 flex items-center group">
                        REGISTER NOW
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-custom-teal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>

        <div class="bg-amber-500 text-white font-bold px-4 sm:px-6 lg:px-8 py-3" data-aos="fade-up" data-aos-delay="100">
            <div class="container mx-auto text-center sm:text-left">
                <span>UP FIRE SERVICE TRAINING CENTER</span>
            </div>
        </div>
    </header>

    <div id="mobile-menu" class="hidden fixed inset-0 bg-white z-[100] p-6">
        <div class="flex justify-end">
            <button id="mobile-menu-close-button" class="text-custom-teal">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex flex-col space-y-6 mt-8 text-center text-xl font-medium">
            <a href="/home" class="text-gray-700 hover:text-custom-teal">Home</a>
            <a href="about-us" class="text-gray-700 hover:text-custom-teal">About Us</a>

            <div>
                <button id="mobile-courses-toggle" class="text-gray-700 hover:text-custom-teal flex items-center justify-center w-full">
                    <span>Courses</span>
                    <svg id="mobile-courses-arrow" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mobile-courses-list" class="hidden flex flex-col space-y-4 mt-4 text-base font-normal">
                    <?php if (!empty($courses)) : ?>
                        <?php foreach ($courses as $course) : ?>
                            <a href="/course-details.php?id=<?php echo htmlspecialchars($course['id']); ?>" class="text-gray-600 hover:text-custom-teal">
                                <?php echo htmlspecialchars($course['course_name']); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <span class="text-gray-500">No courses available.</span>
                    <?php endif; ?>
                </div>
            </div>

            <a href="placement" class="text-gray-700 hover:text-custom-teal">Placement</a>
            <a href="contact" class="text-gray-700 hover:text-custom-teal">Contact</a>

            <a href="/register" class="bg-custom-teal text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-opacity-90 transition-all duration-300 w-full max-w-xs mx-auto">
                REGISTER NOW
            </a>
        </nav>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800, // Animation duration
            once: true, // Whether animation should happen only once
        });

        // --- New Full-Screen Mobile Menu Logic ---

        // Get all the required elements
        const menuButton = document.getElementById('mobile-menu-button');
        const closeButton = document.getElementById('mobile-menu-close-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        // Elements for the mobile courses accordion
        const coursesToggle = document.getElementById('mobile-courses-toggle');
        const coursesList = document.getElementById('mobile-courses-list');
        const coursesArrow = document.getElementById('mobile-courses-arrow');

        // Event listener for the HAMBURGER button (to open)
        menuButton.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('opacity-100');
        });

        // Event listener for the 'X' CLOSE button (to close)
        closeButton.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('opacity-100');
        });
        
        // Event listener for the mobile COURSES accordion
        coursesToggle.addEventListener('click', () => {
            coursesList.classList.toggle('hidden');
            coursesArrow.classList.toggle('rotate-180');
        });
    </script>

</body>

</html>