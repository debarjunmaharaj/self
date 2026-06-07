<section class="min-h-screen grid lg:grid-cols-[1.02fr_.98fr]">
    <div class="relative hidden overflow-hidden bg-[#07172f] text-white lg:block">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute left-16 top-16 h-48 w-48 rounded-full border border-white"></div>
            <div class="absolute bottom-20 right-12 h-72 w-72 rounded-full border border-white"></div>
        </div>
        <div class="relative z-10 flex min-h-screen flex-col justify-between p-12">
            <a href="<?= $basePath ?>/" class="inline-flex items-center gap-1 text-lg font-extrabold">
                <?php if (!empty($settings['logo_url'])): ?>
                    <img src="<?= $basePath . htmlspecialchars($settings['logo_url']) ?>" alt="<?= htmlspecialchars($settings['brand_name'] ?? 'Logo') ?>" class="h-8 w-auto max-w-[160px] object-contain">
                <?php else: ?>
                    <span><?= htmlspecialchars($settings['brand_name'] ?? 'Self Made Society') ?></span>
                <?php endif; ?>
            </a>

            <div class="max-w-xl">
                <p class="text-xs font-extrabold uppercase tracking-wide text-[#d9a617]">Member dashboard access</p>
                <h1 class="font-display mt-5 text-6xl font-extrabold leading-[.95]">Continue your earning journey.</h1>
                <p class="mt-6 max-w-md text-sm leading-7 text-slate-300">Sign in to manage campaigns, track wallet activity, follow course progress, and grow your affiliate network.</p>

                <div class="mt-10 grid max-w-md grid-cols-3 gap-4">
                    <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <div class="text-2xl font-extrabold text-[#d9a617]">1k</div>
                        <p class="mt-1 text-xs text-slate-300">Active users</p>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <div class="text-2xl font-extrabold text-[#d9a617]">30+</div>
                        <p class="mt-1 text-xs text-slate-300">Projects</p>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <div class="text-2xl font-extrabold text-[#d9a617]">11k</div>
                        <p class="mt-1 text-xs text-slate-300">Paid tasks</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-white/10 bg-white/5 p-5">
                <div class="flex items-center gap-4">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#d9a617] text-[#07172f]">
                        <i class="fa-solid fa-wallet"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold">Secure wallet, referrals, and rewards</p>
                        <p class="mt-1 text-xs text-slate-300">Everything stays organized inside your member dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex min-h-screen items-center justify-center px-5 py-10">
        <div class="w-full max-w-[470px]">
            <div class="mb-8 flex items-center justify-between">
                <a href="<?= $basePath ?>/" class="inline-flex items-center gap-1 text-lg font-extrabold">
                    <?php if (!empty($settings['logo_url'])): ?>
                        <img src="<?= $basePath . htmlspecialchars($settings['logo_url']) ?>" alt="<?= htmlspecialchars($settings['brand_name'] ?? 'Logo') ?>" class="h-8 w-auto max-w-[160px] object-contain">
                    <?php else: ?>
                        <span><?= htmlspecialchars($settings['brand_name'] ?? 'Self Made Society') ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= $basePath ?>/register" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-extrabold text-[#07172f] shadow-sm hover:border-[#d9a617]">Create Account</a>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-7 shadow-[0_24px_70px_rgba(7,23,47,.10)] sm:p-9">
                <div class="mb-8">
                    <p class="text-xs font-extrabold uppercase tracking-wide text-[#d9a617]">Welcome back</p>
                    <h2 class="font-display mt-3 text-4xl font-extrabold leading-tight text-[#07172f]">Sign in to your account</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Access your earning dashboard and continue where you left off.</p>
                </div>

                <div id="alert-box" class="hidden mb-6 rounded-lg border p-4 text-sm"></div>

                <?php if (($settings['toggle_google_login'] ?? '0') === '1' && !empty($settings['google_client_id']) && !empty($settings['google_client_secret'])): ?>
                    <a href="<?= $basePath ?>/auth/google" class="mb-6 flex w-full items-center justify-center gap-3 rounded-full border border-slate-200 bg-white px-5 py-3.5 text-sm font-extrabold text-[#07172f] shadow-sm transition hover:border-[#d9a617] hover:bg-[#fffaf0]">
                        <i class="fa-brands fa-google text-[#d9a617]"></i>
                        <span>Continue with Google</span>
                    </a>
                    <div class="mb-6 flex items-center gap-3">
                        <div class="h-px flex-1 bg-slate-200"></div>
                        <span class="text-xs font-bold uppercase text-slate-400">or use email</span>
                        <div class="h-px flex-1 bg-slate-200"></div>
                    </div>
                <?php endif; ?>

                <form id="login-form" class="space-y-5">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div>
                        <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide text-slate-500">Email Address</label>
                        <div class="relative">
                            <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="email" name="email" placeholder="name@domain.com" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-11 py-3 text-sm text-[#07172f] outline-none transition focus:border-[#d9a617] focus:bg-white focus:ring-4 focus:ring-[#d9a617]/10" required>
                        </div>
                    </div>
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label class="block text-xs font-extrabold uppercase tracking-wide text-slate-500">Password</label>
                            <span class="text-xs font-bold text-slate-400">Keep it private</span>
                        </div>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="password" name="password" placeholder="Enter your password" class="w-full rounded-lg border border-slate-200 bg-[#f8fafc] px-11 py-3 text-sm text-[#07172f] outline-none transition focus:border-[#d9a617] focus:bg-white focus:ring-4 focus:ring-[#d9a617]/10" required>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" class="flex w-full items-center justify-center gap-2 rounded-full bg-[#07172f] px-5 py-3.5 text-sm font-extrabold text-white shadow-[0_14px_30px_rgba(7,23,47,.22)] transition hover:bg-[#112845]">
                        <span>Sign In</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-500">
                    Don't have an account?
                    <a href="<?= $basePath ?>/register" class="font-extrabold text-[#d9a617] hover:underline">Sign up for free</a>
                </p>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                Protected access for Self Made Society members.
            </p>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#login-form').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#submit-btn');
            const alertBox = $('#alert-box');

            btn.prop('disabled', true).addClass('opacity-60').html('<span>Signing in...</span>');
            alertBox.addClass('hidden').removeClass('bg-red-50 text-red-700 border-red-200 bg-emerald-50 text-emerald-700 border-emerald-200');

            $.ajax({
                url: '<?= $basePath ?>/login',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        alertBox.removeClass('hidden')
                            .addClass('bg-emerald-50 text-emerald-700 border-emerald-200')
                            .html('<strong>Success!</strong> Redirecting to dashboard...');
                        setTimeout(function() {
                            window.location.href = '<?= $basePath ?>/dashboard';
                        }, 1000);
                    } else {
                        btn.prop('disabled', false).removeClass('opacity-60').html('<span>Sign In</span><i class="fa-solid fa-arrow-right text-xs"></i>');
                        alertBox.removeClass('hidden')
                            .addClass('bg-red-50 text-red-700 border-red-200')
                            .html('<strong>Error!</strong> ' + res.message);
                    }
                },
                error: function() {
                    btn.prop('disabled', false).removeClass('opacity-60').html('<span>Sign In</span><i class="fa-solid fa-arrow-right text-xs"></i>');
                    alertBox.removeClass('hidden')
                        .addClass('bg-red-50 text-red-700 border-red-200')
                        .html('<strong>Error!</strong> A network error occurred.');
                }
            });
        });
    });
</script>
