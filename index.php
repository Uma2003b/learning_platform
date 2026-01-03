<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rural-IT-Hub Learning Platform</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Lucide Icons (Tech and Nature Icons) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Polyfills for older browsers including Edge Legacy -->
    <!-- Font Awesome for cart icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS (Tailwind-safe) -->
    <link rel="stylesheet" href="static/styles-safe.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

    <!-- HEADER SECTION (White/Light) -->
    <header class="sticky top-0 z-30 bg-white text-gray-900 shadow-xl border-b border-gray-200">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <!-- Logo/Branding -->
            <a href="../index.html" class="flex items-center space-x-2 text-2xl font-extrabold tracking-tight text-green-700 hover:text-green-500 transition duration-300">
                <img src="ruralitlogo.jpg" alt="Rural IT Hub Logo" class="w-12 h-8 rounded">
                <span>Rural <span class="font-bold text-amber-500">IT</span> Hub : Learn</span>
            </a>
            
            <!-- Desktop Navigation Links and Auth Status -->
            <nav class="flex space-x-7 text-lg font-medium items-center">
                <a href="../index.html" class="hover:text-green-500 transition duration-300 py-2">Rural-IT-Hub</a>
                
                <div class="relative group">
                    <a href="#" class="hover:text-green-500 transition duration-300 py-2 flex items-center">
                        Learnings <i data-lucide="chevron-down" class="w-4 h-4 ml-1"></i>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="#courses" class="block px-4 py-3 text-sm hover:bg-gray-50 hover:text-green-500 transition duration-300">Courses</a>
                        <a href="#bootcamps" class="block px-4 py-3 text-sm hover:bg-gray-50 hover:text-green-500 transition duration-300">Bootcamps</a>
                        <a href="#micro-learning" class="block px-4 py-3 text-sm hover:bg-gray-50 hover:text-green-500 transition duration-300">Micro-Learning</a>
                    </div>
                </div>

                <div class="relative group">
                    <a href="#soft-skills" class="hover:text-green-500 transition duration-300 py-2 flex items-center">
                        Life Skills <i data-lucide="chevron-down" class="w-4 h-4 ml-1"></i>
                    </a>
                </div>
                
                <!-- Auth Buttons -->
                <!-- DEBUG: Session check -->
                <?php 
                // Debug output
                echo "<!-- DEBUG: user_id = " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NOT SET') . " -->";
                ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> (<?= htmlspecialchars($_SESSION['user_role']) ?>)</span>
                        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition duration-300">Logout</a>
                    </div>
                <?php else: ?>
                    <div class="flex items-center space-x-3">
                        <a href="login.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-300 font-medium text-sm">Login</a>
                        <a href="register.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-300 font-medium text-sm">Register</a>
                    </div>
                <?php endif; ?>
            </nav>

            <!-- Mobile Menu Button (Hamburger) -->
            <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition duration-300 text-green-700">
                <i data-lucide="menu" class="icon-size w-6 h-6"></i>
            </button>
        </div>

        <!-- Mobile Dropdown Menu -->
        <nav id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
            <ul class="flex flex-col space-y-2 p-4 font-medium">
                <li><a href="../index.html" class="mobile-link block py-2 px-3 rounded-lg hover:bg-gray-100 text-gray-900">Rural-IT-Hub</a></li>
                <li>
                    <div class="py-2 px-3 text-gray-900 font-semibold">Learnings</div>
                    <ul class="ml-4 space-y-1">
                        <li><a href="#courses" class="mobile-link block py-2 px-3 rounded-lg hover:bg-gray-100 text-gray-900 text-sm">Courses</a></li>
                        <li><a href="#bootcamps" class="mobile-link block py-2 px-3 rounded-lg hover:bg-gray-100 text-gray-900 text-sm">Bootcamps</a></li>
                        <li><a href="#micro-learning" class="mobile-link block py-2 px-3 rounded-lg hover:bg-gray-100 text-gray-900 text-sm">Micro-Learning</a></li>
                    </ul>
                </li>
                <li><a href="#soft-skills" class="mobile-link block py-2 px-3 rounded-lg hover:bg-gray-100 text-gray-900">Life Skills</a>
                </li>
                
                <!-- Mobile Auth Buttons -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="border-t pt-2">
                        <div class="py-2 px-3 text-sm text-gray-600">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></div>
                        <div class="py-2 px-3 text-xs text-gray-500">Role: <?= htmlspecialchars($_SESSION['user_role']) ?></div>
                        <a href="logout.php" class="block py-2 px-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition duration-300 text-center">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="border-t pt-2 space-y-2">
                        <a href="login.php" class="block py-2 px-3 bg-green-700 text-white rounded-lg hover:bg-green-500 transition duration-300 text-center font-medium">Login</a>
                        <a href="register.php" class="block py-2 px-3 bg-amber-500 text-white rounded-lg hover:bg-green-500 transition duration-300 text-center font-medium">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section py-20 md:py-32 text-center rounded-b-lg mb-8">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-4 leading-tight text-green-100">Empowering Rural Communities with IT/AI Skills</h1>
            <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto text-green-50">Bridging the digital divide by providing accessible and high-quality IT/AI education to rural areas.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="#courses" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition duration-300">Explore Courses</a>
                <a href="#about" class="bg-amber-500 hover:bg-amber-600 text-white px-8 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition duration-300">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="py-16 bg-white rounded-lg shadow-md mx-4 md:mx-auto max-w-6xl mb-8">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12">Our Popular IT/AI Courses</h2>

            <!-- Category Filter Buttons -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <button class="category-btn btn-secondary px-6 py-2 rounded-full font-semibold active" data-category="all">All Courses</button>
                <button class="category-btn btn-secondary px-6 py-2 rounded-full font-semibold" data-category="data-science">Data Science/ML</button>
                <button class="category-btn btn-secondary px-6 py-2 rounded-full font-semibold" data-category="genai">GenAI</button>
            </div>

            <div id="course-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 place-items-center">
                <!-- Course Card 1 -->
                <div class="course-card bg-blue-50 p-6 rounded-xl shadow-lg card min-h-96" data-category="Machine learning">
                    <img src="https://placehold.co/400x250/93c5fd/ffffff?text=Machine+Learning" alt="Machine Learning" class="rounded-lg mb-4 w-full h-40 object-cover">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2"> Machine Learning</h3>
                    <p class="text-gray-700 mb-4">Unlock the power of AI! Learn how computers predict, recognize patterns, and make decisions. Build real ML projects using Python and step into the future of technology.</p>
                        <!-- Open internal registration form in sidebar -->
                        <button type="button" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition duration-300 font-medium course-enroll-btn" data-src="course_register.php?course=Machine%20Learning&category=Data%20Science%2FML">Show Interest</button>
                </div>

                <!-- Course Card 2 -->
                <div class="course-card bg-blue-50 p-6 rounded-xl shadow-lg card min-h-96" data-category="data-science">
                    <img src="https://placehold.co/400x250/fcd34d/ffffff?text=Python+Programming" alt="Python Programming" class="rounded-lg mb-4 w-full h-40 object-cover">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Python Programming</h3>
                    <p class="text-gray-700 mb-4">Start your coding journey with Python! Learn to build programs, solve real problems, and create fun projects with the world’s most beginner-friendly language.</p>
                        <button type="button" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition duration-300 font-medium course-enroll-btn" data-src="course_register.php?course=Python%20Programming&category=Programming">Show Interest</button>
                </div>

                <!-- Course Card 3 -->
                <div class="course-card bg-blue-50 p-6 rounded-xl shadow-lg card" data-category="genai">
                    <img src="https://placehold.co/400x250/93c5fd/ffffff?text=Generative+AI+Essentials" alt="Generative AI Essentials" class="rounded-lg mb-4 w-full h-40 object-cover">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Generative AI Essentials</h3>
                    <p class="text-gray-700 mb-4">Explore the principles behind large language models and generative systems. Develop practical skills in prompt engineering, automation, and AI-driven content creation.</p>
                        <button type="button" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition duration-300 font-medium course-enroll-btn" data-src="course_register.php?course=Generative%20AI%20Essentials&category=GenAI">Show Interest</button>
                </div>

                
            </div>
            <div class="text-center mt-12">
                <a href="#" class="btn-primary inline-block text-lg rounded-lg shadow-lg hover:shadow-xl">View All Courses</a>
            </div>
        </div>
    </section>

    <!-- Bootcamp Section -->
    <section id="bootcamps" class="py-16 bg-gradient-to-r from-green-50 to-blue-50 rounded-lg shadow-md mx-4 md:mx-auto max-w-6xl mb-8">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12">Intensive Bootcamps</h2>
            <p class="text-center text-gray-600 mb-12 max-w-3xl mx-auto">Accelerate your learning with our comprehensive bootcamp programs designed for rapid skill development</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Python Programming Bootcamp -->
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-python text-2xl text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Python Programming</h3>
                        <p class="text-gray-600 mb-4">Learn Python from basics to advanced concepts with hands-on projects and real-world applications</p>
                    </div>
                    <div class="space-y-2 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-green-500"></i>
                            <span>8 weeks intensive</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-code mr-2 text-green-500"></i>
                            <span>Hands-on projects</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-certificate mr-2 text-green-500"></i>
                            <span>Industry certification</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600 mb-4">Contact us</div>
                        <a href="enroll.php?bootcamp=Python%20Programming">
                            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-300 font-medium enroll-now-btn w-full">
                               Enroll Now
                            </button>
                        </a>
                    </div>
                </div>
                
                <!-- GenAI Bootcamp -->
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-brain text-2xl text-purple-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">GenAI</h3>
                        <p class="text-gray-600 mb-4">Explore generative AI, prompt engineering, and AI tool integration for modern workflows</p>
                    </div>
                    <div class="space-y-2 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-purple-500"></i>
                            <span>6 weeks intensive</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-robot mr-2 text-purple-500"></i>
                            <span>AI tools & platforms</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-certificate mr-2 text-purple-500"></i>
                            <span>AI specialist certificate</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600 mb-4">Contact us</div>
                        <a href="enroll.php?bootcamp=GenAI">
                            <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-300 font-medium enroll-now-btn w-full">
                               Enroll Now
                            </button>
                        </a>
                    </div>
                </div>
            

    <!-- machine Learning Bootcamp -->
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-2xl text-orange-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Machine Learning</h3>
                        <p class="text-gray-600 mb-4">Explore ML concepts, algorithms, and real projects to understand how AI works in everyday life.</p>
                    </div>
                    <div class="space-y-2 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-orange-500"></i>
                            <span>8 weeks intensive</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-code mr-2 text-orange-500"></i>
                            <span>Hands-on projects</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-certificate mr-2 text-orange-500"></i>
                            <span>Industry certification</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-600 mb-4">Contact us</div>
                        <a href="enroll.php?bootcamp=Machine Learning">
                            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-300 font-medium enroll-now-btn w-full">
                                Enroll Now
                           </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Micro-Learning Section -->
    <section id="micro-learning" class="py-16 bg-blue-100 rounded-lg shadow-md mx-4 md:mx-auto max-w-6xl mb-8">
        <iframe src="micro-learning/micro-learning.html" 
                    class="w-full h-screen border-0" 
                    title="Micro Learning Content">
        </iframe>        
    </section>

    <section id="soft-skills" class="py-16 bg-blue-100 rounded-lg shadow-md mx-4 md:mx-auto max-w-6xl mb-8">
        <iframe src="micro-learning/soft-skills.html" 
                    class="w-full h-screen border-0" 
                    title="Micro Learning Content">
        </iframe>        
    </section>

    <!-- FOOTER SECTION (Brighter Primary Dark) -->
    <footer class="bg-green-700 text-gray-200 mt-12">
        <div class="container mx-auto px-4 py-10">

            <!-- Copyright -->
            <div class="text-center text-sm text-gray-400">
                &copy; <span id="current-year-footer"></span> Rural-IT-Hub . All rights reserved. powered by technoble.solutions    
            </div>
        </div>
    </footer>

    <!-- Enrollment Form Sidebar -->
    <div id="enrollment-sidebar" class="cart-sidebar p-6 flex flex-col">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-400">
            <h3 class="text-2xl font-bold text-gray-800">Complete Your Enrollment</h3>
            <button id="close-enrollment-button" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div class="flex-grow overflow-y-auto">
            <iframe id="enrollment-iframe" src="about:blank" class="w-full h-full border border-gray-200 rounded-lg"></iframe>
        </div>
    </div>

    <!-- Overlay for sidebar -->
    <div id="overlay" class="overlay"></div>

    <!-- Floating success toast (hidden by default) -->
