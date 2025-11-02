<?php
// This assumes db.php is in a 'config' folder
include 'config/db.php';

// Fetch all courses - This is from your original file
$result = $conn->query("SELECT * FROM courses ORDER BY id DESC");
$i = 0; // Initialize counter for AOS delay
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Courses - BrainingSafe</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation Library CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Font (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        /* Custom Tailwind colors from your original file */
        .bg-teal-800 { background-color: #115E59; }
        .text-teal-800 { color: #115E59; }
        .hover\:bg-teal-900:hover { background-color: #134e4a; }
        .border-teal-800 { border-color: #115E59; }

        /* This is the magic for 3-line description truncation */
        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Stylish Page Header -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-16 text-center" data-aos="fade-down">
            <h1 class="text-4xl md:text-5xl font-bold text-teal-800 mb-3">Our Professional Courses</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Explore our expert-led courses designed to enhance your skills and ensure workplace safety.
            </p>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="container mx-auto px-6 py-16">
        
        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    
                    <!-- Stylish Course Card -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col transition-all duration-300 hover:shadow-2xl hover:-translate-y-2"
                         data-aos="fade-up" data-aos-delay="<?php echo ($i % 3) * 100; $i++; ?>">
                        
                        <!-- Card Image -->
                        <div class="h-56 w-full overflow-hidden">
                            <img class="w-full h-full object-cover transition-transform duration-300 hover:scale-110" 
                                 src="<?php echo htmlspecialchars($row['card_image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['course_name']); ?>"
                                 onerror="this.src='https://placehold.co/600x400/115E59/FFFFFF?text=Image+Not+Found'">
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6 flex-grow flex flex-col">
                            <!-- Course Name -->
                            <h3 class="text-2xl font-bold text-teal-800 mb-3">
                                <?php echo htmlspecialchars($row['course_name']); ?>
                            </h3>
                            
                            <!-- Truncated Short Description -->
                            <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">
                                <?php echo htmlspecialchars($row['short_description']); ?>
                            </p>
                            
                            <!-- View Details Button (pushed to bottom) -->
                            <div class="mt-auto">
                                <a href="course_details.php?id=<?php echo $row['id']; ?>" 
                                   class="inline-block w-full text-center bg-teal-800 text-white font-semibold py-3 px-5 rounded-lg shadow-md hover:bg-teal-900 transition-all duration-300 transform hover:scale-105">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- End Course Card -->

                <?php endwhile; ?>
            <?php else: ?>
                <!-- No Courses Found Message -->
                <p class="text-center text-gray-500 col-span-3 text-lg" data-aos="fade-in">
                    No courses are available at this time. Please check back soon!
                </p>
            <?php endif; ?>

        </div>
    </main>
    
   
    <!-- AOS Animation Init Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800, // Animation duration in ms
            once: true,     // Whether animation should happen only once
            offset: 50      // Offset (in px) from the original trigger point
        });
    </script>
</body>
</html>
<?php
// Close the database connection
if ($conn) {
    $conn->close();
}
?>
