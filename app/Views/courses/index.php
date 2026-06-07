<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-bold">LMS Skill Academy</h1>
        <p class="text-gray-400 mt-1">Upgrade your skills, verify your knowledge with interactive quizzes, and claim dynamic certificates.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <?php if (empty($courses)): ?>
            <p class="text-gray-500">No courses are available yet.</p>
        <?php else: ?>
            <?php foreach ($courses as $course): ?>
                <div class="bg-white dark:bg-[#111827] rounded-3xl p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between hover:shadow-xl transition-all">
                    <div class="space-y-4">
                        <div class="w-full h-40 bg-gray-900 rounded-2xl flex items-center justify-center text-indigo-500/20 border border-gray-800">
                            <i class="fa-solid fa-graduation-cap text-4xl text-indigo-400"></i>
                        </div>
                        <span class="bg-indigo-500/10 text-indigo-400 text-xs px-2.5 py-1 rounded-full font-semibold uppercase tracking-wider"><?= htmlspecialchars($course['category']) ?></span>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-2"><?= htmlspecialchars($course['title']) ?></h3>
                        <p class="text-gray-400 text-xs line-clamp-3"><?= htmlspecialchars($course['description']) ?></p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between">
                        <span class="font-extrabold text-indigo-400"><?= $course['price'] == 0 ? 'Free' : '$' . number_format($course['price'], 2) ?></span>
                        <a href="/courses/<?= $course['id'] ?>" class="text-sm font-semibold text-gray-400 hover:text-white">Learn More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
