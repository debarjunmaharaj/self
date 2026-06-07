<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Earning Ecosystem</title>
    <!-- Tailwind CSS & Bootstrap 5 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkBg: '#090d16',
                        darkCard: '#111827',
                        accentBlue: '#3b82f6'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] text-gray-200 min-h-screen flex flex-col">
    <!-- Admin Topbar -->
    <header class="bg-[#111827] border-b border-gray-800 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <span class="text-indigo-400 text-2xl font-bold"><i class="fa-solid fa-screwdriver-wrench"></i> Netfie Admin</span>
        </div>
        <div class="flex items-center space-x-4">
            <a href="<?= $basePath ?>/" class="text-sm text-gray-400 hover:text-white">View Site</a>
            <a href="<?= $basePath ?>/logout" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs">Logout</a>
        </div>
    </header>

    <div class="flex flex-1 flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-[#111827] border-r border-gray-800 p-4 space-y-2">
            <a href="<?= $basePath ?>/admin" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-chart-pie w-5 text-indigo-400"></i>
                <span>Metrics Dashboard</span>
            </a>
            <a href="<?= $basePath ?>/admin/settings" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-sliders w-5 text-indigo-400"></i>
                <span>Feature Toggles & Settings</span>
            </a>
            <a href="<?= $basePath ?>/admin/users" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-users w-5 text-indigo-400"></i>
                <span>User Management</span>
            </a>
            <a href="<?= $basePath ?>/admin/projects" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-tasks w-5 text-indigo-400"></i>
                <span>Campaign Creator</span>
            </a>
            <a href="<?= $basePath ?>/admin/submissions" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-check-double w-5 text-indigo-400"></i>
                <span>Verify Task Proofs</span>
            </a>
            <a href="<?= $basePath ?>/admin/offers" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-piggy-bank w-5 text-indigo-400"></i>
                <span>Financial Offers</span>
            </a>
            <a href="<?= $basePath ?>/admin/offer-applications" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-indigo-400"></i>
                <span>Offer Applications</span>
            </a>
            <a href="<?= $basePath ?>/admin/jobs" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-briefcase w-5 text-indigo-400"></i>
                <span>Job Openings</span>
            </a>
            <a href="<?= $basePath ?>/admin/courses" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-graduation-cap w-5 text-indigo-400"></i>
                <span>LMS Course Builder</span>
            </a>
            <a href="<?= $basePath ?>/admin/withdrawals" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-wallet w-5 text-indigo-400"></i>
                <span>Withdrawal Requests</span>
            </a>
            <a href="<?= $basePath ?>/admin/pages" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl hover:bg-gray-800/60 text-sm font-medium transition-colors">
                <i class="fa-solid fa-file-pen w-5 text-indigo-400"></i>
                <span>CMS Content Builder</span>
            </a>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 md:p-8">
