<?php
// Connect to the database
include 'config/db.php';

// Fetch all hero images, headlines, and descriptions from the database
$result = $conn->query("SELECT image_path, headline, description FROM hero_images ORDER BY id DESC");
$slides = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $slides[] = $row;
    }
} else {
    // Provide a default slide if the database is empty to prevent a blank screen
    $slides[] = [
        'image_path' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=2070&auto=format&fit=crop',
        'headline' => 'Vastu House Design',
        'description' => 'We design beautiful, functional spaces that feel like home. Upload your own images in the admin panel to get started.'
    ];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Section</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        
        :root {
            --accent-color: #22c55e; /* Green-500 from Tailwind */
            --text-light: #f9fafb;
        }

        body { margin: 0; font-family: 'Poppins', sans-serif; }

        .hero-slider {
            width: 100%;
            height: 90vh;
            position: relative;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
            display: flex;
            align-items: center;
        }

        .slide.active { opacity: 1; }

        .slide-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
            animation: kenBurns 20s infinite;
        }

        @keyframes kenBurns { 
            0%, 100% { transform: scale(1.1) rotate(1deg); } 
            50% { transform: scale(1.2) rotate(-1deg); } 
        }

        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(0,0,0,0.7) 30%, transparent 100%);
            z-index: 2;
        }

        .slide-content {
            position: relative;
            z-index: 3;
            color: var(--text-light);
            max-width: 50%;
            padding: 0 8%;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease-out 0.5s, transform 1s ease-out 0.5s;
        }

        .slide.active .slide-content {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-content h1 {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 700;
            margin: 0 0 1rem 0;
            text-shadow: 0 3px 10px rgba(0,0,0,0.5);
            line-height: 1.1;
        }

        .slide-content p {
            font-size: clamp(1rem, 2vw, 1.1rem);
            margin: 0 0 2rem 0;
            line-height: 1.6;
            max-width: 550px;
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 2px 8px rgba(0,0,0,0.5);
        }
        
        /* --- NEW BUTTON STYLE --- */
        .cta-button {
            display: inline-block;
            padding: 12px 32px;
            background-color: transparent; /* Transparent background */
            color: white; /* White text */
            text-decoration: none;
            font-weight: 600;
            border-radius: 50px;
            border: 2px solid white; /* White border */
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        /* Hover effect: fills the button with color */
        .cta-button:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.4);
        }

        .slider-nav {
            position: absolute;
            z-index: 10;
            bottom: 30px;
            right: 8%;
            display: flex;
            gap: 1rem;
        }
        
        .nav-arrow {
            width: 50px;
            height: 50px;
            background-color: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }

        .nav-arrow:hover {
            background-color: var(--accent-color);
            transform: scale(1.1);
        }

        /* --- RESPONSIVE CHANGES FOR MOBILE --- */
        @media (max-width: 768px) {
            .hero-slider { height: 80vh; }
            
            .slide-content {
                max-width: 90%;
                padding: 0 5%;
                text-align: center; /* Center aligns all content (h1, p, button) */
            }

            .cta-button {
                /* Smaller button for mobile screens */
                padding: 10px 24px;
                font-size: 0.9rem;
            }

            .slider-nav {
                left: 50%;
                transform: translateX(-50%);
                right: auto;
            }
        }
    </style>
</head>
<body>
    <div class="hero-slider">
        <?php foreach ($slides as $index => $slide): ?>
            <div class="slide<?php if ($index === 0) echo ' active'; ?>">
                <img src="<?php echo htmlspecialchars($slide['image_path']); ?>" class="slide-background" alt="Hero Banner">
                
                <div class="slide-content">
                    <h1><?php echo htmlspecialchars($slide['headline']); ?></h1>
                    <p><?php echo htmlspecialchars($slide['description']); ?></p>
                    <a href="/contact" class="cta-button">Get In Touch</a>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if (count($slides) > 1): ?>
            <div class="slider-nav">
                <div class="nav-arrow" id="prev-slide"><i class="fas fa-arrow-left"></i></div>
                <div class="nav-arrow" id="next-slide"><i class="fas fa-arrow-right"></i></div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slides = document.querySelectorAll('.slide');
            const nextBtn = document.getElementById('next-slide');
            const prevBtn = document.getElementById('prev-slide');
            
            if (slides.length <= 1) return;

            let currentIndex = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
            }

            function nextSlide() {
                currentIndex = (currentIndex + 1) % slides.length;
                showSlide(currentIndex);
            }

            function prevSlide() {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                showSlide(currentIndex);
            }

            function startSlider() {
                slideInterval = setInterval(nextSlide, 7000);
            }

            function resetSliderInterval() {
                clearInterval(slideInterval);
                startSlider();
            }

            if (nextBtn && prevBtn) {
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    resetSliderInterval();
                });

                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    resetSliderInterval();
                });
            }

            showSlide(0);
            startSlider();
        });
    </script>
</body>
</html>