<?php
// --- STEP 1: ADD ERROR REPORTING ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the database configuration
include 'config/db.php';

// --- STEP 2: CHECK DATABASE CONNECTION ---
if (!$conn || $conn->connect_error) {
    die("<div style='font-family: Poppins, sans-serif; padding: 20px; background-color: #fff3f3; border: 1px solid #f00; margin: 20px; border-radius: 8px;'>
            <h1 style='color: #d00;'>Database Connection Failed</h1>
            <p><strong>Error:</strong> " . ($conn ? $conn->connect_error : "The \$conn variable was not created. Check your db.php file.") . "</p>
         </div>");
}

// Initialize variables
$course = null;
$error_message = '';

// Check if an 'id' is provided in the URL
if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    
    $course_id = (int)$_GET['id'];
    
    //
    // --- STEP 3: CHECK YOUR COLUMN NAMES ---
    //
    // The errors you see mean your column names in phpMyAdmin are
    // DIFFERENT from what is written in this query.
    //
    // ▼▼▼ FIX ME ▼▼▼
    // Change 'course_name', 'short_description', 'long_description',
    // 'hero_image_path', and 'card_image_path' to match your database table EXACTLY.
    //
    $sql = "SELECT id, course_name, short_description, long_description, hero_image_path, card_image_path FROM courses WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $course = $result->fetch_assoc();
        } else {
            $error_message = "Sorry, we couldn't find that course.";
        }
        $stmt->close();
    } else {
        $error_message = "Error preparing the SQL statement: " . $conn->error;
    }
    
} else {
    $error_message = "No course selected. Please go back and choose a course.";
}

?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo $course ? htmlspecialchars($course['course_name']) : 'Course Not Found'; ?> - BrainingSafe</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .bg-teal-800 { background-color: #115E59; }
        .text-teal-800 { color: #115E59; }
        .hover\:bg-teal-900:hover { background-color: #134e4a; }
        .border-teal-800 { border-color: #115E59; }
        .text-teal-600 { color: #0d9488; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-gray-50">

    <?php 
    // This includes your navbar
    include 'navbar.php'; 
    ?>


    <?php if ($course): // Only display if the course was found ?>

    <header class="relative h-[60vh] min-h-[400px] w-full flex items-center justify-center text-center text-white" data-aos="zoom-in">
        <div class="absolute inset-0">
            <img src="<?php echo htmlspecialchars($course['hero_image_path']); ?>" 
                 alt="<?php echo htmlspecialchars($course['course_name']); ?> hero image" 
                 class="w-full h-full object-cover"
                 onerror="this.src='https://placehold.co/1920x800/115E59/FFFFFF?text=Image+Not+Found'">
            <div class="absolute inset-0 bg-black opacity-60"></div>
        </div>
        
        <div class="relative z-10 p-6 container mx-auto">
            <a href="courses.php" class="text-sm font-medium text-white opacity-80 hover:opacity-100 transition-opacity" data-aos="fade-down" data-aos-delay="400">
                &larr; Back to All Courses
            </a>
            
            <h1 class="text-4xl md:text-6xl font-extrabold mt-4" data-aos="fade-down" data-aos-delay="500">
                <?php echo htmlspecialchars($course['course_name']); ?>
            </h1>
        </div>
    </header>

    <main class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        
        <div class="flex flex-col lg:flex-row gap-12 lg:gap-16">

            <div class="w-full lg:w-2/3">
                
                <p class="text-xl lg:text-2xl text-gray-700 font-light mb-10 border-l-4 border-teal-800 pl-6" data-aos="fade-right">
                    <?php echo htmlspecialchars($course['short_description']); ?>
                </p>

                <h2 class="text-3xl font-bold text-teal-800 mb-6" data-aos="fade-right" data-aos-delay="100">
                    Course Details
                </h2>

                <div class="prose prose-lg max-w-none" data-aos="fade-up" data-aos-delay="200">
                     
                    <?php 
                        // We echo raw HTML, so do not use htmlspecialchars() here.
                        echo $course['long_description']; 
                    ?>
                </div>
            </div>

            <aside class="w-full lg:w-1/3">
                <div class="lg:sticky lg:top-24 space-y-8">
                
                    <div data-aos="fade-left" data-aos-delay="100">
                        <img src="<?php echo htmlspecialchars($course['card_image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($course['course_name']); ?> card image" 
                             class="rounded-xl shadow-2xl w-full h-auto object-cover"
                             onerror="this.src='https://placehold.co/600x400/115E59/FFFFFF?text=Image+Not+Found'">
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-teal-800" data-aos="fade-left" data-aos-delay="200">
                        <h3 class="text-2xl font-bold text-teal-800 mb-6 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25v3.375c0 .621.504 1.125 1.125 1.125h3.375M16.5 11.25a2.25 2.25 0 0 0-2.25 2.25c0 1.38.82 2.55 1.95 3.038V18.75a.75.75 0 0 0 .75.75h.001c.414 0 .75-.336.75-.75v-2.188c1.13-.488 1.95-1.658 1.95-3.038a2.25 2.25 0 0 0-2.25-2.25Z" /></svg>
                            Course Highlights
                        </h3>
                        
                        <ul class="space-y-4 text-gray-700">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-3 text-teal-600 flex-shrink-0 mt-0.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                <div><strong>Duration:</strong> 40 Hours (Self-Paced)</div>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-3 text-teal-600 flex-shrink-0 mt-0.5"><path d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v.75m-6-6h.008v.008H6v-.008Zm12 0h.008v.008H18v-.008Zm-6 0h.008v.008H12v-.008ZM6 12.75h.008v.008H6v-.008Zm12 0h.008v.008H18v-.008Zm-6 0h.008v.008H12v-.008Z" /><path stroke-linecap="round" stroke-linejoin="round" d="m1.5 6 10.5-4.5L22.5 6l-10.5 4.5L1.5 6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="m1.5 6 10.5 4.5v6l-10.5-4.5v-6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="m22.5 6-10.5 4.5v6l10.5-4.5v-6Z" /></svg>
                                <div><strong>Certification:</strong> Globally Recognized</div>
                            </li>
                        </ul>
                    </div>
                    
                    <div data-aos="fade-up" data-aos-delay="300">
                         <a href="#enroll" class="inline-block w-full text-center bg-teal-800 text-white text-lg font-semibold py-4 px-6 rounded-lg shadow-lg hover:bg-teal-900 transition-all duration-300 transform hover:scale-105">
                            Enroll In This Course
                         </a>
                    </div>
                    
                </div>
            </aside>

        </div>
    </main>

    <?php else: // Show an error message if the course wasn't found OR an error occurred ?>

    <main class="container mx-auto px-6 py-24 text-center">
        <div class="bg-white p-12 rounded-lg shadow-xl max-w-2xl mx-auto" data-aos="fade-up">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-20 h-20 text-red-500 mx-auto mb-6"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Page Error</h1>
            <p class="text-lg text-gray-600 mb-8">
                <?php echo htmlspecialchars($error_message); ?>
            </p>
            <a href="courses.php" 
               class="inline-block bg-teal-800 text-white font-semibold py-3 px-8 rounded-lg shadow-md hover:bg-teal-900 transition-all duration-300 transform hover:scale-105">
                View All Courses
            </a>
        </div>
    </main>

    <?php endif; ?>

    <?php 
    // This includes your footer
    include 'footer.php'; 
    ?>
    
   
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    </script>
</body>
</html>
<?php
// Safely close the database connection
if (isset($conn) && $conn) {
    $conn->close();
}
?>