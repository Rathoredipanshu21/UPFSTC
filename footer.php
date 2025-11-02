<!--
  This is footer.php (Your Component File) - STYLISTICALLY UPGRADED

  **IMPORTANT USAGE INSTRUCTIONS:**
  1. 'include' this file at the bottom of your main PHP page (like index.php).
  2. Your "main" page's <head> MUST load:
     - Tailwind CSS
     - Font Awesome
     - The "Inter" Google Font
-->

<style>
    /*
      Scoped styles for the footer.php component.
      FONT: This section uses the 'Inter' font (should be loaded on your main page).
    */
    .upfs-footer-component {
        font-family: 'Inter', sans-serif;
        /* Using a professional dark charcoal background */
        background-color: #1f2937; /* gray-800 */
        position: relative;
        overflow: hidden;
        color: #d1d5db; /* gray-300 */
    }
    .upfs-footer-container {
        position: relative;
        z-index: 2;
    }
    /* Heading border now uses your site's teal color */
    .upfs-footer-heading {
        border-bottom: 2px solid #115E59; /* custom-teal */
        padding-bottom: 0.5rem;
        display: inline-block;
        color: #ffffff; /* White heading */
        text-shadow: 0 0 10px rgba(17, 94, 89, 0.5);
    }
    /* Links hover to your site's teal color */
    .upfs-quick-link-item a:hover {
        color: #115E59 !important; /* custom-teal */
    }
    .upfs-quick-link-item a:hover i {
        transform: translateX(5px);
        color: #115E59; /* custom-teal */
    }
    .upfs-social-icon {
        border: 2px solid #6b7280; /* gray-500 */
        color: #d1d5db; /* gray-300 */
        transition: all 0.3s ease;
    }
    /* Social icons hover to your site's teal color */
    .upfs-social-icon:hover {
        background-color: #115E59; /* custom-teal */
        color: #FFFFFF; /* white */
        border-color: #115E59; /* custom-teal */
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 0 15px rgba(17, 94, 89, 0.5);
    }
    /* Contact icons use your site's teal color */
    .upfs-contact-icon {
        color: #115E59; /* custom-teal */
    }
</style>

<footer class="upfs-footer-component pt-20 pb-8">
    <div class="upfs-footer-container container mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- Column 1: About -->
            <div class="mb-6 lg:mb-0">
                <h3 class="text-2xl font-bold mb-6 upfs-footer-heading">UP Fire Service</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">
                    The state's leading institute for fire, safety, and disaster management training, dedicated to building the next generation of heroes.
                </p>
                <div class="flex space-x-3">
                    <a href="#" class="upfs-social-icon h-10 w-10 rounded-full flex items-center justify-center"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="upfs-social-icon h-10 w-10 rounded-full flex items-center justify-center"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="upfs-social-icon h-10 w-10 rounded-full flex items-center justify-center"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="upfs-social-icon h-10 w-10 rounded-full flex items-center justify-center"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Column 2: Explore -->
            <div class="mb-6 lg:mb-0">
                <h3 class="text-xl font-semibold mb-6 upfs-footer-heading">Explore</h3>
                <ul class="space-y-3 text-gray-400">
                    <li class="upfs-quick-link-item"><a href="/" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Home</a></li>
                    <li class="upfs-quick-link-item"><a href="/about" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>About Us</a></li>
                    <li class="upfs-quick-link-item"><a href="/courses" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Courses</a></li>
                    <li class="upfs-quick-link-item"><a href="/gallery" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Gallery</a></li>
                    <li class="upfs-quick-link-item"><a href="/contact" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Contact Us</a></li>
                </ul>
            </div>

            <!-- Column 3: Popular Courses (Replaced Newsletter) -->
            <div class="mb-6 lg:mb-0">
                <h3 class="text-xl font-semibold mb-6 upfs-footer-heading">Popular Courses</h3>
                <ul class="space-y-3 text-gray-400">
                    <li class="upfs-quick-link-item"><a href="#" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Basic Firefighter Course</a></li>
                    <li class="upfs-quick-link-item"><a href="#" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Sub-Officer Course</a></li>
                    <li class="upfs-quick-link-item"><a href="#" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Industrial Safety Diploma</a></li>
                    <li class="upfs-quick-link-item"><a href="#" class="hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-3 text-xs transition-transform duration-300"></i>Disaster Management</a></li>
                </ul>
            </div>

            <!-- Column 4: Get in Touch -->
            <div class="mb-6 lg:mb-0">
                <h3 class="text-xl font-semibold mb-6 upfs-footer-heading">Get in Touch</h3>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1 mr-4 upfs-contact-icon"></i>
                        <span>123 Fire Academy Rd, Lucknow, Uttar Pradesh, 226001</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone-alt mr-4 upfs-contact-icon"></i>
                        <a href="tel:+915221234567" class="hover:text-white transition-colors">+91 522 123 4567</a>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-4 upfs-contact-icon"></i>
                        <a href="mailto:admissions@upfire.gov.in" class="hover:text-white transition-colors">admissions@upfire.gov.in</a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="mt-16 pt-6 border-t border-gray-700 text-center text-sm text-gray-500">
            <p>&copy; <?php echo date("Y"); ?> Uttar Pradesh Fire Service Training Center. All Rights Reserved.</p>
        </div>
    </div>
</footer>