<div id="registration-toast" class="fixed right-4 top-4 z-50 hidden">
	<div class="bg-green-600 text-white px-4 py-2 rounded shadow" id="registration-toast-msg"></div>
</div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();

                const targetSelector = this.getAttribute('href');
                // ignore empty/placeholder anchors like "#" and ensure target exists
                if (targetSelector && targetSelector !== '#' ) {
                    const targetEl = document.querySelector(targetSelector);
                    if (targetEl) {
                        targetEl.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Close mobile menu when a link is clicked
        if (mobileMenu) {
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                });
            });
        }

        // Enrollment Form Logic
        const cartButton = document.getElementById('cart-button');
        const cartButtonMobile = document.getElementById('cart-button-mobile');
        const enrollmentSidebar = document.getElementById('enrollment-sidebar');
        const closeEnrollmentButton = document.getElementById('close-enrollment-button');
        const overlay = document.getElementById('overlay');

        // Function to open the enrollment sidebar
        function openEnrollment() {
            if (enrollmentSidebar) enrollmentSidebar.classList.add('open');
            if (overlay) overlay.classList.add('open');
        }

        // Function to close the enrollment sidebar
        function closeEnrollment() {
            if (enrollmentSidebar) enrollmentSidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('open');
        }

        // Add event listeners for opening and closing enrollment form (guard nulls)
        if (cartButton) cartButton.addEventListener('click', openEnrollment);
        if (cartButtonMobile) cartButtonMobile.addEventListener('click', openEnrollment);
        if (closeEnrollmentButton) closeEnrollmentButton.addEventListener('click', closeEnrollment);
        if (overlay) overlay.addEventListener('click', closeEnrollment);

        // Add event listeners to "Register" buttons
        document.querySelectorAll('.enroll-btn, .enroll-now-btn, .course-enroll-btn').forEach(button => {
			button.addEventListener('click', function(e) {
				e.preventDefault();
				const iframe = document.getElementById('enrollment-iframe');
				const src = button.dataset.src || (button.closest('a') && button.closest('a').href) || 'about:blank';
				if (iframe) iframe.src = src;
				openEnrollment();
			});
		});

        // show success toast (called from iframe)
        function showRegistrationSuccess(message) {
			const toast = document.getElementById('registration-toast');
			const msg = document.getElementById('registration-toast-msg');
			if (!toast || !msg) return;
			msg.textContent = message || 'Registration successful.';
			toast.classList.remove('hidden');
			// auto-hide after 4s
			setTimeout(() => {
				toast.classList.add('hidden');
			}, 4000);
		}
    </script>
</body>
</html>
