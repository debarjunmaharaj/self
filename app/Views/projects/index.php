<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-bold">Active Projects & Campaigns</h1>
        <p class="text-gray-400 mt-1">Submit correct proof screenshots/reports for tasks and earn points credited to your balance.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php foreach ($projects as $proj): ?>
            <div class="bg-white dark:bg-[#111827] rounded-3xl p-6 border border-gray-200 dark:border-gray-800 flex flex-col justify-between hover:shadow-xl transition-all">
                <div class="space-y-4">
                    <div class="flex justify-between items-start">
                        <span class="bg-indigo-500/10 text-indigo-400 text-xs px-3 py-1 rounded-full font-medium uppercase tracking-wider"><?= htmlspecialchars($proj['category']) ?></span>
                        <span class="bg-emerald-500/10 text-emerald-400 text-sm px-3 py-1 rounded-full font-bold">+<?= $proj['reward_points'] ?> Pts</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($proj['title']) ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-3"><?= htmlspecialchars($proj['description']) ?></p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between">
                    <a href="/projects/<?= $proj['id'] ?>" class="text-indigo-400 hover:text-indigo-300 font-semibold text-sm inline-flex items-center space-x-1">
                        <span>View Task details</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
