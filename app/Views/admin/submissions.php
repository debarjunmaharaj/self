<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Task Proof Verifications</h1>
        <p class="text-gray-400 mt-1">Review screenshot proofs submitted by users. Approvals trigger point balance increments and level downline payouts.</p>
    </div>

    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">User</th>
                        <th class="pb-3">Campaign Project</th>
                        <th class="pb-3">Points</th>
                        <th class="pb-3">User Proof Notes</th>
                        <th class="pb-3">Screenshot</th>
                        <th class="pb-3">Review Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if (empty($submissions)): ?>
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-500">No task submissions received yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($submissions as $sub): ?>
                            <tr>
                                <td class="py-4">
                                    <div class="font-medium text-white"><?= htmlspecialchars($sub['user_name']) ?></div>
                                </td>
                                <td class="py-4 font-semibold text-white text-xs uppercase"><?= htmlspecialchars($sub['project_title']) ?></td>
                                <td class="py-4 font-bold text-indigo-400"><?= $sub['reward_points'] ?> pts</td>
                                <td class="py-4 text-xs text-gray-400 max-w-xs truncate"><?= htmlspecialchars($sub['notes']) ?></td>
                                <td class="py-4">
                                    <?php if (!empty($sub['screenshot'])): ?>
                                        <a href="<?= htmlspecialchars($sub['screenshot']) ?>" target="_blank" class="text-xs text-indigo-400 hover:underline">View File</a>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500">No File</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4">
                                    <?php if ($sub['status'] === 'pending'): ?>
                                        <form action="/admin/submissions/action" method="POST" class="flex flex-col space-y-2">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="submission_id" value="<?= $sub['id'] ?>">
                                            <input type="text" name="admin_remarks" placeholder="Add remarks..." class="bg-[#1f2937] border border-gray-700 rounded-lg px-2 py-1 text-xs text-white">
                                            <div class="flex space-x-2">
                                                <button type="submit" name="status" value="approved" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs px-2.5 py-1 rounded-lg">Approve</button>
                                                <button type="submit" name="status" value="rejected" class="bg-red-600 hover:bg-red-500 text-white text-xs px-2.5 py-1 rounded-lg">Reject</button>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs px-2.5 py-1 rounded-full font-medium uppercase tracking-wider
                                            <?= $sub['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' ?>">
                                            <?= htmlspecialchars($sub['status']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
