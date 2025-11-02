<?php
// Show errors for debugging (you can remove this in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include database connection
$db_file = 'config/db.php';
if (file_exists($db_file)) {
    include $db_file;
} else {
    // Handle error - file not found
    die("Error: Database configuration file not found. Make sure 'config/db.php' exists.");
}

// Check connection
if (!isset($conn) || $conn->connect_error) {
    die("Database Connection Failed: " . (isset($conn) ? $conn->connect_error : 'Unknown error. Check db.php.'));
}

// --- MODIFICATION 1: FETCH ALL PLACEMENTS INTO AN ARRAY ---
// Fetch all placement records
$placements_result = $conn->query("SELECT * FROM placements ORDER BY id DESC");

// Check if query was successful
if (!$placements_result) {
    die("Database Query Failed: " . $conn->error);
}

// Fetch all rows into an array to use multiple times
$placements = [];
if ($placements_result->num_rows > 0) {
    while($row = $placements_result->fetch_assoc()) {
        $placements[] = $row;
    }
}
// We no longer need the raw result
$placements_result->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placements - Uttar Pradesh Fire Service Training Center</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Apply the 'Inter' font to the whole page */
        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            overflow-x: hidden; /* Prevents horizontal scroll from AOS */
        }

        /* --- Global Theme Colors --- */
        .bg-custom-teal { background-color: #115E59; }
        .text-custom-teal { color: #115E59; }
        .border-custom-teal { border-color: #115E59; }
        .hover\:bg-custom-teal-dark:hover { background-color: #0d4a46; }
        .bg-teal-pattern {
            background-color: #115E59;
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.1) 1px, transparent 0);
            background-size: 20px 20px;
        }

        /* --- Hero Collage Styles --- */
        .hero-collage-img {
            border-radius: 1.25rem; /* rounded-2xl */
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2), 0 8px 10px -6px rgba(0,0,0,0.2);
            transition: all 0.3s ease-in-out;
            border: 4px solid white;
        }
        .hero-collage-img:hover {
            transform: scale(1.05);
            z-index: 10;
        }

        /* --- Placement Card Styles --- */
        .placement-card {
            background: #fff;
            border-radius: 1.25rem; /* rounded-2xl */
            border: 1px solid #e5e7eb; /* border-gray-200 */
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            transition: all 0.3s ease-in-out;
            position: relative;
            overflow: hidden; /* To contain the quote icon */
        }
        .placement-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(17, 94, 89, 0.1);
        }
        
        /* Profile image in the card */
        .placement-card-img {
            width: 100px; /* 100px */
            height: 100px; /* 100px */
            border-radius: 50%; /* rounded-full */
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: absolute;
            top: 2rem; /* p-8 */
            right: 2rem; /* p-8 */
        }

        /* Big Quote Icon */
        .placement-card::before {
            content: '\f10d'; /* Font Awesome quote-left icon */
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 6rem; /* text-7xl */
            color: #115E59; /* text-custom-teal */
            opacity: 0.07;
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 1;
            transform: rotate(-10deg);
        }
        
        .placement-card-content {
            position: relative;
            z-index: 2;
        }
    </style>
