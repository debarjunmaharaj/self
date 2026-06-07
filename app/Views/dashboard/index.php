<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold">Welcome back, <?= htmlspecialchars($user['name']) ?>!</h1>
            <p class="text-gray-400 mt-1">Track your tasks, course learning, and downline affiliate income.</p>
        </div>
        <div class="flex space-x-3">
            <a href="/projects" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-4 py-2.5 rounded-xl shadow-lg transition-colors text-sm">
                <i class="fa-solid fa-plus mr-1"></i> Browse Campaigns
            </a>
            <a href="/profile" class="bg-gray-800 hover:bg-gray-700 border border-gray-700 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                Edit Profile
            </a>
        </div>
    </div>

    <!-- Quick Stats Widget Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Approved Balance</span>
            <div class="text-3xl font-extrabold text-indigo-500"><?= $approved_pts ?> <span class="text-xs text-gray-500 font-normal">pts</span></div>
            <div class="text-xs text-gray-500">&asymp; $<?= number_format($approved_pts * floatval($settings['points_rate'] ?? 0.01), 2) ?></div>
        </div>
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Pending Approvals</span>
            <div class="text-3xl font-extrabold text-amber-500"><?= $pending_pts ?> <span class="text-xs text-gray-500 font-normal">pts</span></div>
            <div class="text-xs text-gray-500">Awaiting admin review</div>
        </div>
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Wallet Balance</span>
            <div class="text-3xl font-extrabold text-emerald-400">$<?= number_format($wallet_balance, 2) ?></div>
            <div class="text-xs text-gray-500">Minimum payout: $<?= number_format(floatval($settings['min_withdrawal'] ?? 5.00), 2) ?></div>
        </div>
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Your Referrals</span>
            <div class="text-3xl font-extrabold text-purple-400"><?= $referrals_count ?></div>
            <div class="text-xs text-gray-500">Code: <span class="font-bold text-indigo-400"><?= htmlspecialchars($user['referral_code']) ?></span></div>
        </div>
    </div>

    <!-- Charts & Wallet Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Analytics Graph -->
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold">Earnings Performance History</h3>
            <div class="h-80 w-full">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>

        <!-- Recent Activities / Notifications -->
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold">Recent Updates</h3>
            <div class="space-y-4 max-h-80 overflow-y-auto pr-1">
                <?php if (empty($notifications)): ?>
                    <p class="text-sm text-gray-500">No new notifications.</p>
                <?php else: ?>
                    <?php foreach ($notifications as $notif): ?>
                        <div class="p-3.5 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-100 dark:border-gray-800 text-sm flex gap-3 items-start">
                            <div class="mt-0.5 text-indigo-400">
                                <i class="fa-solid fa-bell"></i>
                            </div>
                            <div>
                                <p class="text-gray-200"><?= htmlspecialchars($notif['message']) ?></p>
                                <span class="text-[10px] text-gray-500 block mt-1"><?= $notif['created_at'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Ledger -->
    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl p-6 space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-bold">Transaction History</h3>
            <a href="/wallet" class="text-xs text-indigo-400 hover:underline">View All Ledger</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">Details</th>
                        <th class="pb-3">Type</th>
                        <th class="pb-3 text-right">Points</th>
                        <th class="pb-3 text-right">Amount</th>
                        <th class="pb-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td class="py-3">
                                <div class="font-medium"><?= htmlspecialchars($tx['description']) ?></div>
                                <span class="text-xs text-gray-500"><?= $tx['created_at'] ?></span>
                            </td>
                            <td class="py-3 uppercase text-xs font-semibold">
                                <span class="<?= $tx['type'] === 'credit' ? 'text-indigo-400' : 'text-amber-400' ?>">
                                    <?= $tx['type'] ?>
                                </span>
                            </td>
                            <td class="py-3 text-right font-medium"><?= $tx['points'] ?> pts</td>
                            <td class="py-3 text-right font-bold">$<?= number_format($tx['amount'], 2) ?></td>
                            <td class="py-3 text-right">
                                <span class="text-xs px-2.5 py-1 rounded-full font-medium uppercase tracking-wider
                                    <?= $tx['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-400' : ($tx['status'] === 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-red-500/10 text-red-400') ?>">
                                    <?= htmlspecialchars($tx['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('earningsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $chart_labels ?>,
            datasets: [{
                label: 'Earnings ($)',
                data: <?= $chart_values ?>,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#9ca3af'
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#9ca3af'
                    }
                }
            }
        }
    });
</script>
