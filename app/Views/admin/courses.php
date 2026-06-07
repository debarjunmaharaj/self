<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">LMS Course Academy Builder</h1>
        <p class="text-gray-400 mt-1">Design academic paths, structure lessons, and insert interactive content.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- New Course Form -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-graduation-cap text-indigo-400 mr-2"></i> Create Course Program</h3>
            <form action="/admin/courses" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Course Title</label>
                    <input type="text" name="title" placeholder="e.g. Master E-commerce Marketing" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Category</label>
                    <input type="text" name="category" placeholder="Marketing / Design" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Access Cost ($)</label>
                    <input type="number" step="0.01" name="price" value="0.00" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Publish Course Program
                </button>
            </form>
        </div>

        <!-- Add Lesson Form -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-play text-indigo-400 mr-2"></i> Append Lesson to Course</h3>
            <form action="/admin/lessons" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Select Target Course</label>
                    <select name="course_id" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Lesson Title</label>
                    <input type="text" name="title" placeholder="e.g. Chapter 1: Introduction" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Video Stream Link (Youtube/Vimeo Embed DSN URL)</label>
                    <input type="text" name="video_url" placeholder="https://www.youtube.com/embed/..." class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Lesson Content Details</label>
                    <textarea name="content" rows="4" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Append Lesson Chapter
                </button>
            </form>
        </div>
    </div>

    <!-- Quiz and Question Management -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        <!-- New Quiz Form -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-list-check text-indigo-400 mr-2"></i> Create Course Quiz</h3>
            <form action="/admin/quizzes" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Target Course</label>
                    <select name="course_id" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Quiz Title</label>
                    <input type="text" name="title" placeholder="e.g. Final Certification Exam" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Add Quiz to Course
                </button>
            </form>
        </div>

        <!-- Add Quiz Question Form -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-circle-question text-indigo-400 mr-2"></i> Add Quiz Question</h3>
            <form action="/admin/quiz-questions" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Select Quiz</label>
                    <select name="quiz_id" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                        <?php
                        $quizzes = $this->db->query("SELECT q.*, c.title as course_title FROM quizzes q JOIN courses c ON q.course_id = c.id")->fetchAll();
                        foreach ($quizzes as $q): ?>
                            <option value="<?= $q['id'] ?>"><?= htmlspecialchars($q['course_title']) ?> - <?= htmlspecialchars($q['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Question</label>
                    <input type="text" name="question" placeholder="e.g. What is the capital of France?" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Options (JSON array for MCQ)</label>
                    <input type="text" name="options" placeholder='["Paris", "London", "Berlin", "Madrid"]' class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Correct Answer</label>
                    <input type="text" name="correct_answer" placeholder="Paris" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Add Question
                </button>
            </form>
        </div>
    </div>
</div>
