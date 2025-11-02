<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uttar Pradesh Fire Service Training Center</title>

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

        /* --- Section 1: Service Card Styles --- */
        .service-icon-wrapper {
            width: 80px;
            height: 80px;
            background-color: #115E59;
            color: white;
            border-radius: 1.5rem; /* rounded-3xl */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem; /* text-4xl */
            margin-bottom: 1.5rem; /* mb-6 */
            transition: all 0.3s ease-in-out;
            border: 4px solid #fff;
            box-shadow: 0 10px 20px rgba(17, 94, 89, 0.2);
        }
        .service-card:hover .service-icon-wrapper {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 25px rgba(17, 94, 89, 0.3);
        }
        .card-read-more {
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            color: #115E59;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-read-more .arrow-icon {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-read-more:hover { color: #0d4a46; }
        .card-read-more:hover .arrow-icon { transform: translateX(5px); }

        /* --- Section 3: "Why Choose Us" Feature Card --- */
        .feature-card {
            background-color: #fff;
            padding: 2rem;
            border-radius: 1.25rem; /* rounded-2xl */
            border: 1px solid #e5e7eb; /* border-gray-200 */
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: all 0.3s ease-in-out;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 15px -3px rgba(17, 94, 89, 0.1), 0 4px 6px -4px rgba(17, 94, 89, 0.1);
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 1rem; /* rounded-xl */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.875rem; /* text-3xl */
            margin-bottom: 1rem;
        }

        /* --- Section 4: Image Collage --- */
        .image-collage-wrapper {
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 1.25rem; /* rounded-2xl */
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);
        }
        .image-collage-wrapper:hover {
            transform: scale(1.03);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
        }
        .image-collage-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .image-collage-wrapper:hover img {
            transform: scale(1.1);
        }

        /* --- Section 5: Testimonials --- */
        .testimonial-card {
            position: relative;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.07);
        }
        .testimonial-quote-icon {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            font-size: 3rem;
            color: #115E59;
            opacity: 0.1;
            transform: rotate(-10deg);
        }
        .testimonial-stars {
            color: #f59e0b; /* amber-500 */
        }

    </style>
