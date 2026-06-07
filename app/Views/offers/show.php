<div class="py-12 px-4 md:px-8 max-w-5xl mx-auto">
    <a href="<?= $basePath ?>/offers" class="text-gray-500 hover:text-indigo-500 text-sm font-medium inline-flex items-center space-x-2 mb-8 transition-colors">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Back to All Offers</span>
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-3xl p-8 space-y-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-2xl p-3 flex items-center justify-center">
                             <?php if ($offer['logo']): ?>
                                <img src="<?= htmlspecialchars($offer['logo']) ?>" alt="<?= htmlspecialchars($offer['title']) ?>" class="max-w-full max-h-full object-contain">
                            <?php else: ?>
                                <i class="fa-solid fa-building-columns text-4xl text-indigo-500"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="bg-indigo-500/10 text-indigo-400 text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider"><?= htmlspecialchars($offer['category']) ?></span>
                            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2"><?= htmlspecialchars($offer['title']) ?></h1>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Your Commission</span>
                        <span class="text-3xl font-black text-emerald-400">$<?= number_format($offer['commission'], 2) ?></span>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-xl font-bold">About this Offer</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed"><?= nl2br(htmlspecialchars($offer['description'])) ?></p>
                </div>

                <div class="space-y-4">
                    <h3 class="text-xl font-bold">Key Benefits</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php 
                        $benefits = explode("\n", $offer['benefits']);
                        foreach($benefits as $benefit): if(trim($benefit)): ?>
                            <div class="flex items-center space-x-3 text-sm text-gray-600 dark:text-gray-400">
                                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                <span><?= htmlspecialchars(trim($benefit)) ?></span>
                            </div>
                        <?php endif; endforeach; ?>
                    </div>
                </div>

                <div class="p-6 bg-indigo-500/5 border border-indigo-500/20 rounded-2xl space-y-3">
                    <h3 class="text-indigo-400 font-bold flex items-center space-x-2">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Instructions for Approval</span>
                    </h3>
                    <p class="text-sm text-gray-400 leading-relaxed"><?= nl2br(htmlspecialchars($offer['instructions'])) ?></p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-3xl p-6">
                <h3 class="text-lg font-bold mb-4">Application Status</h3>
                <?php if ($application): ?>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-800">
                            <span class="text-sm font-medium">Status</span>
                            <span class="text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider
                                <?= $application['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-400' : ($application['status'] === 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-red-500/10 text-red-400') ?>">
                                <?= htmlspecialchars($application['status']) ?>
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 text-center">Applied on <?= date('M d, Y', strtotime($application['created_at'])) ?></p>
                    </div>
                <?php else: ?>
                    <form action="<?= $basePath ?>/offers/<?= $offer['id'] ?>/apply" method="POST" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div>
                            <label class="block text-xs text-gray-500 uppercase font-bold mb-2">Application Notes</label>
                            <textarea name="notes" rows="4" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-colors" placeholder="Mention any specific details if required..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-500/20 transition-all">
                            Submit Application
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl p-6 text-white space-y-4">
                <h4 class="font-bold flex items-center space-x-2">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Secure Verification</span>
                </h4>
                <p class="text-xs text-indigo-100 leading-relaxed">Our team verifies all lead submissions within 24-48 hours. Commissions are credited instantly to your wallet upon approval.</p>
            </div>
        </div>
    </div>
</div>
