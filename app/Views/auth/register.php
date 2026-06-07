        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center space-x-2 text-3xl font-bold text-indigo-400 mb-2">
                <i class="fa-solid fa-layer-group"></i>
                <span>Netfie Hub</span>
            </a>
            <h2 class="text-2xl font-bold text-white">Create your account</h2>
            <p class="text-gray-400 mt-1 text-sm">Join the earning network today</p>
        </div>

        <div id="alert-box" class="hidden mb-6 p-4 rounded-xl text-sm border"></div>

        <form id="register-form" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Full Name</label>
                <input type="text" name="name" placeholder="John Doe" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Mobile Phone</label>
                <input type="text" name="phone" placeholder="+1234567890" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Country</label>
                <input type="text" name="country" placeholder="United States" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Referral Code (Optional)</label>
                <input type="text" name="referral_code" value="<?= htmlspecialchars($_GET['ref'] ?? '') ?>" placeholder="Upline Code" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Confirm</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>
            </div>

            <button type="submit" id="submit-btn" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl shadow-lg transition-colors flex justify-center items-center mt-6">
                <span>Sign Up</span>
            </button>
        </form>

        <p class="text-center text-sm text-gray-400 mt-6">
            Already have an account? 
            <a href="/login" class="text-indigo-400 hover:underline">Sign in</a>
        </p>

        <div class="text-center mt-6 pt-4 border-t border-gray-800 text-xs text-gray-500">
            Developed by <a href="https://netfie.com" target="_blank" class="text-indigo-400 hover:underline">Netfie.com</a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#register-form').on('submit', function(e) {
                e.preventDefault();
                const btn = $('#submit-btn');
                const alertBox = $('#alert-box');

                btn.prop('disabled', true).addClass('opacity-50').text('Creating account...');
                alertBox.addClass('hidden').removeClass('bg-red-900/30 text-red-400 border-red-800 bg-green-900/30 text-green-400 border-green-800');

                $.ajax({
                    url: 'register',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (res.success) {
                            alertBox.removeClass('hidden')
                                .addClass('bg-green-900/30 text-green-400 border-green-800')
                                .html('<strong>Success!</strong> Account created successfully! Redirecting...');
                            setTimeout(function() {
                                window.location.href = '/dashboard';
                            }, 1000);
                        } else {
                            btn.prop('disabled', false).removeClass('opacity-50').text('Sign Up');
                            alertBox.removeClass('hidden')
                                .addClass('bg-red-900/30 text-red-400 border-red-800')
                                .html('<strong>Error!</strong> ' + res.message);
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).removeClass('opacity-50').text('Sign Up');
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
