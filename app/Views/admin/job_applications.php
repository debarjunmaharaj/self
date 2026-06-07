<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Job Applications</h1>
        <p class="text-gray-400 mt-1">Review and manage candidates for listed job openings.</p>
    </div>

    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">Candidate</th>
                        <th class="pb-3">Job Title</th>
                        <th class="pb-3">Resume</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if (empty($applications)): ?>
                        <tr><td colspan="5" class="py-8 text-center text-gray-500">No applications received yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td class="py-4">
                                <div class="font-medium text-white"><?= htmlspecialchars($app['user_name']) ?></div>
                                <div class="text-[10px] text-gray-500"><?= $app['created_at'] ?></div>
                            </td>
                            <td class="py-4">
                                <div class="font-bold text-indigo-400"><?= htmlspecialchars($app['job_title']) ?></div>
                                <div class="text-[10px] text-gray-500"><?= htmlspecialchars($app['company_name']) ?></div>
                            </td>
                            <td class="py-4">
                                <a href="<?= $app['resume'] ?>" target="_blank" class="bg-gray-800 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-gray-700 transition-colors">
                                    <i class="fa-solid fa-file-pdf mr-1"></i> VIEW RESUME
                                </a>
                            </td>
                            <td class="py-4">
                                <span class="text-[10px] px-2 py-1 rounded-full font-black uppercase tracking-widest
                                    <?php
                                        switch($app['status']) {
                                            case 'selected': echo 'bg-emerald-500/10 text-emerald-400'; break;
                                            case 'rejected': echo 'bg-rose-500/10 text-rose-400'; break;
                                            case 'interview': echo 'bg-indigo-500/10 text-indigo-400'; break;
                                            default: echo 'bg-amber-500/10 text-amber-400';
                                        }
                                    ?>">
                                    <?= $app['status'] ?>
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <form action="/admin/job-applications/action" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="bg-[#1f2937] border border-gray-700 rounded-xl px-2 py-1 text-xs text-white">
                                        <option value="applied" <?= $app['status'] === 'applied' ? 'selected' : '' ?>>Applied</option>
                                        <option value="reviewing" <?= $app['status'] === 'reviewing' ? 'selected' : '' ?>>Reviewing</option>
                                        <option value="shortlisted" <?= $app['status'] === 'shortlisted' ? 'selected' : '' ?>>Shortlisted</option>
                                        <option value="interview" <?= $app['status'] === 'interview' ? 'selected' : '' ?>>Interview</option>
                                        <option value="selected" <?= $app['status'] === 'selected' ? 'selected' : '' ?>>Selected</option>
                                        <option value="rejected" <?= $app['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
