<section class="min-h-screen grid lg:grid-cols-[.95fr_1.05fr]">
    <div class="hidden bg-[#07172f] p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <a href="<?= $basePath ?>/" class="inline-flex items-center gap-1 text-lg font-extrabold">
            <?php if (!empty($settings['logo_url'])): ?>
                <img src="<?= $basePath . htmlspecialchars($settings['logo_url']) ?>" alt="<?= htmlspecialchars($settings['brand_name'] ?? 'Logo') ?>" class="h-8 w-auto max-w-[160px] object-contain">
            <?php else: ?>
                <span><?= htmlspecialchars($settings['brand_name'] ?? 'Self Made Society') ?></span>
            <?php endif; ?>
        </a>
        <div>
            <p class="text-xs font-extrabold uppercase tracking-wide text-[#d9a617]">Start earning today</p>
            <h1 class="font-display mt-5 text-6xl font-extrabold leading-[.95]">Create your self-made account.</h1>
            <p class="mt-6 max-w-md text-sm leading-7 text-slate-300">Join projects, courses, referrals, and wallet tools from one member dashboard.</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 p-5 text-sm text-slate-300">
            <i class="fa-solid fa-shield-halved mr-2 text-[#d9a617]"></i>
            Secure registration with referral tracking.
        </div>
    </div>

    <div class="flex min-h-screen items-center justify-center px-5 py-10">
        <div class="w-full max-w-[560px]">
            <div class="mb-7 flex items-center justify-between">
                <a href="<?= $basePath ?>/" class="inline-flex items-center gap-1 text-lg font-extrabold">
                    <?php if (!empty($settings['logo_url'])): ?>
                        <img src="<?= $basePath . htmlspecialchars($settings['logo_url']) ?>" alt="<?= htmlspecialchars($settings['brand_name'] ?? 'Logo') ?>" class="h-8 w-auto max-w-[160px] object-contain">
                    <?php else: ?>
                        <span><?= htmlspecialchars($settings['brand_name'] ?? 'Self Made Society') ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= $basePath ?>/login" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-extrabold text-[#07172f] shadow-sm hover:border-[#d9a617]">Sign In</a>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-7 shadow-[0_24px_70px_rgba(7,23,47,.10)] sm:p-9">
                <div class="mb-7">
                    <p class="text-xs font-extrabold uppercase tracking-wide text-[#d9a617]">New member</p>
                    <h2 class="font-display mt-3 text-4xl font-extrabold leading-tight">Create your account</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Set up your profile and start building your earning path.</p>
                </div>

                <div id="alert-box" class="hidden mb-6 rounded-lg border p-4 text-sm"></div>

                <form id="register-form" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Full Name</label>
                            <input type="text" name="name" placeholder="John Doe" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10" required>
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Email</label>
                            <input type="email" name="email" placeholder="john@example.com" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10" required>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Mobile Phone</label>
                            <input type="text" name="phone" placeholder="+1234567890" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Country</label>
                            <input type="text" name="country" placeholder="Bangladesh" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10">
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Referral Code</label>
                        <input type="text" name="referral_code" value="<?= htmlspecialchars($_GET['ref'] ?? '') ?>" placeholder="Optional upline code" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Password</label>
                            <input type="password" name="password" placeholder="Create password" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10" required>
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Confirm</label>
                            <input type="password" name="confirm_password" placeholder="Confirm password" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-4 py-3 text-sm outline-none focus:border-[#d9a617] focus:ring-4 focus:ring-[#d9a617]/10" required>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-[#07172f] px-5 py-3.5 text-sm font-extrabold text-white shadow-[0_14px_30px_rgba(7,23,47,.22)] hover:bg-[#112845]">
                        <span>Sign Up</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Already have an account?
                    <a href="<?= $basePath ?>/login" class="font-extrabold text-[#d9a617] hover:underline">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#register-form').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#submit-btn');
            const alertBox = $('#alert-box');

            btn.prop('disabled', true).addClass('opacity-60').html('<span>Creating account...</span>');
            alertBox.addClass('hidden').removeClass('bg-red-50 text-red-700 border-red-200 bg-emerald-50 text-emerald-700 border-emerald-200');

            $.ajax({
                url: '<?= $basePath ?>/register',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        alertBox.removeClass('hidden').addClass('bg-emerald-50 text-emerald-700 border-emerald-200').html('<strong>Success!</strong> Account created successfully! Redirecting...');
                        setTimeout(function() { window.location.href = '<?= $basePath ?>/dashboard'; }, 1000);
                    } else {
                        btn.prop('disabled', false).removeClass('opacity-60').html('<span>Sign Up</span><i class="fa-solid fa-arrow-right text-xs"></i>');
                        alertBox.removeClass('hidden').addClass('bg-red-50 text-red-700 border-red-200').html('<strong>Error!</strong> ' + res.message);
                    }
                },
                error: function() {
                    btn.prop('disabled', false).removeClass('opacity-60').html('<span>Sign Up</span><i class="fa-solid fa-arrow-right text-xs"></i>');
                    alertBox.removeClass('hidden').addClass('bg-red-50 text-red-700 border-red-200').html('<strong>Error!</strong> A network error occurred.');
                }
            });
        });
    });
</script>
