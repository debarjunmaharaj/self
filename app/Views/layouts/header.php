<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_name'] ?? 'Netfie Earning Hub') ?></title>
    <?php if (!empty($settings['favicon_url'])): ?>
        <link rel="icon" href="<?= $basePath . htmlspecialchars($settings['favicon_url']) ?>">
    <?php endif; ?>
    <!-- Tailwind CSS & Bootstrap 5 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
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
        .font-display { font-family: 'Playfair Display', serif; }
        .glassmorphism { background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(18px); }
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
<body class="bg-[#f6f7fa] text-[#07172f] min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 glassmorphism border-b border-slate-100 px-4 py-3">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="<?= $basePath ?>/" class="flex items-center gap-2 text-[17px] font-extrabold text-[#07172f]">
                <?php if (!empty($settings['logo_url'])): ?>
                    <img src="<?= $basePath . htmlspecialchars($settings['logo_url']) ?>" alt="<?= htmlspecialchars($settings['brand_name'] ?? $settings['site_name'] ?? 'Logo') ?>" class="h-8 w-auto max-w-[140px] object-contain">
                <?php else: ?>
                    <span><?= htmlspecialchars($settings['brand_name'] ?? 'Self Made Society') ?></span>
                <?php endif; ?>
            </a>
            
            <div class="hidden md:flex items-center space-x-7 text-[13px] font-semibold text-slate-700">
                <a href="<?= $basePath ?>/" class="hover:text-[#d9a617]">Home</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= $basePath ?>/dashboard" class="hover:text-[#d9a617]">Dashboard</a>
                    <a href="<?= $basePath ?>/kyc" class="hover:text-[#d9a617]">KYC</a>
                    <?php if (($settings['toggle_projects'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/projects" class="hover:text-[#d9a617]">Campaigns</a>
                    <?php endif; ?>
                    <a href="<?= $basePath ?>/offers" class="hover:text-[#d9a617]">Offers</a>
                    <?php if (($settings['toggle_jobs'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/jobs" class="hover:text-[#d9a617]">Jobs</a>
                    <?php endif; ?>
                    <?php if (($settings['toggle_courses'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/courses" class="hover:text-[#d9a617]">Courses</a>
                    <?php endif; ?>
                    <?php if (($settings['toggle_wallet'] ?? '1') == '1'): ?>
                        <a href="<?= $basePath ?>/wallet" class="hover:text-[#d9a617]">Wallet</a>
                    <?php endif; ?>
                    <?php if (($settings['toggle_affiliate'] ?? '1') == '1'): ?>
                        <div class="relative group">
                            <button class="hover:text-[#d9a617] flex items-center gap-1">
                                <span>Affiliate</span>
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </button>
                            <div class="absolute top-full left-0 mt-2 w-48 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 p-2">
                                <a href="<?= $basePath ?>/referrals" class="block px-4 py-2 text-sm hover:bg-slate-50 rounded-lg">My Referrals</a>
                                <a href="<?= $basePath ?>/leaderboard" class="block px-4 py-2 text-sm hover:bg-slate-50 rounded-lg">Leaderboard</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="<?= $basePath ?>/admin" class="text-red-600 hover:text-red-500">Admin</a>
                    <?php endif; ?>
                    <a href="<?= $basePath ?>/logout" class="bg-[#07172f] hover:bg-[#112845] text-white px-5 py-2 rounded-full text-xs transition-colors">Logout</a>
                <?php else: ?>
                    <a href="#projects" class="hover:text-[#d9a617]">Projects</a>
                    <a href="#courses" class="hover:text-[#d9a617]">Courses</a>
                    <a href="#affiliate" class="hover:text-[#d9a617]">Affiliate</a>
                    <a href="#contact" class="hover:text-[#d9a617]">Contact</a>
                    <a href="<?= $basePath ?>/login" class="bg-[#07172f] hover:bg-[#112845] text-white px-5 py-2 rounded-full text-xs transition-colors">Join Now</a>
                <?php endif; ?>
            </div>
            
            <!-- Mobile Menu Btn -->
            <div class="flex items-center space-x-4 md:hidden">
                <button onclick="toggleMobileMenu()" class="text-[#07172f] focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden mt-3 space-y-2 pb-3 border-t border-slate-100 pt-3 text-sm font-semibold">
            <a href="<?= $basePath ?>/" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $basePath ?>/dashboard" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Dashboard</a>
                <a href="<?= $basePath ?>/kyc" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">KYC</a>
                <?php if (($settings['toggle_projects'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/projects" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Campaigns</a>
                <?php endif; ?>
                <?php if (($settings['toggle_jobs'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/jobs" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Jobs</a>
                <?php endif; ?>
                <?php if (($settings['toggle_courses'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/courses" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Courses</a>
                <?php endif; ?>
                <?php if (($settings['toggle_wallet'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/wallet" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Wallet</a>
                <?php endif; ?>
                <?php if (($settings['toggle_affiliate'] ?? '1') == '1'): ?>
                    <a href="<?= $basePath ?>/referrals" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Affiliate</a>
                <?php endif; ?>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="<?= $basePath ?>/admin" class="block text-red-600 hover:bg-slate-100 px-3 py-2 rounded-lg">Admin Panel</a>
                <?php endif; ?>
                <a href="<?= $basePath ?>/logout" class="block text-red-600 hover:bg-slate-100 px-3 py-2 rounded-lg">Logout</a>
            <?php else: ?>
                <a href="#projects" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Projects</a>
                <a href="#courses" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Courses</a>
                <a href="#affiliate" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Affiliate</a>
                <a href="#contact" class="block hover:bg-slate-100 px-3 py-2 rounded-lg">Contact</a>
                <a href="<?= $basePath ?>/login" class="block bg-[#07172f] text-center text-white py-2 rounded-full mt-2">Join Now</a>
            <?php endif; ?>
        </div>
    </nav>
    <main class="flex-grow">
