<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Job Placement Manager</h1>
        <p class="text-gray-400 mt-1">Add job openings and check user applications.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- New Job -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white">Post Job Opening</h3>
            <form action="/admin/jobs" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Company Name</label>
                    <input type="text" name="company_name" placeholder="e.g. Netfie Technologies" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Job Title</label>
                    <input type="text" name="title" placeholder="e.g. Full-Stack Developer" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Salary Range</label>
                        <input type="text" name="salary" placeholder="$8,000/mo" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Location</label>
                        <input type="text" name="location" placeholder="Remote / New York" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Experience Required</label>
                    <input type="text" name="experience" placeholder="e.g. 2+ Years" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Requirements & Skills</label>
                    <textarea name="skills" rows="3" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Post Job
                </button>
            </form>
        </div>

        <!-- Job Openings list -->
        <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6 lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-white">Active Job Openings</h3>
            <div class="space-y-4">
                <?php foreach ($jobs as $j): ?>
                    <div class="p-4 bg-gray-800/40 border border-gray-800 rounded-2xl flex justify-between items-center">
                        <div>
                            <h4 class="font-bold text-white text-sm"><?= htmlspecialchars($j['title']) ?></h4>
                            <p class="text-xs text-gray-400"><?= htmlspecialchars($j['company_name']) ?> &bull; <?= htmlspecialchars($j['location']) ?></p>
                        </div>
                        <span class="text-sm text-emerald-400 font-semibold"><?= htmlspecialchars($j['salary']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
