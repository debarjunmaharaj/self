<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_name'] ?? 'Netfie Earning Hub') ?></title>
    <!-- Tailwind CSS & Bootstrap 5 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkBg: '#0b0f19',
                        darkCard: '#111827',
                        accentBlue: '#3b82f6',
                        glassBg: 'rgba(17, 24, 39, 0.7)'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; transition: background-color 0.3s, color 0.3s; }
        .glassmorphism {
            background: rgba(17, 24, 39, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .progress-ring__circle {
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>
    <script>
        // Check for saved theme preference
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleDarkMode() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-darkBg dark:text-gray-100 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 glassmorphism border-b border-gray-200 dark:border-gray-800 px-4 py-3">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="<?= $basePath ?>/" class="flex items-center space-x-2 text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                <i class="fa-solid fa-layer-group"></i>
                <span>Netfie Hub</span>
            </a>
            
            <div class="hidden md:flex items-center space-x-6">
                <a href="<?= $basePath ?>/" class="hover:text-indigo-500 font-medium">Home</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= $basePath ?>/dashboard" class="hover:text-indigo-500 font-medium">Dashboard</a>
                    <a href="<?= $basePath ?>/kyc" class="hover:text-indigo-500 font-medium">KYC</a>
                    <?php if (($settings['toggle_projects'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/projects" class="hover:text-indigo-500 font-medium">Campaigns</a>
                    <?php endif; ?>
                    <a href="<?= $basePath ?>/offers" class="hover:text-indigo-500 font-medium">Offers</a>
                    <?php if (($settings['toggle_jobs'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/jobs" class="hover:text-indigo-500 font-medium">Jobs</a>
                    <?php endif; ?>
                    <?php if (($settings['toggle_courses'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/courses" class="hover:text-indigo-500 font-medium">Courses</a>
                    <?php endif; ?>
                    <?php if (($settings['toggle_wallet'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/wallet" class="hover:text-indigo-500 font-medium">Wallet</a>
                    <?php endif; ?>
                    <?php if (($settings['toggle_affiliate'] ?? '1') == '1'): ?>
                        <div class="relative group">
                            <button class="hover:text-indigo-500 font-medium flex items-center gap-1">
                                <span>Affiliate</span>
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </button>
                            <div class="absolute top-full left-0 mt-2 w-48 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 p-2">
                                <a href="<?= $basePath ?>/referrals" class="block px-4 py-2 text-sm hover:bg-gray-50 dark:hover:bg-gray-800 rounded-xl">My Referrals</a>
                                <a href="<?= $basePath ?>/leaderboard" class="block px-4 py-2 text-sm hover:bg-gray-50 dark:hover:bg-gray-800 rounded-xl">Leaderboard</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="<?= $basePath ?>/admin" class="bg-red-600/20 text-red-400 border border-red-500/30 px-3 py-1 rounded-lg text-sm hover:bg-red-600/30">Admin Panel</a>
                    <?php endif; ?>
                    <a href="<?= $basePath ?>/logout" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm transition-colors">Logout</a>
                <?php else: ?>
                    <a href="<?= $basePath ?>/login" class="hover:text-indigo-500 font-medium">Sign In</a>
                    <a href="<?= $basePath ?>/register" class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2.5 rounded-xl font-medium shadow-lg transition-all">Sign Up</a>
                <?php endif; ?>
                
                <button onclick="toggleDarkMode()" class="text-gray-400 hover:text-white transition-colors">
                    <i id="theme-icon" class="fa-solid fa-moon text-lg"></i>
                </button>
            </div>
            
            <!-- Mobile Menu Btn -->
            <div class="flex items-center space-x-4 md:hidden">
                <button onclick="toggleDarkMode()" class="text-gray-400 hover:text-white transition-colors">
                    <i id="theme-icon-mobile" class="fa-solid fa-moon text-lg"></i>
                </button>
                <button onclick="toggleMobileMenu()" class="text-gray-400 focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden mt-3 space-y-2 pb-3 border-t border-gray-800 pt-3">
            <a href="<?= $basePath ?>/" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $basePath ?>/dashboard" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Dashboard</a>
                <a href="<?= $basePath ?>/kyc" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">KYC</a>
                <?php if (($settings['toggle_projects'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/projects" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Campaigns</a>
                <?php endif; ?>
                <?php if (($settings['toggle_jobs'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/jobs" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Jobs</a>
                <?php endif; ?>
                <?php if (($settings['toggle_courses'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/courses" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Courses</a>
                <?php endif; ?>
                <?php if (($settings['toggle_wallet'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/wallet" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Wallet</a>
                <?php endif; ?>
                <?php if (($settings['toggle_affiliate'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/referrals" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Affiliate</a>
                <?php endif; ?>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="<?= $basePath ?>/admin" class="block text-red-400 hover:bg-gray-800/40 px-3 py-2 rounded-lg">Admin Panel</a>
                <?php endif; ?>
                <a href="<?= $basePath ?>/logout" class="block text-red-500 hover:bg-gray-800/40 px-3 py-2 rounded-lg">Logout</a>
            <?php else: ?>
                <a href="<?= $basePath ?>/login" class="block hover:bg-gray-800/40 px-3 py-2 rounded-lg">Sign In</a>
                <a href="<?= $basePath ?>/register" class="block bg-indigo-600 text-center text-white py-2 rounded-lg mt-2">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>
    <main class="flex-grow">
