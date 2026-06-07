<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecosystem Installer | Netfie</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] text-gray-200 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full bg-[#111827] border border-gray-800 rounded-2xl shadow-2xl overflow-hidden p-6 md:p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">Platform Installer</h1>
            <p class="text-gray-400 mt-2 text-sm">Deploy your mobile-first earning ecosystem in seconds</p>
        </div>

        <div id="alert-box" class="hidden mb-6 p-4 rounded-xl text-sm border"></div>

        <form id="install-form" class="space-y-6">
            <div class="border-b border-gray-800 pb-4 mb-4">
                <h3 class="text-indigo-400 font-semibold text-base mb-4">Database Credentials</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Database Host</label>
                        <input type="text" name="db_host" value="localhost" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Database Name</label>
                        <input type="text" name="db_name" value="earning_hub" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Database User</label>
                        <input type="text" name="db_user" value="root" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Database Password</label>
                        <input type="password" name="db_pass" placeholder="Leave empty if none" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-indigo-400 font-semibold text-base mb-4">Create Admin Account</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Admin Full Name</label>
                        <input type="text" name="admin_name" value="Administrator" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Admin Email Address</label>
                        <input type="email" name="admin_email" value="admin@netfie.com" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Admin Password</label>
                        <input type="password" name="admin_pass" value="Admin@123" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                </div>
            </div>

            <button type="submit" id="submit-btn" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl shadow-lg transition-colors flex justify-center items-center">
                <span>Start Platform Installation</span>
            </button>
        </form>

        <div class="text-center mt-6 pt-4 border-t border-gray-800 text-xs text-gray-500">
            Developed by <a href="https://netfie.com" target="_blank" class="text-indigo-400 hover:underline">Netfie.com</a>
        </div>
    </div>

    <!-- jQuery for installation handling -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#install-form').on('submit', function(e) {
                e.preventDefault();
                const btn = $('#submit-btn');
                const alertBox = $('#alert-box');

                btn.prop('disabled', true).addClass('opacity-50').text('Installing database, please wait...');
                alertBox.addClass('hidden').removeClass('bg-red-900/30 text-red-400 border-red-800 bg-green-900/30 text-green-400 border-green-800');

                $.ajax({
                    url: 'install',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (res.success) {
                            alertBox.removeClass('hidden')
                                .addClass('bg-green-900/30 text-green-400 border-green-800')
                                .html('<strong>Success!</strong> ' + res.message + ' Redirecting in 3 seconds...');
                            setTimeout(function() {
                                window.location.href = '/login';
                            }, 3000);
                        } else {
                            btn.prop('disabled', false).removeClass('opacity-50').text('Start Platform Installation');
                            alertBox.removeClass('hidden')
                                .addClass('bg-red-900/30 text-red-400 border-red-800')
                                .html('<strong>Error!</strong> ' + res.message);
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).removeClass('opacity-50').text('Start Platform Installation');
                        alertBox.removeClass('hidden')
                                .addClass('bg-red-900/30 text-red-400 border-red-800')
                                .html('<strong>Error!</strong> A network error occurred.');
                    }
                });
            });
        });
    </script>
</body>
</html>
