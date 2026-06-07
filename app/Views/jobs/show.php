<div class="py-12 px-4 max-w-4xl mx-auto space-y-8">
    <a href="/jobs" class="text-sm text-gray-400 hover:text-white inline-flex items-center space-x-1">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Back to Jobs</span>
    </a>

    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl p-6 md:p-8 space-y-6">
        <div class="flex justify-between items-start">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-indigo-600/10 text-indigo-400 rounded-2xl flex items-center justify-center text-2xl font-bold">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold"><?= htmlspecialchars($job['title']) ?></h1>
                    <p class="text-sm text-gray-400"><?= htmlspecialchars($job['company_name']) ?> &bull; <?= htmlspecialchars($job['location']) ?></p>
                </div>
            </div>
            <div class="text-right">
                <span class="bg-emerald-500/10 text-emerald-400 text-sm px-4 py-2 rounded-xl block font-semibold"><?= htmlspecialchars($job['salary']) ?></span>
                <span class="text-xs text-gray-500 block mt-1"><?= htmlspecialchars($job['experience']) ?> Exp Required</span>
            </div>
        </div>

        <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-800 pb-2">Skills & Qualifications</h3>
            <p class="leading-relaxed"><?= nl2br(htmlspecialchars($job['skills'])) ?></p>
        </div>

        <!-- Job application Form -->
        <?php if ($application): ?>
            <div class="p-6 rounded-2xl border bg-emerald-900/10 border-emerald-800 text-emerald-400">
                <h4 class="font-bold text-lg uppercase tracking-wider">Application Status: <?= htmlspecialchars($application['status']) ?></h4>
                <p class="text-sm mt-1">You applied on: <?= $application['created_at'] ?></p>
                <p class="text-xs text-gray-400 mt-2 font-medium">Our HR team will contact you shortly if shortlisted.</p>
            </div>
        <?php else: ?>
            <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-4">
                <h3 class="text-lg font-bold">Submit Job Application</h3>
                <form action="/jobs/<?= $job['id'] ?>/apply" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Cover Letter</label>
                        <textarea name="cover_letter" rows="4" placeholder="Briefly describe why you are a good fit for this role..." class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required></textarea>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Upload Resume (PDF only)</label>
                        <input type="file" name="resume" accept=".pdf" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition-colors">
                        Submit Application
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
