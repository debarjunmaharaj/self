<div class="space-y-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight">System Configuration</h1>
            <p class="text-gray-400 mt-1">Global platform settings, feature toggles, and commission structures.</p>
        </div>
        <button form="settingsForm" type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all">
            Save All Changes
        </button>
    </div>

    <form id="settingsForm" action="/admin/settings" method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <!-- General Settings -->
        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-gears text-indigo-500"></i>
                <span>General Settings</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Site Name</label>
                    <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Currency Code</label>
                    <input type="text" name="currency" value="<?= htmlspecialchars($settings['currency'] ?? 'USD') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Points Rate (1 Pts = ? $)</label>
                    <input type="text" name="points_rate" value="<?= htmlspecialchars($settings['points_rate'] ?? '0.01') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Min. Withdrawal</label>
                    <input type="text" name="min_withdrawal" value="<?= htmlspecialchars($settings['min_withdrawal'] ?? '5.00') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
            </div>
        </div>

        <!-- Affiliate Commission -->
        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-sitemap text-indigo-500"></i>
                <span>Multi-Level Commission (%)</span>
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <?php 
                $commissions = [
                    'commission_direct' => 'Direct (L1)',
                    'commission_level_2' => 'Level 2',
                    'commission_level_3' => 'Level 3',
                    'commission_level_4' => 'Level 4',
                    'commission_level_5' => 'Level 5',
                ];
                foreach($commissions as $key => $label): ?>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest"><?= $label ?></label>
                        <input type="text" name="<?= $key ?>" value="<?= htmlspecialchars($settings[$key] ?? '0.00') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Module Toggles -->
        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6 lg:col-span-2">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-toggle-on text-indigo-500"></i>
                <span>Feature & Module Controls</span>
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php 
                $toggles = [
                    'toggle_projects' => 'Campaigns',
                    'toggle_jobs' => 'Job Board',
                    'toggle_courses' => 'LMS Academy',
                    'toggle_affiliate' => 'Affiliate Sys',
                    'toggle_wallet' => 'Wallet UI',
                    'toggle_withdrawals' => 'Withdrawals',
                    'toggle_otp' => 'OTP Verify',
                    'toggle_google_login' => 'Google Login',
                    'toggle_certificates' => 'LMS Certs',
                    'toggle_quiz' => 'LMS Quiz',
                    'toggle_notification_email' => 'Email Alerts',
                    'toggle_notification_sms' => 'SMS Alerts',
                    'toggle_notification_whatsapp' => 'WhatsApp Alerts'
                ];
                foreach($toggles as $key => $label): ?>
                    <div class="flex flex-col items-center space-y-3 p-4 bg-[#1f2937]/30 border border-gray-800 rounded-2xl">
                        <span class="text-[10px] font-bold text-gray-400 uppercase"><?= $label ?></span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="<?= $key ?>" value="0">
                            <input type="checkbox" name="<?= $key ?>" value="1" class="sr-only peer" <?= ($settings[$key] ?? '1') == '1' ? 'checked' : '' ?>>
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- SMTP & API Keys -->
        <div class="bg-[#111827] border border-gray-800 rounded-[2rem] p-8 space-y-6 lg:col-span-2">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-envelope-open-text text-indigo-500"></i>
                <span>Infrastructure & API Credentials</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">SMTP Host</label>
                    <input type="text" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">SMTP User</label>
                    <input type="text" name="smtp_user" value="<?= htmlspecialchars($settings['smtp_user'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">SMTP Pass</label>
                    <input type="password" name="smtp_pass" value="<?= htmlspecialchars($settings['smtp_pass'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
            </div>
        </div>
    </form>
</div>
