<div class="py-12 px-4 md:px-8 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-4 gap-8">
    
    <!-- Sidebar Lessons index -->
    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-4">
        <h3 class="font-bold text-gray-900 dark:text-white border-b border-gray-800 pb-2">Course Index</h3>
        <div class="space-y-2">
            <?php foreach ($lessons as $les): ?>
                <a href="/courses/<?= $course['id'] ?>/lesson/<?= $les['id'] ?>" class="block px-3 py-2 rounded-xl text-sm transition-colors
                    <?= $les['id'] == $lesson['id'] ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-400 hover:bg-gray-800/40 hover:text-white' ?>">
                    <?= htmlspecialchars($les['title']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Active Lesson view -->
    <div class="lg:col-span-3 space-y-6">
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl overflow-hidden p-6 md:p-8 space-y-6">
            <h1 class="text-2xl font-bold"><?= htmlspecialchars($lesson['title']) ?></h1>

            <?php if (!empty($lesson['video_url'])): ?>
                <!-- Video player mockup -->
                <div class="w-full aspect-video bg-black rounded-2xl flex items-center justify-center border border-gray-800 relative overflow-hidden">
                    <iframe class="absolute inset-0 w-full h-full" src="<?= htmlspecialchars($lesson['video_url']) ?>" frameborder="0" allowfullscreen></iframe>
                </div>
            <?php endif; ?>

            <div class="space-y-4 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Lesson Content</h3>
                <p><?= nl2br(htmlspecialchars($lesson['content'] ?? '')) ?></p>
            </div>
        </div>

        <!-- Quiz Section if active -->
        <?php if ($quiz && !empty($questions)): ?>
            <div id="quiz-container" class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 md:p-8 rounded-3xl space-y-6">
                <div>
                    <h3 class="text-xl font-bold">Evaluation Quiz: <?= htmlspecialchars($quiz['title']) ?></h3>
                    <p class="text-xs text-gray-400 mt-1">Score at least 80% to pass and instantly download your certificate.</p>
                </div>

                <div id="quiz-alert" class="hidden p-4 rounded-xl text-sm border"></div>

                <form id="quiz-form" class="space-y-6">
                    <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">
                    
                    <?php foreach ($questions as $idx => $q): ?>
                        <div class="space-y-3">
                            <h4 class="font-semibold text-white"><?= $idx + 1 ?>. <?= htmlspecialchars($q['question']) ?></h4>
                            <?php if ($q['type'] === 'mcq' || $q['type'] === 'true_false'): ?>
                                <div class="space-y-2">
                                    <?php
                                        $options = json_decode($q['options'] ?? '[]', true);
                                        foreach ($options as $opt):
                                    ?>
                                        <label class="flex items-center space-x-3 bg-gray-900/40 border border-gray-805 dark:border-gray-800 p-3 rounded-xl cursor-pointer hover:border-gray-700 transition-colors">
                                            <input type="radio" name="question_<?= $q['id'] ?>" value="<?= htmlspecialchars($opt) ?>" class="text-indigo-600 focus:ring-indigo-500" required>
                                            <span class="text-sm"><?= htmlspecialchars($opt) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <input type="text" name="question_<?= $q['id'] ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" id="submit-quiz-btn" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition-colors">
                        Submit Answers
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts for Quiz AJAX validation -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#quiz-form').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#submit-quiz-btn');
            const alertBox = $('#quiz-alert');

            btn.prop('disabled', true).addClass('opacity-50').text('Evaluating...');
            alertBox.addClass('hidden').removeClass('bg-red-900/30 text-red-400 border-red-800 bg-green-900/30 text-green-400 border-green-800');

            $.ajax({
                url: '/courses/<?= $course['id'] ?>/quiz',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        alertBox.removeClass('hidden');
                        if (res.passed) {
                            alertBox.addClass('bg-green-900/30 text-green-400 border-green-800')
                                    .html('<strong>Passed!</strong> ' + res.message + ' <a href="/courses/<?= $course['id'] ?>/certificate" target="_blank" class="underline font-bold">Print Certificate Here</a>');
                        } else {
                            btn.prop('disabled', false).removeClass('opacity-50').text('Submit Answers');
                            alertBox.addClass('bg-red-900/30 text-red-400 border-red-800')
                                    .html('<strong>Failed.</strong> ' + res.message);
                        }
                    }
                },
                error: function() {
                    btn.prop('disabled', false).removeClass('opacity-50').text('Submit Answers');
                    alertBox.removeClass('hidden').addClass('bg-red-900/30 text-red-400 border-red-800').html('A network error occurred.');
                }
            });
        });
    });
</script>
