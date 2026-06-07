<div class="py-12 px-4 max-w-4xl mx-auto space-y-8">
    <a href="/projects" class="text-sm text-gray-400 hover:text-white inline-flex items-center space-x-1">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Back to Campaigns</span>
    </a>

    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl p-6 md:p-8 space-y-6">
        <div class="flex justify-between items-start">
            <div>
                <span class="bg-indigo-500/10 text-indigo-400 text-xs px-3 py-1 rounded-full font-medium uppercase tracking-wider"><?= htmlspecialchars($project['category']) ?></span>
                <h1 class="text-3xl font-bold mt-2"><?= htmlspecialchars($project['title']) ?></h1>
            </div>
            <div class="text-right">
                <span class="bg-emerald-500/10 text-emerald-400 text-xl font-bold px-4 py-2 rounded-2xl block">+<?= $project['reward_points'] ?> Pts</span>
                <span class="text-xs text-gray-500 block mt-1">&asymp; $<?= number_format($project['reward_points'] * floatval($settings['points_rate'] ?? 0.01), 2) ?></span>
            </div>
        </div>

        <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-800 pb-2">Campaign Description</h3>
            <p class="leading-relaxed"><?= nl2br(htmlspecialchars($project['description'])) ?></p>
        </div>

        <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-850 p-6 rounded-2xl border border-gray-200 dark:border-gray-800">
            <h3 class="text-lg font-bold text-indigo-400">Submission Requirements & Instructions</h3>
            <p class="leading-relaxed"><?= nl2br(htmlspecialchars($project['instructions'])) ?></p>
        </div>

        <!-- Submission Status check -->
        <?php if ($submission): ?>
            <div class="p-6 rounded-2xl border flex flex-col md:flex-row items-center justify-between gap-4
                <?= $submission['status'] === 'approved' ? 'bg-emerald-900/10 border-emerald-800 text-emerald-400' : ($submission['status'] === 'pending' ? 'bg-amber-900/10 border-amber-800 text-amber-400' : 'bg-red-900/10 border-red-800 text-red-400') ?>">
                <div>
                    <h4 class="font-bold text-lg uppercase tracking-wider">Submission: <?= htmlspecialchars($submission['status']) ?></h4>
                    <p class="text-sm mt-1">Submitted on: <?= $submission['created_at'] ?></p>
                    <?php if (!empty($submission['admin_remarks'])): ?>
                        <p class="text-xs text-gray-400 mt-2 font-medium">Remarks: <?= htmlspecialchars($submission['admin_remarks']) ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($submission['screenshot'])): ?>
                    <a href="<?= htmlspecialchars($submission['screenshot']) ?>" target="_blank" class="bg-gray-800 hover:bg-gray-700 text-white text-xs px-4 py-2 rounded-xl border border-gray-700">View Proof File</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-4">
                <h3 class="text-lg font-bold">Submit Task Proof</h3>
                <form action="/projects/<?= $project['id'] ?>/submit" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Notes / Text Details</label>
                        <textarea name="notes" rows="4" placeholder="Enter notes or usernames requested as proof..." class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required></textarea>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Screenshot / Document File</label>
                        <input type="file" name="screenshot" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition-colors">
                        Submit for verification
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
