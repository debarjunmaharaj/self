<div class="space-y-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight">Admin Insights</h1>
            <p class="text-gray-400 mt-1">Real-time platform performance and user activity.</p>
        </div>
        <div class="flex gap-3">
            <div class="bg-[#111827] border border-gray-800 px-4 py-2 rounded-2xl text-sm text-gray-400">
                <i class="fa-solid fa-calendar mr-2"></i>
                <?= date('M d, Y') ?>
            </div>
        </div>
    </div>

    <!-- Stats Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 p-8 rounded-[2rem] shadow-xl shadow-indigo-500/10 space-y-4">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-white text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="text-[10px] bg-white/20 text-white px-2 py-1 rounded-full font-bold">LIVE</span>
            </div>
            <div>
                <span class="text-indigo-100/60 text-xs font-bold uppercase tracking-widest">Total Active Users</span>
                <div class="text-4xl font-black text-white mt-1"><?= number_format($total_users) ?></div>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 p-8 rounded-[2rem] space-y-4">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-500 text-xl">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </div>
            </div>
            <div>
                <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Revenue Payouts</span>
                <div class="text-4xl font-black text-white mt-1">$<?= number_format($total_payouts, 2) ?></div>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 p-8 rounded-[2rem] space-y-4">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center text-amber-500 text-xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <?php if($pending_tasks > 0): ?>
                    <span class="text-[10px] bg-amber-500 text-black px-2 py-1 rounded-full font-bold">ACTION</span>
                <?php endif; ?>
            </div>
            <div>
                <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Pending Task Reviews</span>
                <div class="text-4xl font-black text-white mt-1"><?= $pending_tasks ?></div>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 p-8 rounded-[2rem] space-y-4">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-rose-500/10 rounded-2xl flex items-center justify-center text-rose-500 text-xl">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
            </div>
            <div>
                <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Pending Withdrawals</span>
                <div class="text-4xl font-black text-white mt-1"><?= $pending_withdrawals ?></div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-[#111827] border border-gray-800 rounded-[2.5rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3">
                <i class="fa-solid fa-bolt text-indigo-500"></i>
                <span>Quick Actions</span>
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="/admin/projects" class="p-6 bg-gray-800/40 border border-gray-800 rounded-3xl hover:bg-gray-800 transition-all group">
                    <i class="fa-solid fa-plus-circle text-indigo-500 mb-3 block text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-bold text-white block">New Campaign</span>
                    <span class="text-[10px] text-gray-500">Create earning task</span>
                </a>
                <a href="/admin/courses" class="p-6 bg-gray-800/40 border border-gray-800 rounded-3xl hover:bg-gray-800 transition-all group">
                    <i class="fa-solid fa-graduation-cap text-emerald-500 mb-3 block text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-bold text-white block">New Course</span>
                    <span class="text-[10px] text-gray-500">Add LMS content</span>
                </a>
                <a href="/admin/offers" class="p-6 bg-gray-800/40 border border-gray-800 rounded-3xl hover:bg-gray-800 transition-all group">
                    <i class="fa-solid fa-piggy-bank text-amber-500 mb-3 block text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-bold text-white block">Add Offer</span>
                    <span class="text-[10px] text-gray-500">Financial lead products</span>
                </a>
                <a href="/admin/settings" class="p-6 bg-gray-800/40 border border-gray-800 rounded-3xl hover:bg-gray-800 transition-all group">
                    <i class="fa-solid fa-sliders text-rose-500 mb-3 block text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-bold text-white block">Global Setup</span>
                    <span class="text-[10px] text-gray-500">Toggles & Commissions</span>
                </a>
            </div>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-[2.5rem] p-8 space-y-6">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">System Health</h3>
                <span class="text-emerald-500 text-xs font-bold"><i class="fa-solid fa-circle-check mr-1"></i> ALL SYSTEMS GO</span>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-800/20 rounded-2xl">
                    <span class="text-sm text-gray-400">Database Connection</span>
                    <span class="text-xs text-emerald-400 font-bold uppercase">Stable</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-800/20 rounded-2xl">
                    <span class="text-sm text-gray-400">Storage Usage</span>
                    <span class="text-xs text-indigo-400 font-bold uppercase">12.4 GB / 100 GB</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-800/20 rounded-2xl">
                    <span class="text-sm text-gray-400">PHP Memory Peak</span>
                    <span class="text-xs text-amber-400 font-bold uppercase">14.8 MB</span>
                </div>
            </div>
        </div>
    </div>
</div>
