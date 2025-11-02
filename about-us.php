<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Uttar Pradesh Fire Service Training Center</title>

    <!-- 1. Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- 2. Font Awesome (for Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- 3. AOS (Animate on Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- 4. Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- 5. Custom Styles for the Page -->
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
        .hover\:shadow-teal:hover {
            box-shadow: 0 10px 25px -5px rgba(17, 94, 89, 0.2), 0 8px 10px -6px rgba(17, 94, 89, 0.2);
        }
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

        /* --- Mission/Vision Card Styles --- */
        .info-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            transition: all 0.3s ease-in-out;
        }
        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(17, 94, 89, 0.1);
        }
        .info-card-icon {
            font-size: 3rem;
            color: #115E59;
            opacity: 0.15;
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            transform: rotate(-15deg);
        }

        /* --- Leadership Card Styles --- */
        .team-card {
            transition: all 0.3s ease;
        }
        .team-card:hover .team-card-img {
            transform: scale(1.05);
        }
        .team-card:hover .team-card-title {
            color: #115E59; /* text-custom-teal */
        }
        .team-card-img-wrapper {
            overflow: hidden;
            border-radius: 1rem; /* rounded-xl */
        }
        .team-card-img {
            transition: all 0.3s ease;
        }
        .team-card-title {
            transition: all 0.3s ease;
        }
        
    </style>
