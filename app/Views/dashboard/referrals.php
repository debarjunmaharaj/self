<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold">5-Level Affiliate Program</h1>
            <p class="text-gray-400 mt-1">Share your unique code to build your recurring income stream.</p>
        </div>
    </div>

    <!-- Referral Link Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-tr from-indigo-600 to-indigo-800 rounded-3xl p-6 md:col-span-2 text-white flex flex-col justify-between space-y-6 shadow-xl">
            <div class="space-y-2">
                <span class="text-xs uppercase tracking-wider text-indigo-200">Your Unique Referral Link</span>
                <div class="text-xl md:text-2xl font-bold break-all" id="ref-link">http://<?= $_SERVER['HTTP_HOST'] ?>/register?ref=<?= htmlspecialchars($referral_code) ?></div>
            </div>
            <div class="flex space-x-3">
                <button onclick="copyLink()" class="bg-white text-indigo-700 font-semibold px-5 py-2.5 rounded-xl text-sm hover:bg-gray-100 transition-colors">
                    Copy Link
                </button>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl text-center space-y-4">
            <span class="text-xs uppercase tracking-wider text-gray-400">Referral Code</span>
            <div class="text-3xl font-extrabold text-indigo-400 select-all"><?= htmlspecialchars($referral_code) ?></div>
            <p class="text-xs text-gray-500">Your network spans up to 5 tiers of active participants.</p>
        </div>
    </div>

    <!-- Levels Summary Panel -->
    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6 space-y-6">
        <h3 class="text-lg font-bold">Network Summary Per Tier</h3>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <?php
                    $count = 0;
                    foreach ($levels_summary as $summary) {
                        if ($summary['level'] == $i) {
                            $count = $summary['count'];
                            break;
                        }
                    }
                ?>
                <div class="bg-gray-800/40 border border-gray-800 p-4 rounded-2xl text-center space-y-1">
                    <span class="text-xs text-gray-400 uppercase tracking-wider">Level <?= $i ?></span>
                    <div class="text-2xl font-bold text-white"><?= $count ?> <span class="text-xs text-gray-500 font-normal">users</span></div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Downline Users Table -->
    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6 space-y-4">
        <h3 class="text-lg font-bold">Downline Network</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">Contributor</th>
                        <th class="pb-3">Level Tier</th>
                        <th class="pb-3">Date Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if (empty($downline)): ?>
                        <tr>
                            <td colspan="3" class="py-4 text-center text-gray-500">No network referrals found yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($downline as $user): ?>
                            <tr>
                                <td class="py-4">
                                    <div class="font-medium text-white"><?= htmlspecialchars($user['name']) ?></div>
                                    <span class="text-xs text-gray-500"><?= htmlspecialchars($user['email']) ?></span>
                                </td>
                                <td class="py-4 text-indigo-400 font-semibold text-xs uppercase">Level <?= $user['level'] ?></td>
                                <td class="py-4 text-gray-400 text-xs"><?= $user['joined_date'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function copyLink() {
        const linkText = document.getElementById('ref-link').innerText;
        navigator.clipboard.writeText(linkText).then(() => {
            alert('Referral link copied to clipboard!');
        });
    }
</script>
