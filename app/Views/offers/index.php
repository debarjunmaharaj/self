<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-12">
    <div class="text-center space-y-4">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">Premium Financial Offers</h1>
        <p class="text-gray-500 max-w-2xl mx-auto">Apply for premium savings accounts, demat accounts, and credit cards to earn high commissions instantly.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($offers as $offer): ?>
            <div class="bg-white dark:bg-[#111827] rounded-3xl p-6 border border-gray-100 dark:border-gray-800 flex flex-col justify-between hover:shadow-2xl transition-all group">
                <div class="space-y-4">
                    <div class="flex justify-between items-start">
                        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-2xl p-2 flex items-center justify-center">
                            <?php if ($offer['logo']): ?>
                                <img src="<?= htmlspecialchars($offer['logo']) ?>" alt="<?= htmlspecialchars($offer['title']) ?>" class="max-w-full max-h-full object-contain">
                            <?php else: ?>
                                <i class="fa-solid fa-building-columns text-2xl text-indigo-500"></i>
                            <?php endif; ?>
                        </div>
                        <span class="bg-emerald-500/10 text-emerald-400 text-sm px-3 py-1 rounded-full font-bold">
                            $<?= number_format($offer['commission'], 2) ?> Comm.
                        </span>
                    </div>
                    <div>
                        <span class="text-indigo-400 text-xs font-semibold uppercase tracking-wider"><?= htmlspecialchars($offer['category']) ?></span>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-1 group-hover:text-indigo-400 transition-colors"><?= htmlspecialchars($offer['title']) ?></h3>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-2"><?= htmlspecialchars($offer['description']) ?></p>
                </div>
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800/60 flex items-center justify-between">
                    <a href="<?= $basePath ?>/offers/<?= $offer['id'] ?>" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm px-6 py-2.5 rounded-xl font-semibold transition-all">View Details</a>
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full border-2 border-white dark:border-[#111827] bg-gray-200 flex items-center justify-center text-[10px] font-bold">JM</div>
                        <div class="w-8 h-8 rounded-full border-2 border-white dark:border-[#111827] bg-indigo-500 flex items-center justify-center text-[10px] font-bold text-white">SK</div>
                        <div class="w-8 h-8 rounded-full border-2 border-white dark:border-[#111827] bg-emerald-500 flex items-center justify-center text-[10px] font-bold text-white">+12</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
