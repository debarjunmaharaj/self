<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">System Settings & Toggles</h1>
        <p class="text-gray-400 mt-1">Configure global variables, toggle system modules on or off dynamically, and adjust multilevel commissions.</p>
    </div>

    <form action="/admin/settings" method="POST" class="space-y-8">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <!-- Module Feature Toggles (VERY IMPORTANT) -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-toggle-on text-indigo-400 mr-2"></i> Module Toggles</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Affiliate -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Affiliate Module</label>
                    <select name="toggle_affiliate" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="1" <?= ($settings['toggle_affiliate'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= ($settings['toggle_affiliate'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <!-- Courses -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Courses (LMS)</label>
                    <select name="toggle_courses" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="1" <?= ($settings['toggle_courses'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= ($settings['toggle_courses'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <!-- Jobs -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Jobs Placement</label>
                    <select name="toggle_jobs" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="1" <?= ($settings['toggle_jobs'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= ($settings['toggle_jobs'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <!-- Projects -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Campaigns & Tasks</label>
                    <select name="toggle_projects" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="1" <?= ($settings['toggle_projects'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= ($settings['toggle_projects'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <!-- Wallet -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Wallet System</label>
                    <select name="toggle_wallet" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="1" <?= ($settings['toggle_wallet'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= ($settings['toggle_wallet'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <!-- Withdrawals -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Payout Withdrawals</label>
                    <select name="toggle_withdrawals" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="1" <?= ($settings['toggle_withdrawals'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= ($settings['toggle_withdrawals'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 5-Level Commission Structure Setup -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-diagram-project text-indigo-400 mr-2"></i> Multilevel Affiliate Percentages (%)</h3>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Direct Sale (L1)</label>
                    <input type="number" name="commission_direct" value="<?= htmlspecialchars($settings['commission_direct'] ?? '50.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Level 1</label>
                    <input type="number" name="commission_level_1" value="<?= htmlspecialchars($settings['commission_level_1'] ?? '5.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Level 2</label>
                    <input type="number" name="commission_level_2" value="<?= htmlspecialchars($settings['commission_level_2'] ?? '4.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Level 3</label>
                    <input type="number" name="commission_level_3" value="<?= htmlspecialchars($settings['commission_level_3'] ?? '3.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Level 4</label>
                    <input type="number" name="commission_level_4" value="<?= htmlspecialchars($settings['commission_level_4'] ?? '2.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Level 5</label>
                    <input type="number" name="commission_level_5" value="<?= htmlspecialchars($settings['commission_level_5'] ?? '1.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
            </div>
        </div>

        <!-- Global Points and Withdrawal limits -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-coins text-indigo-400 mr-2"></i> Payout Rates</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Site Name</label>
                    <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? 'Netfie Hub') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Point Conversion Rate (USD per 1 Pt)</label>
                    <input type="number" name="points_rate" value="<?= htmlspecialchars($settings['points_rate'] ?? '0.01') ?>" step="0.0001" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Min Withdrawal Limit ($)</label>
                    <input type="number" name="min_withdrawal" value="<?= htmlspecialchars($settings['min_withdrawal'] ?? '5.00') ?>" step="0.01" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
            </div>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-3 rounded-xl text-sm transition-colors shadow-lg">
            Save System Settings
        </button>
    </form>
</div>
