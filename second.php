
<style>
    /*
      Scoped styles for the second.php component.
      FONT: This section now uses the 'Inter' font.
    */
    .second-section-container {
        font-family: 'Inter', 'Poppins', sans-serif;
        overflow-x: hidden; /* Prevents horizontal scroll from AOS animations */
    }

    .second-section-container .bg-custom-teal { background-color: #115E59; }
    .second-section-container .text-custom-teal { color: #115E59; }
    .second-section-container .border-custom-teal { border-color: #115E59; }
    .second-section-container .hover\:bg-custom-teal-dark:hover { background-color: #0d4a46; }
    .second-section-container .hover\:shadow-teal:hover {
        box-shadow: 0 10px 25px -5px rgba(17, 94, 89, 0.2), 0 8px 10px -6px rgba(17, 94, 89, 0.2);
    }
    
    /* Subtle dot pattern for the teal background */
    .second-section-container .bg-teal-pattern {
        background-color: #115E59;
        background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.1) 1px, transparent 0);
        background-size: 20px 20px;
    }

    /* New, more stylish icon wrapper for service cards */
    .second-section-container .service-icon-wrapper {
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
    .second-section-container .service-card:hover .service-icon-wrapper {
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 15px 25px rgba(17, 94, 89, 0.3);
    }

    /* Styling for the "Read More" button on cards */
    .second-section-container .card-read-more {
        display: inline-flex;
        align-items: center;
        font-weight: 600;
        color: #115E59;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 4px 0;
    }
    .second-section-container .card-read-more .arrow-icon {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .second-section-container .card-read-more:hover {
        color: #0d4a46; /* Darker teal on hover */
    }
    .second-section-container .card-read-more:hover .arrow-icon {
        transform: translateX(5px);
    }

    /* Style for the new "Feature Card" in the 'Why Choose Us' section */
    .second-section-container .feature-card {
        background-color: #fff;
        padding: 2rem;
        border-radius: 1.25rem; /* rounded-2xl */
        border: 1px solid #e5e7eb; /* border-gray-200 */
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transition: all 0.3s ease-in-out;
    }
    .second-section-container .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);
    }
    .second-section-container .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem; /* rounded-xl */
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.875rem; /* text-3xl */
        margin-bottom: 1rem;
    }
</style>

<!--
  This is your main content section.
  Wrapped in 'second-section-container' to scope the styles.
  Removed all top/bottom padding as requested.
-->
<div class="second-section-container relative bg-white">
    
    <!-- SECTION 1: SERVICES -->
    <!-- Background section with new dot pattern. -->
    <div class="bg-teal-pattern pt-20 pb-64 md:pb-72 lg:pb-80">
        <div class="container mx-auto px-6 text-center">
            <!-- This space is intentionally left blank for the card overlap -->
        </div>
    </div>

    <!-- Service Cards Section. -->
    <section class="container mx-auto px-6 -mt-48 md:-mt-56 lg:-mt-64 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Service Card 1: Health & Safety Courses (Redesigned) -->
            <div class="service-card bg-white p-8 pt-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 relative flex flex-col items-center text-center"
                 data-aos="fade-up" data-aos-delay="100">
                <div class="service-icon-wrapper">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">
                    Health & Safety Courses
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed flex-grow">
                    Health and safety management jobs are highly paid ones and there is always a good demand for the right candidates.
                </p>
                <a href="#" class="card-read-more justify-center mt-4">
                    <span>Read More</span> <i class="fas fa-arrow-right ml-2 text-sm arrow-icon"></i>
                </a>
            </div>

            <!-- Service Card 2: Corporate Training (Redesigned) -->
            <div class="service-card bg-white p-8 pt-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 relative flex flex-col items-center text-center"
                 data-aos="fade-up" data-aos-delay="200">
                <div class="service-icon-wrapper">
                    <i class="fas fa-building"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">
                    Corporate Training
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed flex-grow">
                    Good health and safety management is vital in achieving continual business progress.
                </p>
                <a href="#" class="card-read-more justify-center mt-4">
                    <span>Read More</span> <i class="fas fa-arrow-right ml-2 text-sm arrow-icon"></i>
                </a>
            </div>

            <!-- Service Card 3: Management Consultancy (Redesigned) -->
            <div class="service-card bg-white p-8 pt-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 relative flex flex-col items-center text-center"
                 data-aos="fade-up" data-aos-delay="300">
                <div class="service-icon-wrapper">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">
                    Management Consultancy
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed flex-grow">
                    Organisations are increasingly attaching more importance to occupational health and safety management these days.
                </p>
                <a href="#" class="card-read-more justify-center mt-4">
                    <span>Read More</span> <i class="fas fa-arrow-right ml-2 text-sm arrow-icon"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION 2: ABOUT US & LOGOS (Redesigned) -->
    <section class="bg-white py-24 lg:py-32">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-16 lg:gap-24">
                
                <!-- Left Column: Descriptive Text -->
                <div class="text-center lg:text-left" data-aos="fade-right" data-aos-delay="200">
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-custom-teal mb-6">
                        Uttar Pradesh Fire Service Training Center
                    </h2>
                    <p class="text-lg md:text-xl text-gray-700 leading-relaxed mb-6">
                        Is now at Mavelikara. Brainingsafe Training and Consulting Private Limited shall be providing courses in Kerala, health and safety management training programmes and consultancy services of international quality to our clients.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed mb-10">
                        Our team of professional trainers and consultants are experts in the field of health and safety management.
                    </p>
                    <a href="/about-us" class="inline-flex items-center bg-custom-teal text-white font-semibold text-lg px-8 py-4 rounded-lg shadow-lg hover:bg-custom-teal-dark hover:shadow-teal transition-all duration-300 transform hover:-translate-y-1">
                        ABOUT US <i class="fas fa-chevron-right ml-3 text-sm"></i>
                    </a>
                </div>

                <!-- Right Column: Logos (Stylishly redesigned) -->
                <div class="w-full" data-aos="fade-left" data-aos-delay="400">
                    <div class="space-y-8">
                        <!-- Logo 1 -->
                        <div class="w-full bg-white p-6 rounded-2xl border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center space-x-6">
                            <!-- Replace with your actual logo image -->
                            <img src="Assets/logo.png" alt="UPFS Training Logo" class="h-20 w-auto flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold text-gray-700">Uttar Pradesh Fire Service</p>
                                <p class="text-md text-gray-500">Learning Partner</p>
                                <div class="mt-2">
                                    <span class="inline-block bg-amber-500 text-white text-xs px-3 py-1 rounded-full font-bold">GOLD</span>
                                    <span class="inline-block bg-gray-400 text-white text-xs px-3 py-1 rounded-full font-bold ml-1">1502</span>
                                </div>
                            </div>
                        </div>

                        <!-- Logo 2 -->
                        <div class="w-full bg-white p-6 rounded-2xl border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center space-x-6">
                            <!-- Replace with your actual logo image -->
                            <img src="Assets/logo.png" alt="Accredited Provider Logo" class="h-20 w-auto flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold text-gray-700">Approved Training Provider</p>
                                <p class="text-md text-gray-500">Certified & Trusted</p>
                                <div class="mt-2">
                                    <span class="inline-block bg-indigo-600 text-white text-xs px-3 py-1 rounded-full font-bold">4191</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 3: "WHY CHOOSE US" (New Stylish Section) -->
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
                
                <!-- Feature 1: Gold Partner -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon bg-amber-100 text-amber-600 mx-auto">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Gold Partner</h3>
                    <p class="text-gray-600">Recognized for our high-quality training and support.</p>
                </div>
                
                <!-- Feature 2: Expert Trainers -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon bg-indigo-100 text-indigo-600 mx-auto">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Expert Trainers</h3>
                    <p class="text-gray-600">Learn from certified professionals with real-world experience.</p>
                </div>

                <!-- Feature 3: Practical Training -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon bg-red-100 text-red-600 mx-auto">
                        <i class="fas fa-fire-extinguisher"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Practical Training</h3>
                    <p class="text-gray-600">Hands-on modules that simulate real-life fire & safety scenarios.</p>
                </div>

                <!-- Feature 4: Accredited Provider -->
                <div class="feature-card text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon bg-green-100 text-green-600 mx-auto">
                        <i class="fas fa-stamp"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Accredited Provider</h3>
                    <p class="text-gray-600">Fully certified and approved to deliver world-class courses.</p>
                </div>

            </div>
        </div>
    </section>

</div>

