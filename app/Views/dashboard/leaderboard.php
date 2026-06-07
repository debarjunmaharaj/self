<div class="py-12 px-4 md:px-8 max-w-4xl mx-auto space-y-12">
    <div class="text-center space-y-4">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">Top Earners Leaderboard</h1>
        <p class="text-gray-500">Celebrating our most active contributors and earners.</p>
    </div>

    <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <div class="p-8 space-y-6">
            <?php foreach ($leaderboard as $index => $row): ?>
                <div class="flex items-center justify-between p-4 <?= $index < 3 ? 'bg-indigo-500/5 border-indigo-500/20' : 'bg-gray-50 dark:bg-gray-800/30 border-transparent' ?> border rounded-3xl transition-all hover:scale-[1.02]">
                    <div class="flex items-center space-x-6">
                        <div class="w-10 h-10 flex items-center justify-center font-black text-xl 
                            <?= $index == 0 ? 'text-amber-400' : ($index == 1 ? 'text-gray-400' : ($index == 2 ? 'text-amber-700' : 'text-gray-600')) ?>">
                            #<?= $index + 1 ?>
                        </div>
                        <div class="w-14 h-14 rounded-2xl overflow-hidden bg-gray-200 dark:bg-gray-700">
                            <?php if ($row['profile_photo']): ?>
                                <img src="<?= htmlspecialchars($row['profile_photo']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-indigo-500 bg-indigo-500/10">
                                    <i class="fa-solid fa-user text-xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($row['name']) ?></h3>
                            <span class="text-[10px] uppercase tracking-widest font-black text-indigo-400"><?= $row['level_achieved'] ?> Rank</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-black text-indigo-500"><?= number_format($row['total_pts'] ?? 0) ?></div>
                        <div class="text-[10px] text-gray-500 uppercase font-bold tracking-tighter">Lifetime Points</div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
