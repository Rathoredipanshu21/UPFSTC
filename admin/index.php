<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UP Fire Service Training Center- Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --lime-50: #f7fee7;
            --lime-100: #ecfccb;
            --lime-600: #65a30d;
            --lime-700: #3f6212;
            --lime-800: #3f6212;
            --lime-900: #3f6212;
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--lime-50);
            overflow: hidden; /* Prevent body scroll, let containers scroll */
        }

        /* --- Stylish Scrollable Sidebar --- */
        .sidebar {
            background-image: linear-gradient(180deg, var(--lime-800) 0%, var(--lime-900) 100%);
            transition: min-width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-nav {
            flex-grow: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.2); border-radius: 10px; }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1.25rem;
            color: var(--lime-100);
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            margin: 0.25rem 0;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: -100%;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.1);
            transition: left 0.3s ease;
            z-index: 1;
        }
        .sidebar-link:hover::before { left: 0; }
        .sidebar-link span, .sidebar-link i { position: relative; z-index: 2; }

        .sidebar-link.active {
            background: #fff;
            color: var(--lime-900);
            font-weight: 600;
            box-shadow: 0 4px 15px -3px rgba(63, 98, 18, 0.4);
        }
        
        .sidebar-link i {
            width: 2.5rem;
            text-align: center;
            font-size: 1.1rem;
            transition: transform 0.3s ease;
        }
        .sidebar-link:hover i { transform: scale(1.1) rotate(-5deg); }

        /* --- Collapsed Sidebar State --- */
        .sidebar.collapsed { min-width: 6rem; width: 6rem; }
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .link-text,
        .sidebar.collapsed .sidebar-footer p { display: none; }
        .sidebar.collapsed .sidebar-header { justify-content: center; }
        .sidebar.collapsed .sidebar-link { justify-content: center; }

        /* --- Main Content Area --- */
        #main-content-wrapper { height: 100vh; overflow-y: auto; }
        #content-frame { width: 100%; height: 100%; border: none; border-radius: 1.25rem; background-color: white; box-shadow: var(--shadow-lg); }
        
        /* --- Header Buttons --- */
        .header-btn {
            background-color: #fff;
            color: var(--lime-800);
            border-radius: 50%;
            width: 45px;
            height: 45px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .header-btn:hover {
            transform: translateY(-2px) scale(1.05);
            background-color: var(--lime-600);
            color: #fff;
            box-shadow: 0 7px 20px rgba(77, 124, 15, 0.3);
        }
    </style>
</head>
<body class="flex h-screen">

    <aside id="sidebar" class="sidebar w-72 min-w-[18rem] flex-shrink-0 p-4" data-aos="fade-right" data-aos-duration="800">
        <div class="sidebar-header flex items-center justify-start py-4 mb-6 flex-shrink-0" data-aos="fade-down" data-aos-delay="200">
            <a href="#" class="flex items-center text-2xl font-bold text-white">
                <i class="fas fa-house-user text-lime-300 mr-3 text-4xl"></i>
                <span class="logo-text">Vastu House</span>
            </a>
        </div>

        <nav class="sidebar-nav">
           <ul>
            <li data-aos="fade-right" data-aos-delay="300">
                <a href="hero_banner.php" class="sidebar-link active" target="content-frame">
                    <i class="fas fa-tachometer-alt"></i><span class="link-text">Dashboard</span>
                </a>
            </li>
            <li data-aos="fade-right" data-aos-delay="400">
                <a href="hero_banner.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-images"></i><span class="link-text">Hero Banners</span>
                </a>
            </li>
            <li data-aos="fade-right" data-aos-delay="500">
                <a href="manage_courses.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-concierge-bell"></i><span class="link-text">Manage Courses</span>
                </a>
            </li>
            <li data-aos="fade-right" data-aos-delay="600">
                <a href="admin_placement.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-photo-film"></i><span class="link-text">Manage Placement</span>
                </a>
            </li>
            <li data-aos="fade-right" data-aos-delay="700">
                <a href="view_enquiries.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-envelope-open-text"></i><span class="link-text">Enquiries</span>
                </a>
            </li>
            <li data-aos="fade-right" data-aos-delay="800">
                <a href="change_password.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-cogs"></i><span class="link-text">Change password </span>
                </a>
            </li>
            <li data-aos="fade-up" data-aos-delay="1000">
                <a href="logout.php" class="sidebar-link !bg-red-500 hover:!bg-red-600 !text-white font-bold mt-6">
                    <i class="fas fa-sign-out-alt"></i><span class="link-text">Log Out</span>
                </a>
            </li>
        </ul>
        </nav>

        <div class="sidebar-footer mt-auto text-center text-lime-300/50 text-xs flex-shrink-0 pt-4">
            <p>&copy; <?php echo date("Y"); ?> UP Fire Service Training Center</p>
        </div>
    </aside>

    <div id="main-content-wrapper" class="flex-1 flex flex-col">
        <header class="p-4 flex items-center justify-between space-x-3 bg-transparent sticky top-0 z-10" data-aos="fade-down" data-aos-duration="600" data-aos-delay="400">
            <div class="flex items-center space-x-4">
                <button id="menu-toggle" class="header-btn flex items-center justify-center">
                   <i class="fas fa-bars"></i>
               </button>
                <button id="fullscreen-toggle" class="header-btn flex items-center justify-center">
                   <i id="fullscreen-icon" class="fas fa-expand"></i>
               </button>
            </div>
             <div class="text-right">
                <h2 class="font-bold text-xl text-lime-900">Admin Panel</h2>
                <p class="text-sm text-gray-500">Welcome back, Admin!</p>
            </div>
        </header>

        <main class="flex-1 p-6 pt-2">
             <div class="h-full" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="800">
                <iframe id="content-frame" name="content-frame" src="hero_banner.php"></iframe>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({ once: true });

        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menu-toggle');
        const fullscreenToggle = document.getElementById('fullscreen-toggle');
        const fullscreenIcon = document.getElementById('fullscreen-icon');
        const links = document.querySelectorAll('.sidebar-link');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });

        links.forEach(link => {
            link.addEventListener('click', function() {
                if(this.href.includes('logout.php')) return;
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        function toggleFullScreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => console.error(err));
            } else {
                if (document.exitFullscreen) document.exitFullscreen();
            }
        }

        function updateFullscreenIcon() {
            fullscreenIcon.classList.toggle('fa-expand', !document.fullscreenElement);
            fullscreenIcon.classList.toggle('fa-compress', !!document.fullscreenElement);
        }

        fullscreenToggle.addEventListener('click', toggleFullScreen);
        document.addEventListener('fullscreenchange', updateFullscreenIcon);
    </script>
</body>
</html>
