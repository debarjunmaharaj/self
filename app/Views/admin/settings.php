<?php
$homeDefaults = [
    'hero_title' => 'Build Your Self-Made Success Story',
    'hero_desc' => 'Join premium campaigns, complete simple tasks, refer your network and generate multiple streams of automated income.',
    'hero_cta_text' => 'Join Campaign Now',
    'about_title' => 'Who We Are & What We Do',
    'about_desc' => 'We are the leading gig-economy gateway connecting brands with thousands of remote task contributors globally.',
    'about_mission' => 'Empower anyone, anywhere to earn their financial freedom.',
    'about_vision' => 'Create the absolute best social referral and learning ecosystem.',
];
$home = $home ?? $homeDefaults;
$fieldClass = 'w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors';
$labelClass = 'text-xs font-bold text-gray-500 uppercase tracking-widest';
?>

<div class="space-y-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight">Global Setup</h1>
            <p class="text-gray-400 mt-1">Branding, homepage content, payments, API credentials, and platform modules.</p>
        </div>
        <button form="settingsForm" type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all">
            Save All Setup
        </button>
    </div>

    <form id="settingsForm" action="<?= $basePath ?>/admin/settings" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-palette text-indigo-500"></i>
                <span>Brand & Global Identity</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Site Name</label>
                    <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Public Brand Name</label>
                    <input type="text" name="brand_name" value="<?= htmlspecialchars($settings['brand_name'] ?? 'Self Made Society') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2 md:col-span-2">
                    <label class="<?= $labelClass ?>">Logo URL</label>
                    <input type="text" name="logo_url" value="<?= htmlspecialchars($settings['logo_url'] ?? '') ?>" placeholder="/public/uploads/settings/logo.png" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Upload Logo</label>
                    <input type="file" name="logo_file" accept=".png,.jpg,.jpeg,.webp,.gif,.svg" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Upload Favicon</label>
                    <input type="file" name="favicon_file" accept=".ico,.png,.jpg,.jpeg,.webp,.svg" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Currency Code</label>
                    <input type="text" name="currency" value="<?= htmlspecialchars($settings['currency'] ?? 'USD') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Support Email</label>
                    <input type="email" name="support_email" value="<?= htmlspecialchars($settings['support_email'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Points Rate</label>
                    <input type="text" name="points_rate" value="<?= htmlspecialchars($settings['points_rate'] ?? '0.01') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Min. Withdrawal</label>
                    <input type="text" name="min_withdrawal" value="<?= htmlspecialchars($settings['min_withdrawal'] ?? '5.00') ?>" class="<?= $fieldClass ?>">
                </div>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-house-chimney text-indigo-500"></i>
                <span>Homepage Content</span>
            </h3>
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Hero Title</label>
                    <input type="text" name="home[hero_title]" value="<?= htmlspecialchars($home['hero_title'] ?? $homeDefaults['hero_title']) ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Hero Description</label>
                    <textarea name="home[hero_desc]" rows="3" class="<?= $fieldClass ?>"><?= htmlspecialchars($home['hero_desc'] ?? $homeDefaults['hero_desc']) ?></textarea>
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Hero Button Text</label>
                    <input type="text" name="home[hero_cta_text]" value="<?= htmlspecialchars($home['hero_cta_text'] ?? $homeDefaults['hero_cta_text']) ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="<?= $labelClass ?>">About Title</label>
                        <input type="text" name="home[about_title]" value="<?= htmlspecialchars($home['about_title'] ?? $homeDefaults['about_title']) ?>" class="<?= $fieldClass ?>">
                    </div>
                    <div class="space-y-2">
                        <label class="<?= $labelClass ?>">About Mission</label>
                        <input type="text" name="home[about_mission]" value="<?= htmlspecialchars($home['about_mission'] ?? $homeDefaults['about_mission']) ?>" class="<?= $fieldClass ?>">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">About Description</label>
                    <textarea name="home[about_desc]" rows="3" class="<?= $fieldClass ?>"><?= htmlspecialchars($home['about_desc'] ?? $homeDefaults['about_desc']) ?></textarea>
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">About Vision</label>
                    <textarea name="home[about_vision]" rows="2" class="<?= $fieldClass ?>"><?= htmlspecialchars($home['about_vision'] ?? $homeDefaults['about_vision']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-sitemap text-indigo-500"></i>
                <span>Multi-Level Commission (%)</span>
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <?php
                $commissions = [
                    'commission_direct' => 'Direct',
                    'commission_level_2' => 'Level 2',
                    'commission_level_3' => 'Level 3',
                    'commission_level_4' => 'Level 4',
                    'commission_level_5' => 'Level 5',
                ];
                foreach ($commissions as $key => $label): ?>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest"><?= $label ?></label>
                        <input type="text" name="<?= $key ?>" value="<?= htmlspecialchars($settings[$key] ?? '0.00') ?>" class="<?= $fieldClass ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-brands fa-google text-indigo-500"></i>
                <span>Google Sign-In API</span>
            </h3>
            <div class="grid grid-cols-1 gap-4">
                <div class="rounded-xl bg-[#1f2937]/40 border border-gray-800 p-4 text-sm text-gray-300">
                    Callback URL: <span class="text-indigo-300"><?= htmlspecialchars($basePath) ?>/auth/google/callback</span>
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Google Client ID</label>
                    <input type="text" name="google_client_id" value="<?= htmlspecialchars($settings['google_client_id'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">Google Client Secret</label>
                    <input type="password" name="google_client_secret" value="<?= htmlspecialchars($settings['google_client_secret'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6 lg:col-span-2">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-toggle-on text-indigo-500"></i>
                <span>Feature & Module Controls</span>
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-6">
                <?php
                $toggles = [
                    'toggle_projects' => 'Campaigns',
                    'toggle_jobs' => 'Job Board',
                    'toggle_courses' => 'LMS Academy',
                    'toggle_affiliate' => 'Affiliate',
                    'toggle_wallet' => 'Wallet',
                    'toggle_withdrawals' => 'Withdrawals',
                    'toggle_google_login' => 'Google Login',
                    'toggle_paypal' => 'PayPal',
                    'toggle_stripe' => 'Stripe',
                    'toggle_upi' => 'UPI',
                    'toggle_otp' => 'OTP Verify',
                    'toggle_certificates' => 'Certificates',
                    'toggle_quiz' => 'LMS Quiz',
                    'toggle_notification_email' => 'Email Alerts',
                    'toggle_notification_sms' => 'SMS Alerts',
                    'toggle_notification_whatsapp' => 'WhatsApp',
                ];
                foreach ($toggles as $key => $label): ?>
                    <div class="flex flex-col items-center space-y-3 p-4 bg-[#1f2937]/30 border border-gray-800 rounded-2xl">
                        <span class="text-[10px] font-bold text-gray-400 uppercase text-center"><?= $label ?></span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="<?= $key ?>" value="0">
                            <input type="checkbox" name="<?= $key ?>" value="1" class="sr-only peer" <?= ($settings[$key] ?? '1') == '1' ? 'checked' : '' ?>>
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6 lg:col-span-2">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-credit-card text-indigo-500"></i>
                <span>Payment API Setup</span>
            </h3>
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <?php
                $gateways = [
                    'paypal' => ['PayPal', 'fa-brands fa-paypal'],
                    'stripe' => ['Stripe', 'fa-brands fa-stripe'],
                    'upi' => ['UPI / QR', 'fa-solid fa-qrcode'],
                ];
                foreach ($gateways as $gateway => [$title, $icon]): ?>
                    <div class="bg-[#1f2937]/30 border border-gray-800 rounded-2xl p-6 space-y-4">
                        <h4 class="font-bold text-white flex items-center gap-2"><i class="<?= $icon ?> text-indigo-400"></i> <?= $title ?></h4>
                        <div class="space-y-2">
                            <label class="<?= $labelClass ?>">Mode</label>
                            <select name="<?= $gateway ?>_mode" class="<?= $fieldClass ?>">
                                <?php $mode = $settings["{$gateway}_mode"] ?? 'sandbox'; ?>
                                <option value="sandbox" <?= $mode === 'sandbox' ? 'selected' : '' ?>>Sandbox</option>
                                <option value="live" <?= $mode === 'live' ? 'selected' : '' ?>>Live</option>
                            </select>
                        </div>
                        <?php if ($gateway === 'paypal'): ?>
                            <input class="<?= $fieldClass ?>" name="paypal_sandbox_client_id" value="<?= htmlspecialchars($settings['paypal_sandbox_client_id'] ?? '') ?>" placeholder="Sandbox Client ID">
                            <input type="password" class="<?= $fieldClass ?>" name="paypal_sandbox_secret" value="<?= htmlspecialchars($settings['paypal_sandbox_secret'] ?? '') ?>" placeholder="Sandbox Secret">
                            <input class="<?= $fieldClass ?>" name="paypal_live_client_id" value="<?= htmlspecialchars($settings['paypal_live_client_id'] ?? '') ?>" placeholder="Live Client ID">
                            <input type="password" class="<?= $fieldClass ?>" name="paypal_live_secret" value="<?= htmlspecialchars($settings['paypal_live_secret'] ?? '') ?>" placeholder="Live Secret">
                        <?php elseif ($gateway === 'stripe'): ?>
                            <input class="<?= $fieldClass ?>" name="stripe_sandbox_publishable_key" value="<?= htmlspecialchars($settings['stripe_sandbox_publishable_key'] ?? '') ?>" placeholder="Test Publishable Key">
                            <input type="password" class="<?= $fieldClass ?>" name="stripe_sandbox_secret_key" value="<?= htmlspecialchars($settings['stripe_sandbox_secret_key'] ?? '') ?>" placeholder="Test Secret Key">
                            <input class="<?= $fieldClass ?>" name="stripe_live_publishable_key" value="<?= htmlspecialchars($settings['stripe_live_publishable_key'] ?? '') ?>" placeholder="Live Publishable Key">
                            <input type="password" class="<?= $fieldClass ?>" name="stripe_live_secret_key" value="<?= htmlspecialchars($settings['stripe_live_secret_key'] ?? '') ?>" placeholder="Live Secret Key">
                            <input type="password" class="<?= $fieldClass ?>" name="stripe_webhook_secret" value="<?= htmlspecialchars($settings['stripe_webhook_secret'] ?? '') ?>" placeholder="Webhook Secret">
                        <?php else: ?>
                            <input class="<?= $fieldClass ?>" name="upi_id" value="<?= htmlspecialchars($settings['upi_id'] ?? '') ?>" placeholder="merchant@upi">
                            <input class="<?= $fieldClass ?>" name="upi_merchant_name" value="<?= htmlspecialchars($settings['upi_merchant_name'] ?? '') ?>" placeholder="Merchant Name">
                            <input class="<?= $fieldClass ?>" name="upi_qr_url" value="<?= htmlspecialchars($settings['upi_qr_url'] ?? '') ?>" placeholder="UPI QR Image URL">
                            <input class="<?= $fieldClass ?>" name="upi_sandbox_note" value="<?= htmlspecialchars($settings['upi_sandbox_note'] ?? '') ?>" placeholder="Sandbox/Test Note">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6 lg:col-span-2">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-envelope-open-text text-indigo-500"></i>
                <span>SMTP & Notification API Credentials</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">SMTP Host</label>
                    <input type="text" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">SMTP Port</label>
                    <input type="text" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">SMTP User</label>
                    <input type="text" name="smtp_user" value="<?= htmlspecialchars($settings['smtp_user'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
                <div class="space-y-2">
                    <label class="<?= $labelClass ?>">SMTP Pass</label>
                    <input type="password" name="smtp_pass" value="<?= htmlspecialchars($settings['smtp_pass'] ?? '') ?>" class="<?= $fieldClass ?>">
                </div>
            </div>
        </div>
    </form>
</div>
