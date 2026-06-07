<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-12">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 bg-white dark:bg-[#111827] p-8 rounded-[2.5rem] border border-gray-100 dark:border-gray-800 shadow-sm">
        <div class="flex items-center space-x-5">
            <div class="relative">
                <div class="w-20 h-20 rounded-[2rem] bg-indigo-600 flex items-center justify-center text-white text-3xl font-black shadow-lg shadow-indigo-500/20">
                    <?php if ($user['profile_photo']): ?>
                        <img src="<?= htmlspecialchars($user['profile_photo']) ?>" class="w-full h-full object-cover rounded-[2rem]">
                    <?php else: ?>
                        <?= substr($user['name'], 0, 1) ?>
                    <?php endif; ?>
                </div>
                <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-emerald-500 border-4 border-white dark:border-[#111827] rounded-full flex items-center justify-center text-[10px] text-white">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
            <div>
                <h1 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">Howdy, <?= explode(' ', $user['name'])[0] ?>!</h1>
                <div class="flex items-center space-x-2 mt-1">
                    <span class="px-3 py-1 bg-indigo-500/10 text-indigo-400 rounded-full text-[10px] font-black uppercase tracking-widest"><?= $level ?> Level</span>
                    <span class="text-gray-400 text-xs font-medium">Verified Platform Partner</span>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3 w-full lg:w-auto">
            <?php if (!$checked_in_today): ?>
                <button onclick="dailyCheckin()" id="checkinBtn" class="flex-1 lg:flex-none text-center bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-8 py-4 rounded-2xl shadow-xl shadow-emerald-500/20 transition-all text-sm">
                    Daily Check-in
                </button>
            <?php else: ?>
                <button disabled class="flex-1 lg:flex-none text-center bg-gray-200 dark:bg-gray-800 text-gray-500 font-bold px-8 py-4 rounded-2xl transition-all text-sm cursor-not-allowed">
                    Checked In <i class="fa-solid fa-check ml-1"></i>
                </button>
            <?php endif; ?>
            <a href="<?= $basePath ?>/projects" class="flex-1 lg:flex-none text-center bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all text-sm">
                Explore Tasks
            </a>
            <a href="<?= $basePath ?>/wallet" class="flex-1 lg:flex-none text-center bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white font-bold px-8 py-4 rounded-2xl transition-all text-sm">
                Wallet
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 p-8 rounded-[2.5rem] relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/5 rounded-bl-[5rem] transition-all group-hover:w-32 group-hover:h-32"></div>
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block mb-4">Total Earnings</span>
            <div class="text-4xl font-black text-indigo-500">$<?= number_format($wallet_balance, 2) ?></div>
            <div class="mt-4 flex items-center text-xs text-emerald-500 font-bold">
                <i class="fa-solid fa-arrow-trend-up mr-1.5"></i>
                <span>+12.5% this week</span>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 p-8 rounded-[2.5rem] relative overflow-hidden group">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block mb-4">Approved Pts</span>
            <div class="text-4xl font-black text-emerald-400"><?= number_format($approved_pts) ?></div>
            <div class="mt-4 flex items-center text-xs text-gray-500 font-medium">
                <i class="fa-solid fa-circle-check mr-1.5 text-emerald-500"></i>
                <span>Verified rewards</span>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 p-8 rounded-[2.5rem] relative overflow-hidden group">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block mb-4">Pending Pts</span>
            <div class="text-4xl font-black text-amber-500"><?= number_format($pending_pts) ?></div>
            <div class="mt-4 flex items-center text-xs text-gray-500 font-medium">
                <i class="fa-solid fa-hourglass-half mr-1.5 text-amber-500"></i>
                <span>Reviewing by admin</span>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 p-8 rounded-[2.5rem] relative overflow-hidden group">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block mb-4">Rank Progress</span>
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-black text-indigo-400"><?= $level ?></span>
                <span class="text-[10px] font-bold text-gray-500"><?= $level_progress ?>% to <?= $next_level ?></span>
            </div>
            <div class="w-full bg-gray-100 dark:bg-gray-800 h-3 rounded-full overflow-hidden">
                <div class="bg-indigo-600 h-full rounded-full" style="width: <?= $level_progress ?>%"></div>
            </div>
            <div class="mt-4 text-[10px] text-gray-500 font-bold text-right"><?= number_format($approved_pts) ?> / <?= number_format($next_level_pts) ?> PTS</div>
        </div>
    </div>

    <!-- Charts & Feed -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-[2.5rem] p-8 space-y-6 shadow-sm">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-black tracking-tight">Earnings Analytics</h3>
                <select class="bg-gray-50 dark:bg-gray-800 border-none rounded-xl text-[10px] font-bold px-4 py-2 focus:ring-0">
                    <option>Last 7 Days</option>
                    <option>Last 30 Days</option>
                </select>
            </div>
            <div class="h-80 w-full">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-[2.5rem] p-8 space-y-8 shadow-sm">
            <h3 class="text-xl font-black tracking-tight">Notifications</h3>
            <div class="space-y-6 max-h-[22rem] overflow-y-auto pr-2 custom-scrollbar">
                <?php if (empty($notifications)): ?>
                    <div class="text-center py-12">
                        <i class="fa-solid fa-bell-slash text-4xl text-gray-100 dark:text-gray-800 mb-4 block"></i>
                        <p class="text-sm text-gray-500">All caught up!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifications as $notif): ?>
                        <div class="flex gap-4 group">
                            <div class="w-10 h-10 shrink-0 rounded-2xl flex items-center justify-center text-sm
                                <?= $notif['type'] === 'success' ? 'bg-emerald-500/10 text-emerald-500' : ($notif['type'] === 'danger' ? 'bg-rose-500/10 text-rose-500' : 'bg-indigo-500/10 text-indigo-500') ?>">
                                <i class="fa-solid <?= $notif['type'] === 'success' ? 'fa-check' : ($notif['type'] === 'danger' ? 'fa-xmark' : 'fa-info') ?>"></i>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-bold text-gray-800 dark:text-gray-200 leading-relaxed"><?= htmlspecialchars($notif['message']) ?></p>
                                <span class="text-[10px] text-gray-400 font-medium"><?= date('H:i, M d', strtotime($notif['created_at'])) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <a href="#" class="block text-center text-xs font-black text-indigo-500 uppercase tracking-widest hover:text-indigo-400 transition-colors pt-4 border-t border-gray-50 dark:border-gray-800/60">View All Alerts</a>
        </div>
    </div>

    <!-- Transaction Ledger -->
    <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-[2.5rem] p-8 shadow-sm">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <h3 class="text-xl font-black tracking-tight">Recent Transactions</h3>
            <div class="flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white text-[10px] font-black rounded-xl uppercase tracking-widest">All</button>
                <button class="px-4 py-2 bg-gray-50 dark:bg-gray-800 text-gray-500 text-[10px] font-black rounded-xl uppercase tracking-widest">Credits</button>
                <button class="px-4 py-2 bg-gray-50 dark:bg-gray-800 text-gray-500 text-[10px] font-black rounded-xl uppercase tracking-widest">Debits</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 dark:border-gray-800">
                        <th class="pb-5">Transaction Details</th>
                        <th class="pb-5">Source</th>
                        <th class="pb-5 text-right">Points</th>
                        <th class="pb-5 text-right">Amount</th>
                        <th class="pb-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800/40">
                    <?php foreach ($transactions as $tx): ?>
                        <tr class="group">
                            <td class="py-6">
                                <div class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-indigo-500 transition-colors"><?= htmlspecialchars($tx['description']) ?></div>
                                <div class="text-[10px] text-gray-400 font-medium mt-1 uppercase"><?= date('M d, Y • H:i', strtotime($tx['created_at'])) ?></div>
                            </td>
                            <td class="py-6">
                                <span class="px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded-lg text-[10px] font-black uppercase text-gray-500"><?= $tx['reference_type'] ?></span>
                            </td>
                            <td class="py-6 text-right font-black text-gray-900 dark:text-white"><?= $tx['points'] > 0 ? '+' . number_format($tx['points']) : '-' ?></td>
                            <td class="py-6 text-right font-black <?= $tx['type'] === 'credit' ? 'text-emerald-500' : 'text-rose-500' ?>">
                                <?= $tx['type'] === 'credit' ? '+' : '-' ?>$<?= number_format($tx['amount'], 2) ?>
                            </td>
                            <td class="py-6 text-right">
                                <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest
                                    <?= $tx['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-500' : ($tx['status'] === 'pending' ? 'bg-amber-500/10 text-amber-500' : 'bg-rose-500/10 text-rose-500') ?>">
                                    <?= $tx['status'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('earningsChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $chart_labels ?>,
            datasets: [{
                label: 'Earnings',
                data: <?= $chart_values ?>,
                borderColor: '#6366f1',
                borderWidth: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8,
                tension: 0.4,
                fill: true,
                backgroundColor: gradient
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleFont: { family: 'Outfit', size: 12, weight: 'bold' },
                    bodyFont: { family: 'Outfit', size: 14, weight: '900' },
                    padding: 16,
                    cornerRadius: 16,
                    displayColors: false
                }
            },
            scales: {
                y: { 
                    grid: { color: 'rgba(0,0,0,0.03)', borderDash: [5, 5] },
                    ticks: { font: { family: 'Outfit', size: 11, weight: 'bold' }, color: '#9ca3af' }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Outfit', size: 11, weight: 'bold' }, color: '#9ca3af' }
                }
            }
        }
    });
    function dailyCheckin() {
        const btn = document.getElementById('checkinBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';

        fetch('<?= $basePath ?>/dashboard/checkin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'csrf_token=<?= $csrf_token ?>'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message);
                btn.disabled = false;
                btn.innerHTML = 'Daily Check-in';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.disabled = false;
            btn.innerHTML = 'Daily Check-in';
        });
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; }
</style>
