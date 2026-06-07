        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center space-x-2 text-3xl font-bold text-indigo-400 mb-2">
                <i class="fa-solid fa-layer-group"></i>
                <span>Netfie Hub</span>
            </a>
            <h2 class="text-2xl font-bold text-white">Sign in to your account</h2>
            <p class="text-gray-400 mt-2 text-sm">Access your earning dashboard</p>
        </div>

        <div id="alert-box" class="hidden mb-6 p-4 rounded-xl text-sm border"></div>

        <form id="login-form" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Email Address</label>
                <input type="email" name="email" placeholder="name@domain.com" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>

            <button type="submit" id="submit-btn" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl shadow-lg transition-colors flex justify-center items-center">
                <span>Sign In</span>
            </button>
        </form>

        <p class="text-center text-sm text-gray-400 mt-6">
            Don't have an account? 
            <a href="/register" class="text-indigo-400 hover:underline">Sign up for free</a>
        </p>

        <div class="text-center mt-6 pt-4 border-t border-gray-800 text-xs text-gray-500">
            Developed by <a href="https://netfie.com" target="_blank" class="text-indigo-400 hover:underline">Netfie.com</a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#login-form').on('submit', function(e) {
                e.preventDefault();
                const btn = $('#submit-btn');
                const alertBox = $('#alert-box');

                btn.prop('disabled', true).addClass('opacity-50').text('Signing in...');
                alertBox.addClass('hidden').removeClass('bg-red-900/30 text-red-400 border-red-800 bg-green-900/30 text-green-400 border-green-800');

                $.ajax({
                    url: 'login',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (res.success) {
                            alertBox.removeClass('hidden')
                                .addClass('bg-green-900/30 text-green-400 border-green-800')
                                .html('<strong>Success!</strong> Redirecting to dashboard...');
                            setTimeout(function() {
                                window.location.href = '/dashboard';
                            }, 1000);
                        } else {
                            btn.prop('disabled', false).removeClass('opacity-50').text('Sign In');
                            alertBox.removeClass('hidden')
                                .addClass('bg-red-900/30 text-red-400 border-red-800')
                                .html('<strong>Error!</strong> ' + res.message);
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).removeClass('opacity-50').text('Sign In');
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
