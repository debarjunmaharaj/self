<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Metrics Dashboard</h1>
        <p class="text-gray-400 mt-1">Manage users, task reviews, courses, and settings.</p>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Total Registered Users</span>
            <div class="text-4xl font-extrabold text-indigo-400"><?= $total_users ?></div>
        </div>
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Total Withdrawn Payouts</span>
            <div class="text-4xl font-extrabold text-emerald-400">$<?= number_format($total_payouts, 2) ?></div>
        </div>
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Pending Task Verifications</span>
            <div class="text-4xl font-extrabold text-amber-400"><?= $pending_tasks ?></div>
        </div>
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-2">
            <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Pending Withdrawals</span>
            <div class="text-4xl font-extrabold text-purple-400"><?= $pending_withdrawals ?></div>
        </div>
    </div>

    <!-- Admin Quick Actions Panel -->
    <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
        <h3 class="text-lg font-bold text-white">Quick Management Actions</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="/admin/submissions" class="bg-indigo-600 hover:bg-indigo-500 text-white p-4 rounded-2xl text-center font-medium block">
                <i class="fa-solid fa-check-double block text-xl mb-2"></i> Verify Task Proofs
            </a>
            <a href="/admin/withdrawals" class="bg-gray-800 hover:bg-gray-700 text-white p-4 rounded-2xl text-center font-medium block border border-gray-700">
                <i class="fa-solid fa-money-bill-transfer block text-xl mb-2"></i> Payout Requests
            </a>
            <a href="/admin/settings" class="bg-gray-800 hover:bg-gray-700 text-white p-4 rounded-2xl text-center font-medium block border border-gray-700">
                <i class="fa-solid fa-sliders block text-xl mb-2"></i> System Settings
            </a>
            <a href="/admin/projects" class="bg-gray-800 hover:bg-gray-700 text-white p-4 rounded-2xl text-center font-medium block border border-gray-700">
                <i class="fa-solid fa-plus block text-xl mb-2"></i> Create Campaigns
            </a>
        </div>
    </div>
</div>
