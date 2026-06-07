<div class="py-12 px-4 max-w-4xl mx-auto space-y-8">
    <a href="/courses" class="text-sm text-gray-400 hover:text-white inline-flex items-center space-x-1">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Back to Academy</span>
    </a>

    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl p-6 md:p-8 space-y-6">
        <div class="flex justify-between items-start">
            <div>
                <span class="bg-indigo-500/10 text-indigo-400 text-xs px-3 py-1 rounded-full font-medium uppercase tracking-wider"><?= htmlspecialchars($course['category']) ?></span>
                <h1 class="text-3xl font-bold mt-2"><?= htmlspecialchars($course['title']) ?></h1>
            </div>
            <div class="text-right">
                <span class="bg-indigo-500/10 text-indigo-400 text-xl font-bold px-4 py-2 rounded-2xl block"><?= $course['price'] == 0 ? 'Free' : '$' . number_format($course['price'], 2) ?></span>
            </div>
        </div>

        <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-800 pb-2">Description</h3>
            <p class="leading-relaxed"><?= nl2br(htmlspecialchars($course['description'])) ?></p>
        </div>

        <!-- Lessons Index -->
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Curriculum Lessons</h3>
            <?php if (empty($lessons)): ?>
                <p class="text-sm text-gray-500">Lessons will be added to this course soon.</p>
            <?php else: ?>
                <div class="divide-y divide-gray-200 dark:divide-gray-800">
                    <?php foreach ($lessons as $index => $les): ?>
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center space-x-3">
                                <span class="w-8 h-8 rounded-full bg-indigo-600/10 text-indigo-400 flex items-center justify-center font-bold text-sm"><?= $index + 1 ?></span>
                                <span class="font-medium text-white"><?= htmlspecialchars($les['title']) ?></span>
                            </div>
                            <a href="/courses/<?= $course['id'] ?>/lesson/<?= $les['id'] ?>" class="text-sm text-indigo-400 hover:underline">Start Lesson</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Certificate Action -->
        <?php if ($certificate): ?>
            <div class="p-6 rounded-2xl border bg-emerald-900/10 border-emerald-800 text-emerald-400 flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <h4 class="font-bold text-lg">Course Completed!</h4>
                    <p class="text-xs text-gray-450 dark:text-gray-400 mt-1">Certificate ID: <?= htmlspecialchars($certificate['certificate_id']) ?></p>
                </div>
                <a href="/courses/<?= $course['id'] ?>/certificate" target="_blank" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition-colors">Print Certificate</a>
            </div>
        <?php endif; ?>
    </div>
</div>