</head>
<body class="bg-white">

   
    
    <!-- ===== SECTION 1: SERVICES (Your previous component, integrated) ===== -->
    <!-- This starts the "long scroll" page content -->
    <div class="relative bg-white">
        <!-- Background section with new dot pattern. -->
        <div class="bg-teal-pattern pt-20 pb-64 md:pb-72 lg:pb-80">
            <div class="container mx-auto px-6 text-center">
                <!-- This space is intentionally left blank for the card overlap -->
            </div>
        </div>

        <!-- Service Cards Section. -->
        <section class="container mx-auto px-6 -mt-48 md:-mt-56 lg:-mt-64 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Service Card 1: Health & Safety Courses -->
                <div class="service-card bg-white p-8 pt-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 relative flex flex-col items-center text-center"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">
                        Health & Safety Courses
                    </h3>
                    <p class="text-gray-600 mb-6 leading-relaxed flex-grow">
                        We offer internationally recognized courses for a high-demand career in health and safety management.
                    </p>
                    <a href="#" class="card-read-more justify-center mt-4">
                        <span>Read More</span> <i class="fas fa-arrow-right ml-2 text-sm arrow-icon"></i>
                    </a>
                </div>

                <!-- Service Card 2: Corporate Training -->
                <div class="service-card bg-white p-8 pt-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 relative flex flex-col items-center text-center"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">
                        Fire Drills & Corporate Training
                    </h3>
                    <p class="text-gray-600 mb-6 leading-relaxed flex-grow">
                        Protect your workforce. We provide on-site corporate training and live fire drill simulations.
                    </p>
                    <a href="#" class="card-read-more justify-center mt-4">
                        <span>Read More</span> <i class="fas fa-arrow-right ml-2 text-sm arrow-icon"></i>
                    </a>
                </div>

                <!-- Service Card 3: Management Consultancy -->
                <div class="service-card bg-white p-8 pt-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 relative flex flex-col items-center text-center"
                    data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">
                        Safety Management Consultancy
                    </h3>
                    <p class="text-gray-600 mb-6 leading-relaxed flex-grow">
                        Our experts help organizations build and maintain the highest standards of occupational safety.
                    </p>
                    <a href="#" class="card-read-more justify-center mt-4">
                        <span>Read More</span> <i class="fas fa-arrow-right ml-2 text-sm arrow-icon"></i>
                    </a>
                </div>
            </div>
        </section>
    </div>

    <!-- ===== SECTION 2: ABOUT US & ACCREDITATION ===== -->
    <section class="bg-white py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-16 lg:gap-24">
                
                <!-- Left Column: Descriptive Text -->
                <div class="text-center lg:text-left" data-aos="fade-right" data-aos-delay="200">
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-6">
                        Uttar Pradesh Fire Service Training Center
                    </h2>
                    <p class="text-lg md:text-xl text-gray-700 leading-relaxed mb-6">
                        Welcome to the premier training institute for fire and safety professionals. We provide world-class, practical training and consultancy services of international quality.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed mb-10">
                        Our team of professional trainers and ex-service members brings decades of real-world experience, ensuring our graduates are ready for any challenge.
                    </p>
                    <a href="/about-us" class="inline-flex items-center bg-custom-teal text-white font-semibold text-lg px-8 py-4 rounded-lg shadow-lg hover:bg-custom-teal-dark hover:shadow-teal transition-all duration-300 transform hover:-translate-y-1">
                        LEARN MORE ABOUT US <i class="fas fa-chevron-right ml-3 text-sm"></i>
                    </a>
                </div>

                <!-- Right Column: Logos (Accreditation) -->
                <div class="w-full" data-aos="fade-left" data-aos-delay="400">
                    <div class="space-y-8">
                        <!-- Logo 1 -->
                        <div class="w-full bg-white p-6 rounded-2xl border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center space-x-6">
                            <!-- Replace with your actual logo image -->
                            <img src="https://placehold.co/100x100/115E59/FFFFFF?text=UPFS&font=inter" alt="UPFS Training Logo" class="h-20 w-20 rounded-lg flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold text-gray-700">Official UP Government Partner</p>
                                <p class="text-md text-gray-500">Recognized Learning Partner</p>
                                <div class="mt-2">
                                    <span class="inline-block bg-amber-500 text-white text-xs px-3 py-1 rounded-full font-bold">GOLD RATED</span>
                                </div>
                            </div>
                        </div>

                        <!-- Logo 2 -->
                        <div class="w-full bg-white p-6 rounded-2xl border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center space-x-6">
                            <!-- Replace with your actual logo image -->
                            <img src="https://placehold.co/100x100/3B82F6/FFFFFF?text=ISO&font=inter" alt="Accredited Provider Logo" class="h-20 w-20 rounded-lg flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold text-gray-700">ISO 9001:2015 Certified</p>
                                <p class="text-md text-gray-500">International Quality Standards</p>
                                <div class="mt-2">
                                    <span class="inline-block bg-indigo-600 text-white text-xs px-3 py-1 rounded-full font-bold">CERTIFIED</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== SECTION 3: "WHY CHOOSE US" FEATURES ===== -->
    <section class="bg-gray-50 py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-4">Our Commitment to Excellence</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    We provide world-class training and consultancy services, ensuring you receive the cutting-edge knowledge and skills required to excel.
                </p>
            </div>

            <!-- Feature Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Feature 1: Live Fire Drills -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon bg-red-100 text-red-600 mx-auto">
                        <i class="fas fa-fire"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Live Fire Drills</h3>
                    <p class="text-gray-600">State-of-the-art live-fire simulators for real-world practical experience.</p>
                </div>
                
                <!-- Feature 2: Expert Instructors -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon bg-indigo-100 text-indigo-600 mx-auto">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Expert Instructors</h3>
                    <p class="text-gray-600">Learn from decorated ex-service members and industry professionals.</p>
                </div>

                <!-- Feature 3: Modern Equipment -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon bg-amber-100 text-amber-600 mx-auto">
                        <i class="fas fa-helmet-safety"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Modern Equipment</h3>
                    <p class="text-gray-600">Train with the latest firefighting apparatus, tools, and safety gear.</p>
                </div>

                <!-- Feature 4: Career Placement -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon bg-green-100 text-green-600 mx-auto">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">100% Placement Aid</h3>
                    <p class="text-gray-600">Dedicated placement cell with connections to top public and private sector jobs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 4: IMAGE GALLERY "COLLEGE ALBUM" ===== -->
    <section class="bg-white py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-4">A Glimpse Into Our Training</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    See our recruits in action, mastering the skills that save lives. This is where dedication meets practical experience.
                </p>
            </div>

            <!-- Unique Image Collage Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Left Column: 1 Tall Image -->
                <div class="image-collage-wrapper h-96 md:h-[620px]" data-aos="fade-right" data-aos-delay="100">
                    <img src="https://plus.unsplash.com/premium_photo-1661490061456-00879b843549?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8TGl2ZSUyMGZpcmUlMjBkcmlsbCUyMHRyYWluaW5nfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Live fire drill training" class="h-full w-full object-cover">
                </div>

                <!-- Right Column: 2 Stacked Images -->
                <div class="flex flex-col gap-8">
                    <div class="image-collage-wrapper h-72" data-aos="fade-left" data-aos-delay="200">
                         <img src="https://images.unsplash.com/photo-1646579886135-068c73800308?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fENsYXNzcm9vbSUyMHRyYWluaW5nJTIwc2Vzc2lvbnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Classroom training session" class="h-full w-full object-cover">
                    </div>
                    <div class="image-collage-wrapper h-72" data-aos="fade-left" data-aos-delay="300">
                         <img src="https://images.unsplash.com/photo-1632674823968-bc0d9c5f25ff?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fEVxdWlwbWVudCUyMGhhbmRsaW5nJTIwdHJhaW5pbmd8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" alt="Equipment handling training" class="h-full w-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Collage Row 2 (Reversed) -->
             <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center mt-8">
                 <!-- Left Column: 2 Stacked Images -->
                <div class="flex flex-col gap-8 lg:order-last">
                    <div class="image-collage-wrapper h-72" data-aos="fade-right" data-aos-delay="200">
                         <img src="https://images.unsplash.com/photo-1734445007114-0be4c9d2b3b8?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fFRlYW0lMjByZXNjdWUlMjBleGVyY2lzZXxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Team rescue exercise" class="h-full w-full object-cover">
                    </div>
                    <div class="image-collage-wrapper h-72" data-aos="fade-right" data-aos-delay="300">
                         <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8R3JhZHVhdGlvbiUyMGNlcmVtb255fGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Graduation ceremony" class="h-full w-full object-cover">
                    </div>
                </div>

                <!-- Right Column: 1 Tall Image -->
                <div class="image-collage-wrapper h-96 md:h-[620px] lg:order-first" data-aos="fade-left" data-aos-delay="100">
                    <img src="https://plus.unsplash.com/premium_photo-1663075820840-2e401fa084f1?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8UmVzY3VlJTIwc2ltdWxhdGlvbiUyMHRyYWluaW5nfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Rescue simulation training" class="h-full w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 5: TESTIMONIALS ===== -->
    <section class="bg-gray-50 py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-4">What Our Graduates Say</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Our alumni are our greatest pride. See how their training at UPFSTC prepared them for a successful career.
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Testimonial 1 -->
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-quote-left testimonial-quote-icon"></i>
                    <div class="testimonial-stars mb-4">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 text-lg italic leading-relaxed mb-6">"The practical training was intense and incredibly realistic. I felt 100% prepared for my first day on the job. The instructors are true professionals."</p>
                    <div class="flex items-center">
                        <img src="https://placehold.co/60x60/c7d2fe/4338ca?text=RA" alt="Alumni photo" class="w-14 h-14 rounded-full mr-4 border-2 border-indigo-200">
                        <div>
                            <p class="font-bold text-gray-800">Rohan Awasthi</p>
                            <p class="text-sm text-gray-500">Fire Officer, Lucknow Division</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-quote-left testimonial-quote-icon"></i>
                    <div class="testimonial-stars mb-4">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 text-lg italic leading-relaxed mb-6">"The placement support is unmatched. The team at UPFSTC helped me secure a safety manager position at a top private company before I even graduated."</p>
                    <div class="flex items-center">
                        <img src="https://placehold.co/60x60/bbf7d0/15803d?text=PS" alt="Alumni photo" class="w-14 h-14 rounded-full mr-4 border-2 border-green-200">
                        <div>
                            <p class="font-bold text-gray-800">Priya Singh</p>
                            <p class="text-sm text-gray-500">Safety Manager, Tata Steel</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-quote-left testimonial-quote-icon"></i>
                    <div class="testimonial-stars mb-4">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 text-lg italic leading-relaxed mb-6">"I came here with no experience and left with a career. The discipline, knowledge, and camaraderie are things I will carry with me for life."</p>
                    <div class="flex items-center">
                        <img src="https://placehold.co/60x60/fecdd3/be123c?text=VK" alt="Alumni photo" class="w-14 h-14 rounded-full mr-4 border-2 border-rose-200">
                        <div>
                            <p class="font-bold text-gray-800">Vikram Kumar</p>
                            <p class="text-sm text-gray-500">Fireman, Kanpur Fire Station</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== SECTION 6: FINAL CALL TO ACTION (CTA) ===== -->
    <section class="bg-teal-pattern py-24">
        <div class="container mx-auto px-6 text-center" data-aos="zoom-in">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6">Ready to Start Your Career?</h2>
            <p class="text-xl text-gray-200 max-w-2xl mx-auto mb-10">
                Join the ranks of elite fire and safety professionals. Our next batch starts soon. Get in touch with our admissions team today.
            </p>
            <div>
                <a href="/contact" class="inline-flex items-center bg-white text-custom-teal font-bold text-lg px-10 py-4 rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-paper-plane mr-3"></i>
                    Apply Now
                </a>
                <a href="/courses" class="inline-flex items-center bg-transparent text-white font-semibold text-lg px-10 py-4 rounded-lg border-2 border-white ml-4 hover:bg-white hover:text-custom-teal transition-all duration-300">
                    <i class="fas fa-book-open mr-3"></i>
                    View Courses
                </a>
            </div>
        </div>
    </section>

 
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

