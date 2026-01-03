<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_role = $_SESSION['user_role'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Create user array for compatibility with existing code
$user = [
    'id' => $_SESSION['user_id'],
    'name' => $user_name,
    'email' => $user_email,
    'role' => $user_role
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rural-IT-Hub Learning Platform</title>
    <!-- Load Tailwind CSS -->

    <!-- Load Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Load Custom CSS -->
    <link rel="stylesheet" href="static/platform.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#4f46e5',
                        'secondary': '#10b981',
                        'accent': '#f97316',
                    },
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    
    <!-- Main Application Container -->
    <div id="mainAppContainer" class="min-h-screen flex flex-col lg:flex-row w-full">
        
        <!-- Navigation (Sidebar on Desktop, Top Bar on Mobile) -->
        <nav id="sidebar" class="bg-primary text-white p-4 lg:w-64 flex-shrink-0 z-20">
            <div class="flex justify-between items-center lg:block">
                <div class="flex items-center space-x-2 mb-6">
                    <img src="ruralitlogo.jpg" alt="Rural IT Hub Logo" class="w-8 h-8 rounded">
                    <h1 class="text-2xl font-bold text-indigo-200">Rural-IT-Hub </h1>
                </div>
                <button id="menuToggle" class="lg:hidden p-2 rounded-lg hover:bg-indigo-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>

            <ul id="menuList" class="space-y-2 hidden lg:block transition-all duration-300">
                <!-- Navigation Items - Mapped to view IDs -->
                <li class="nav-item" id="homePageNav"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="home" class="w-5 h-5 mr-3"></i>Home Page</a></li>
                <li class="nav-item" data-view="dashboardView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>Dashboard</a></li>
                <li class="nav-item" data-view="sessionsView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="calendar-check" class="w-5 h-5 mr-3"></i>Session Details</a></li>
                <li class="nav-item" data-view="materialView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="book-open-text" class="w-5 h-5 mr-3"></i>Study Material</a></li>
                <li class="nav-item" data-view="recordingsView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="monitor-play" class="w-5 h-5 mr-3"></i>Session Recordings</a></li>
                <li class="nav-item" data-view="attendanceView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3"></i>Attendance</a></li>
                <li class="nav-item" data-view="assessmentsView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="graduation-cap" class="w-5 h-5 mr-3"></i>Assessments</a></li>
                <li class="nav-item" data-view="certificationView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150"><i data-lucide="award" class="w-5 h-5 mr-3"></i>Certifications</a></li>
                <li class="nav-item" data-view="codeRunnerView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150 bg-indigo-700 font-semibold mt-4"><i data-lucide="terminal" class="w-5 h-5 mr-3"></i>Run My Code</a></li>
                <li class="nav-item" data-view="microlearningView"><a href="#" class="flex items-center p-3 rounded-xl hover:bg-indigo-600 transition duration-150 bg-indigo-700 font-semibold mt-4"><i data-lucide="terminal" class="w-5 h-5 mr-3"></i>Micro Learning</a></li>
                
                <!-- Admin Panel - Only show for admin users -->
                <?php if ($user_role === 'admin'): ?>
                <li class="nav-item" data-view="adminView" id="adminNav"><a href="#" class="flex items-center p-3 rounded-xl bg-red-600 hover:bg-red-700 transition duration-150 font-semibold mt-4"><i data-lucide="shield" class="w-5 h-5 mr-3"></i>Admin Panel</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- Main Content Area -->
        <main id="content" class="flex-grow p-4 md:p-8 overflow-y-auto scrollable-content">

            <!-- Header -->
            <header class="flex justify-between items-center mb-8">
                <div class="flex flex-col">
                    <span class="text-lg font-semibold text-gray-800">Rural-IT-Hub Learning Platform</span>
                    <span class="text-sm text-gray-500">Welcome <?= htmlspecialchars($user_name) ?> (<?= htmlspecialchars($user_role) ?>)</span>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if ($user_role === 'admin'): ?>
                        <a href="admin.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">User Management</a>
                    <?php endif; ?>
                    <a href="logout.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">Logout</a>
                </div>
            </header>

            <!-- Dynamic Content Views -->

            <!-- 1. Dashboard View (Kept simple, uses static/mock stats for now) -->
            <section id="dashboardView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Overview</h2>
                <p class="text-lg text-gray-600 mb-8">Welcome back! Here's a summary of your progress.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100"><div class="flex items-center space-x-4"><i data-lucide="clock" class="w-8 h-8 text-primary"></i><div><p class="text-sm text-gray-500">Total Hours</p><p class="text-2xl font-semibold text-gray-800">45<span class="text-base font-normal"> hrs</span></p></div></div></div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100"><div class="flex items-center space-x-4"><i data-lucide="check-circle" class="w-8 h-8 text-secondary"></i><div><p class="text-sm text-gray-500">Completion Rate</p><p class="text-2xl font-semibold text-gray-800">85<span class="text-base font-normal">%</span></p></div></div></div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100"><div class="flex items-center space-x-4"><i data-lucide="trending-up" class="w-8 h-8 text-accent"></i><div><p class="text-sm text-gray-500">Average Score</p><p class="text-2xl font-semibold text-gray-800">92<span class="text-base font-normal">/100</span></p></div></div></div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100"><div class="flex items-center space-x-4"><i data-lucide="award" class="w-8 h-8 text-indigo-400"></i><div><p class="text-sm text-gray-500">Certifications</p><p class="text-2xl font-semibold text-gray-800">1 / 3</p></div></div></div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center"><i data-lucide="zap" class="w-5 h-5 text-primary mr-2"></i>Next Session</h3>
                    <div id="nextSessionDisplay">Loading next session...</div>
                </div>
            </section>

            <!-- 2. Session Details View (Dynamic) -->
            <section id="sessionsView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Upcoming Session Details</h2>
                <div id="session-list" class="space-y-4">
                    <!-- Session data will be dynamically rendered here -->
                    <p class="text-gray-500">Loading sessions...</p>
                </div>
            </section>

            <!-- 3. Study Material View (Dynamic + AI) -->
            <section id="materialView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Study Material Library</h2>
                <div id="material-list" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                     <!-- Material data will be dynamically rendered here -->
                     <p class="text-gray-500 col-span-full">Loading materials...</p>
                </div>
                
                <!-- AI Study Tools Section -->
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 mt-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center"><i data-lucide="sparkles" class="w-5 h-5 text-accent mr-2"></i>AI Study Assistant</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="studyInput" class="block text-sm font-medium text-gray-700 mb-2">Enter text to summarize or ask questions:</label>
                            <textarea id="studyInput" rows="4" class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Paste your study material here or ask a question..."></textarea>
                        </div>
                        <div class="flex space-x-3">
                            <button id="summarizeBtn" class="bg-primary text-white px-6 py-2 rounded-xl hover:bg-indigo-600 transition duration-150 flex items-center"><i data-lucide="brain" class="w-4 h-4 mr-2"></i>Summarize</button>
                            <button id="ttsBtn" class="bg-secondary text-white px-6 py-2 rounded-xl hover:bg-emerald-600 transition duration-150 flex items-center"><i data-lucide="volume-2" class="w-4 h-4 mr-2"></i>Read Aloud</button>
                        </div>
                        <div id="summaryOutput" class="bg-gray-50 p-4 rounded-xl border border-gray-200 hidden">
                            <h4 class="font-semibold text-gray-800 mb-2">AI Summary:</h4>
                            <div class="text-gray-700"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. Session Recordings View (Dynamic) -->
            <section id="recordingsView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Session Recordings</h2>
                <div id="recording-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Recording data will be dynamically rendered here -->
                    <p class="text-gray-500 col-span-full">Loading recordings...</p>
                </div>
            </section>

            <!-- 5. Attendance View (Dynamic) -->
            <section id="attendanceView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Attendance Record</h2>
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="pb-3 text-sm font-semibold text-gray-600">Date</th>
                                    <th class="pb-3 text-sm font-semibold text-gray-600">Session</th>
                                    <th class="pb-3 text-sm font-semibold text-gray-600">Status</th>
                                    <th class="pb-3 text-sm font-semibold text-gray-600">Duration</th>
                                </tr>
                            </thead>
                            <tbody id="attendance-table-body">
                                <!-- Attendance data will be dynamically rendered here -->
                                <tr><td colspan="4" class="py-4 text-gray-500">Loading attendance data...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- 6. Assessments View (Dynamic) -->
            <section id="assessmentsView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Assessments & Quizzes</h2>
                <div id="assessment-list" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Assessment data will be dynamically rendered here -->
                    <p class="text-gray-500 col-span-full">Loading assessments...</p>
                </div>
            </section>

            <!-- 7. Certifications View (Dynamic) -->
            <section id="certificationView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Certifications</h2>
                <div id="certification-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Certification data will be dynamically rendered here -->
                    <p class="text-gray-500 col-span-full">Loading certifications...</p>
                </div>
            </section>

            <!-- 8. Code Runner View -->
            <section id="codeRunnerView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Code Runner</h2>
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="codeInput" class="block text-sm font-medium text-gray-700 mb-2">Write your code:</label>
                            <textarea id="codeInput" rows="15" class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent font-mono text-sm" placeholder="# Write your Python code here..."></textarea>
                            <button id="runCodeBtn" class="mt-3 bg-primary text-white px-6 py-2 rounded-xl hover:bg-indigo-600 transition duration-150 flex items-center"><i data-lucide="play" class="w-4 h-4 mr-2"></i>Run Code</button>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Output:</label>
                            <div id="codeOutput" class="w-full h-64 p-3 bg-gray-900 text-green-400 rounded-xl font-mono text-sm overflow-y-auto">Ready to run your code...</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 9. Micro Learning View -->
            <section id="microlearningView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Micro Learning</h2>
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <iframe src="micro-learning/micro-learning.html" class="w-full h-screen border-0" title="Micro Learning Content"></iframe>
                </div>
            </section>

            <!-- 10. Admin Panel View - Only visible to admin users -->
            <?php if ($user_role === 'admin'): ?>
            <section id="adminView" class="view hidden">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Admin Panel</h2>
                
                <!-- Admin Navigation Tabs -->
                <div class="border-b border-gray-200 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-primary border-primary" data-target="adminUsers">User Management</button>
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-primary hover:border-primary" data-target="adminSessions">Sessions</button>
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-primary hover:border-primary" data-target="adminMaterials">Materials</button>
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-primary hover:border-primary" data-target="adminRecordings">Recordings</button>
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-primary hover:border-primary" data-target="adminAssessments">Assessments</button>
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-primary hover:border-primary" data-target="adminCertifications">Certifications</button>
                        <button class="admin-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-primary hover:border-primary" data-target="adminAttendance">Attendance</button>
                    </nav>
                </div>

                <!-- Admin Content Sections -->
                <div id="adminContent">
                    <!-- User Management Tab -->
                    <div id="adminUsers" class="admin-tab-content">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">User Management</h3>
                            <p class="text-gray-600 mb-4">Manage user registrations and approvals.</p>
                            <a href="admin.php" class="bg-red-500 text-white px-6 py-2 rounded-xl hover:bg-red-600 transition duration-150">Go to User Management</a>
                        </div>
                    </div>

                    <!-- Sessions Management Tab -->
                    <div id="adminSessions" class="admin-tab-content hidden">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Session Management</h3>
                            <div id="adminSessionList">
                                <!-- Admin session management will be rendered here -->
                                <p class="text-gray-500">Loading sessions...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Materials Management Tab -->
                    <div id="adminMaterials" class="admin-tab-content hidden">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Material Management</h3>
                            <div id="adminMaterialList">
                                <!-- Admin material management will be rendered here -->
                                <p class="text-gray-500">Loading materials...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recordings Management Tab -->
                    <div id="adminRecordings" class="admin-tab-content hidden">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Recording Management</h3>
                            <div id="adminRecordingList">
                                <!-- Admin recording management will be rendered here -->
                                <p class="text-gray-500">Loading recordings...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Assessments Management Tab -->
                    <div id="adminAssessments" class="admin-tab-content hidden">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Assessment Management</h3>
                            <div id="adminAssessmentList">
                                <!-- Admin assessment management will be rendered here -->
                                <p class="text-gray-500">Loading assessments...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Certifications Management Tab -->
                    <div id="adminCertifications" class="admin-tab-content hidden">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Certification Management</h3>
                            <div id="adminCertificationList">
                                <!-- Admin certification management will be rendered here -->
                                <p class="text-gray-500">Loading certifications...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Management Tab -->
                    <div id="adminAttendance" class="admin-tab-content hidden">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Attendance Management</h3>
                            <div id="adminAttendanceList">
                                <!-- Admin attendance management will be rendered here -->
                                <p class="text-gray-500">Loading attendance data...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php endif; ?>

        </main>
    </div>

    <!-- Message Box (Toast Notifications) -->
    <div id="messageBox" class="fixed bottom-4 right-4 z-50 transition-all duration-300 transform translate-x-full bg-primary text-white p-4 rounded-lg shadow-xl flex items-center space-x-3">
        <i data-lucide="info" class="w-6 h-6"></i>
        <span id="messageText">Message</span>
    </div>

    <!-- JavaScript -->
    <script>
        // Pass PHP variables to JavaScript
        const userRole = '<?= $user_role ?>';
        const userName = '<?= htmlspecialchars($user_name) ?>';
        
        // Initialize Lucide icons
        lucide.createIcons();

        // Get DOM elements
        const views = document.querySelectorAll('.view');
        const navItems = document.querySelectorAll('.nav-item[data-view]');
        const menuToggle = document.getElementById('menuToggle');
        const menuList = document.getElementById('menuList');
        const messageBox = document.getElementById('messageBox');
        const messageText = document.getElementById('messageText');

        // Admin UI Elements
        const adminNav = document.getElementById('adminNav');
        const adminTabs = document.querySelectorAll('.admin-tab');
        const adminContent = document.getElementById('adminContent');

        // Show message function
        function showMessage(message, type = 'info') {
            let bgColor = 'bg-primary';
            let icon = 'info';
            switch (type) {
                case 'error': bgColor = 'bg-red-600'; icon = 'alert-triangle'; break;
                case 'success': bgColor = 'bg-secondary'; icon = 'check-circle'; break;
                case 'info': default: bgColor = 'bg-primary'; icon = 'info'; break;
            }
            const currentIcon = messageBox.querySelector('i[data-lucide]');
            if (currentIcon) {
                currentIcon.outerHTML = `<i data-lucide="${icon}" class="w-6 h-6"></i>`;
                lucide.createIcons();
            }
            messageBox.className = `fixed bottom-4 right-4 z-50 transition-all duration-300 transform ${bgColor} text-white p-4 rounded-lg shadow-xl flex items-center space-x-3`;
            messageText.textContent = message;
            messageBox.classList.remove('translate-x-full');
            setTimeout(() => {
                messageBox.classList.add('translate-x-full');
            }, 4000);
        }

        // Switch view function
        function switchView(viewId) {
            views.forEach(view => view.classList.add('hidden'));
            const targetView = document.getElementById(viewId);
            if (targetView) targetView.classList.remove('hidden');

            navItems.forEach(item => {
                item.querySelector('a').classList.remove('bg-indigo-700', 'font-semibold', 'bg-red-700');
                if (item.getAttribute('data-view') === viewId) {
                    const link = item.querySelector('a');
                    link.classList.add('font-semibold');
                    if (viewId === 'adminView') {
                        link.classList.add('bg-red-700');
                    } else {
                        link.classList.add('bg-indigo-700');
                    }
                }
            });

            if (window.innerWidth < 1024) menuList.classList.add('hidden');
        }

        // Admin tab handling
        if (adminTabs.length > 0) {
            adminTabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    adminTabs.forEach(btn => {
                        btn.classList.remove('text-primary', 'border-primary');
                        btn.classList.add('text-gray-500', 'border-transparent', 'hover:text-primary', 'hover:border-primary');
                    });

                    e.target.classList.add('text-primary', 'border-primary');
                    e.target.classList.remove('text-gray-500', 'border-transparent', 'hover:text-primary', 'hover:border-primary');

                    document.querySelectorAll('.admin-tab-content').forEach(content => {
                        content.classList.add('hidden');
                    });

                    const targetId = e.target.getAttribute('data-target');
                    document.getElementById(targetId).classList.remove('hidden');
                });
            });
        }

        // Navigation event listeners
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const viewId = item.getAttribute('data-view');
                if (viewId) {
                    switchView(viewId);
                }
            });
        });

        // Home page navigation
        const homePageNav = document.getElementById('homePageNav');
        if (homePageNav) {
            homePageNav.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = 'index.php';
            });
        }

        // Mobile menu toggle
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                menuList.classList.toggle('hidden');
            });
        }

        // Initialize app
        function initializeApp() {
            // Show admin panel only for admin users
            if (userRole === 'admin' && adminNav) {
                adminNav.classList.remove('hidden');
            } else if (adminNav) {
                adminNav.classList.add('hidden');
            }
            
            switchView('dashboardView');
            showMessage(`Welcome to the Learning Platform, ${userName}! (Role: ${userRole})`, 'success');
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', initializeApp);
    </script>
</body>
</html>