</head>
<body class="bg-white">

    <!-- ===== NAVBAR ===== -->
    <?php include 'navbar.php'; ?>

    <!-- ===== ABOUT US HERO SECTION ===== -->
    <section class="bg-teal-pattern relative pt-20 pb-24 md:pt-32 md:pb-36">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <!-- Hero Text Content -->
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
                                    <span class="ml-1 text-sm font-medium text-gray-400 md:ml-2">About Us</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold mb-6" style="text-shadow: 0 3px 5px rgba(0,0,0,0.2);">
                        About Our Center
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-200 max-w-xl mx-auto lg:mx-0">
                        Forging the next generation of heroes. Discover our story, our mission, and our unwavering commitment to public safety.
                    </p>
                </div>

                <!-- Hero Image Collage -->
                <div class="relative h-96" data-aos="fade-left" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1692085654509-73cf8c728311?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8RmlyZSUyMERyaWxsJTIwVHJhaW5pbmd8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" 
                         alt="Fire Drill Training" 
                         class="hero-collage-img absolute top-0 left-0 w-2/3 h-64 object-cover"
                         data-aos="fade-up" data-aos-delay="400">
                    
                    <img src="https://images.unsplash.com/photo-1734445007950-3f529fc56e6f?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fFJlc2N1ZSUyMFRyYWluaW5nfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                         alt="Rescue Training" 
                         class="hero-collage-img absolute bottom-0 right-0 w-3/4 h-80 object-cover"
                         data-aos="fade-right" data-aos-delay="600">
                </div>

            </div>
        </div>
    </section>

    <!-- ===== SECTION 2: WHO WE ARE (Mission & Vision) ===== -->
    <section class="py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <!-- Left Column: Who We Are Text -->
                <div data-aos="fade-right">
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-6">Who We Are</h2>
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        The **Uttar Pradesh Fire Service Training Center** is the state's premier institution, established under government mandate to provide comprehensive, practical, and internationally-recognized training in fire science, safety, and disaster management.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed mb-6">
                        Founded on the principles of discipline, courage, and service, our center is more than just a school; it is a forging ground for professionals who dedicate their lives to protecting our communities.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Our faculty consists of decorated ex-service members and industry experts who bring decades of on-the-ground experience to the classroom and training field. We ensure every recruit graduates not just with a certificate, but with the confidence and competence to act decisively in the face of an emergency.
                    </p>
                </div>

                <!-- Right Column: Mission & Vision Cards -->
                <div class="space-y-8">
                    <!-- Mission Card -->
                    <div class="info-card relative" data-aos="fade-left" data-aos-delay="100">
                        <i class="fas fa-bullseye info-card-icon"></i>
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">Our Mission</h3>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            To train and develop a corps of highly skilled, mentally tough, and ethically grounded fire and safety professionals capable of safeguarding lives, property, and the environment against all hazards.
                        </p>
                    </div>
                    <!-- Vision Card -->
                    <div class="info-card relative" data-aos="fade-left" data-aos-delay="200">
                        <i class="fas fa-eye info-card-icon"></i>
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">Our Vision</h3>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            To be a Center of Excellence in fire and disaster management, setting the national benchmark for training, innovation, and community safety leadership.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== SECTION 3: CORE VALUES / WHY CHOOSE US ===== -->
    <section class="bg-gray-50 py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-4">Our Core Values</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Our principles guide every action, lecture, and drill. They are the bedrock of our institution.
                </p>
            </div>

            <!-- Feature Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Feature 1: Courage -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon bg-red-100 text-red-600 mx-auto">
                        <i class="fas fa-shield-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Courage</h3>
                    <p class="text-gray-600">Facing danger with a calm mind and a brave heart.</p>
                </div>
                
                <!-- Feature 2: Discipline -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon bg-indigo-100 text-indigo-600 mx-auto">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Discipline</h3>
                    <p class="text-gray-600">Upholding the highest standards of personal and professional conduct.</p>
                </div>

                <!-- Feature 3: Service -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon bg-amber-100 text-amber-600 mx-auto">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Service</h3>
                    <p class="text-gray-600">A selfless commitment to the safety and well-being of our community.</p>
                </div>

                <!-- Feature 4: Integrity -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon bg-green-100 text-green-600 mx-auto">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Integrity</h3>
                    <p class="text-gray-600">Doing what is right, always, even when no one is watching.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 4: OUR FUTURE SCOPE ===== -->
    <section class="bg-white py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Left Column: Image -->
                <div class="relative h-96 lg:h-[500px]" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1759193531678-57b7ba3e603d?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fEZ1dHVyZSUyMENhbXB1c3xlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                         alt="Future Campus" 
                         class="absolute w-full h-full object-cover rounded-2xl shadow-xl">
                    <div class="absolute -bottom-8 -right-8 bg-custom-teal p-8 rounded-2xl shadow-2xl w-2/3" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-2xl font-bold text-white">2026 Expansion</h4>
                        <p class="text-gray-200 mt-2">New state-of-the-art simulation wing and research center.</p>
                    </div>
                </div>

                <!-- Right Column: Future Scope Text -->
                <div data-aos="fade-left" data-aos-delay="100">
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-6">Our Future Scope</h2>
                    <p class="text-lg text-gray-600 leading-relaxed mb-8">
                        The future of public safety is built on innovation. We are committed to continuous improvement and expansion to meet the evolving challenges of our world.
                    </p>
                    <ul class="space-y-6">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-custom-teal text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="text-xl font-bold text-gray-800">Regional Hub for Excellence</h4>
                                <p class="text-gray-600">To become the primary disaster management training hub for all of South Asia.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-custom-teal text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="text-xl font-bold text-gray-800">Advanced Drone & Robotics Unit</h4>
                                <p class="text-gray-600">Integrating drone technology and robotics for search, rescue, and hazard assessment.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-custom-teal text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="text-xl font-bold text-gray-800">Cyber-Security for Infrastructure</h4>
                                <p class="text-gray-600">Launching new courses to protect critical infrastructure from digital threats.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 5: MEET THE LEADERSHIP ===== -->
    <section class="bg-gray-50 py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-4">Meet Our Leadership</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Guided by visionaries with decades of experience in service and education.
                </p>
            </div>

            <!-- Leadership Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Leader 1 -->
                <div class="team-card text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="team-card-img-wrapper shadow-lg mb-6">
                        <img src="https://placehold.co/400x400/1f2937/FFFFFF?text=Director" alt="Director" class="team-card-img w-full h-full object-cover">
                    </div>
                    <h3 class="team-card-title text-2xl font-bold text-gray-800">A. K. Sharma (IPS)</h3>
                    <p class="text-custom-teal font-semibold">Director General</p>
                    <p class="text-gray-600 mt-2">A visionary leader dedicated to modernizing the state's fire and emergency services.</p>
                </div>

                <!-- Leader 2 -->
                <div class="team-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-card-img-wrapper shadow-lg mb-6">
                        <img src="https://placehold.co/400x400/374151/FFFFFF?text=Instructor" alt="Chief Instructor" class="team-card-img w-full h-full object-cover">
                    </div>
                    <h3 class="team-card-title text-2xl font-bold text-gray-800">R. S. Singh</h3>
                    <p class="text-custom-teal font-semibold">Chief Instructor</p>
                    <p class="text-gray-600 mt-2">30+ years of active duty and decorated for bravery. Now shaping our new recruits.</p>
                </div>

                <!-- Leader 3 -->
                <div class="team-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="team-card-img-wrapper shadow-lg mb-6">
                        <img src="https://placehold.co/400x400/4b5563/FFFFFF?text=Dean" alt="Head of Academics" class="team-card-img w-full h-full object-cover">
                    </div>
                    <h3 class="team-card-title text-2xl font-bold text-gray-800">Dr. Meera Gupta</h3>
                    <p class="text-custom-teal font-semibold">Head of Academics</p>
                    <p class="text-gray-600 mt-2">Oversees our internationally-recognized curriculum and safety certifications.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== SECTION 6: CALL TO ACTION (CTA) ===== -->
    <section class="bg-teal-pattern py-24">
        <div class="container mx-auto px-6 text-center" data-aos="zoom-in">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6">Join the Ranks of Heroes</h2>
            <p class="text-xl text-gray-200 max-w-2xl mx-auto mb-10">
                Are you ready to build a career in service, courage, and discipline? Our admissions are now open.
            </WELCOME>
            <div>
                <a href="/contact" class="inline-flex items-center bg-white text-custom-teal font-bold text-lg px-10 py-4 rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-paper-plane mr-3"></i>
                    Apply Now
                </a>
                <a href="/courses" class="inline-flex items-center bg-transparent text-white font-semibold text-lg px-10 py-4 rounded-lg border-2 border-white ml-0 mt-4 sm:ml-4 sm:mt-0 hover:bg-white hover:text-custom-teal transition-all duration-300">
                    <i class="fas fa-book-open mr-3"></i>
                    View Courses
                </a>
            </div>
        </div>
    </section>


    <!-- ===== FOOTER ===== -->
    <?php include 'footer.php'; ?>


    <!-- 6. AOS (Animate on Scroll) JS Initialization -->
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
