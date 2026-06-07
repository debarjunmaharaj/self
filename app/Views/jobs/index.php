<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-bold">Premium Job Placements</h1>
        <p class="text-gray-400 mt-1">Explore job postings from verified global companies and apply with your Netfie profile.</p>
    </div>

    <div class="space-y-4">
        <?php if (empty($jobs)): ?>
            <p class="text-gray-500">No job placements are currently available. Check back soon!</p>
        <?php else: ?>
            <?php foreach ($jobs as $job): ?>
                <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-6 hover:shadow-lg transition-all">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-indigo-600/10 text-indigo-400 rounded-xl flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($job['title']) ?></h3>
                            <p class="text-sm text-gray-450 dark:text-gray-400"><?= htmlspecialchars($job['company_name']) ?> &bull; <?= htmlspecialchars($job['location']) ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6">
                        <span class="text-sm font-semibold text-emerald-400"><?= htmlspecialchars($job['salary']) ?></span>
                        <a href="/jobs/<?= $job['id'] ?>" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition-colors">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