</head>
<body class="bg-gray-50">

    <?php include 'navbar.php'; ?>

    <section class="bg-teal-pattern relative pt-20 pb-24 md:pt-32 md:pb-36">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div class="text-white text-center lg:text-left" data-aos="fade-right">
                    <nav class="flex mb-4 justify-center lg:justify-start" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="index.php" class="inline-flex items-center text-sm font-medium text-gray-200 hover:text-white">
                                    <i class="fas fa-home mr-2"></i> Home
                                </a>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                                    <span class="ml-1 text-sm font-medium text-gray-400 md:ml-2">Placements</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold mb-6" style="text-shadow: 0 3px 5px rgba(0,0,0,0.2);">
                        Our Placed Heroes
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-200 max-w-xl mx-auto lg:mx-0">
                        See where our training leads. We are proud of our graduates who now serve in fire departments and private industries across the nation.
                    </p>
                </div>

                <div class="relative h-96" data-aos="fade-left" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1711993429181-19905f9b84ec?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8Z3JhZHVhdGUlMjB0ZWFtfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                         alt="Graduates" 
                         class="hero-collage-img absolute top-0 left-0 w-3/4 h-72 object-cover"
                         data-aos="fade-up" data-aos-delay="400">
                    
                    <img src="https://plus.unsplash.com/premium_photo-1663075966038-6b37cc036924?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8T24lMjBEdXR5JTIwRmlyZWZpZ2h0ZXJ8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" 
                         alt="On Duty Firefighter" 
                         class="hero-collage-img absolute bottom-0 right-0 w-2/3 h-64 object-cover"
                         data-aos="fade-right" data-aos-delay="600">
                </div>

            </div>
        </div>
    </section>

    <section class="py-20 bg-white shadow-inner">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
                <h3 class="text-3xl lg:text-4xl font-extrabold text-gray-800 mb-6">
                    Celebrating Our Graduates
                </h3>
                <p class="text-lg text-gray-600 leading-relaxed mb-10">
                    We are proud of every student who has successfully completed our training and is now serving the community.
                </p>
            </div>

            <?php if (!empty($placements)): ?>
                <div class="flex flex-wrap justify-center gap-x-5 gap-y-4" data-aos="fade-up" data-aos-delay="100">
                    <?php foreach ($placements as $student): ?>
                        <span class="inline-flex items-center bg-gray-100 text-custom-teal text-base font-semibold px-5 py-2 rounded-full border border-gray-200 shadow-sm">
                            <i class="fas fa-user-graduate mr-2 opacity-80"></i>
                            <?php echo htmlspecialchars($student['student_name']); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-center text-gray-500 text-lg">Our first batch of graduates will be listed here soon!</p>
            <?php endif; ?>

        </div>
    </section>

    <section class="py-24 lg:py-32">
        <div class="container mx-auto px-6">

            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-4">Success Stories</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Our graduates are our greatest achievements. Read messages from our alumni and learn about their journey from trainee to professional.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <?php if (!empty($placements)): ?>
                    <?php 
                    $delay = 0;
                    foreach ($placements as $row): // <-- Changed to foreach
                        $delay += 100; // Increment delay for staggered animation
                    ?>
                        <div class="placement-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <img src="<?php echo htmlspecialchars($row['profile_image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['student_name']); ?>"
                                 class="placement-card-img">
                            
                            <div class="placement-card-content p-8">
                                <p class="text-lg text-gray-600 leading-relaxed mt-28 mb-6 italic">
                                    "<?php echo nl2br(htmlspecialchars($row['message'])); ?>"
                                </p>
                                <div class="border-t border-gray-200 pt-6">
                                    <h3 class="text-2xl font-bold text-gray-800">
                                        <?php echo htmlspecialchars($row['student_name']); ?>
                                    </h3>
                                    <p class="text-custom-teal font-semibold text-lg">
                                        <?php echo htmlspecialchars($row['position']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; // <-- Changed to endforeach ?>
                <?php else: ?>
                    <p class="text-center text-gray-500 col-span-3 text-lg">No placement stories have been added yet. Check back soon!</p>
                <?php endif; ?>

            </div> </div> </section>

    <section class="bg-teal-pattern py-24">
        <div class="container mx-auto px-6 text-center" data-aos="zoom-in">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6">Your Future Starts Here</h2>
            <p class="text-xl text-gray-200 max-w-2xl mx-auto mb-10">
                Ready to begin your journey? Our training center is the first step towards a rewarding career in fire and safety.
            </p>
            <div>
                <a href="/contact" class="inline-flex items-center bg-white text-custom-teal font-bold text-lg px-10 py-4 rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-paper-plane mr-3"></i>
                    Apply Now
                </a>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,  // Animation duration
            once: true,     // Whether animation should happen only once
            delay: 100,     // Delay for animations
            offset: 50,     // Offset (in px) from the original trigger point
        });
    </script>

</body>
</html>
<?php 
// Close connection
// Assuming footer.php or another included file handles the connection close.
// If not, the connection will be closed automatically when the script ends.
// We explicitly close it here if it's still set.
if(isset($conn)) { 
    $conn->close(); 
} 
?>