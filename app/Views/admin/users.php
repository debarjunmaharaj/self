<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">User Account Management</h1>
        <p class="text-gray-400 mt-1">Manage user roles, profiles, and account suspension status.</p>
    </div>

    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">Contributor Info</th>
                        <th class="pb-3">Role</th>
                        <th class="pb-3">Registered Code</th>
                        <th class="pb-3">Account Status</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="py-4">
                                <div class="font-medium text-white"><?= htmlspecialchars($u['name']) ?></div>
                                <span class="text-xs text-gray-500"><?= htmlspecialchars($u['email']) ?></span>
                            </td>
                            <td class="py-4 uppercase text-xs font-semibold"><?= htmlspecialchars($u['role']) ?></td>
                            <td class="py-4 font-mono text-indigo-400 text-xs"><?= htmlspecialchars($u['referral_code']) ?></td>
                            <td class="py-4">
                                <span class="text-xs px-2.5 py-1 rounded-full font-medium uppercase tracking-wider
                                    <?= $u['status'] === 'active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' ?>">
                                    <?= htmlspecialchars($u['status']) ?>
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <form action="/admin/users/status" method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="bg-[#1f2937] border border-gray-700 rounded-xl px-2 py-1 text-xs text-white">
                                        <option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="suspended" <?= $u['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                        <option value="banned" <?= $u['status'] === 'banned' ? 'selected' : '' ?>>Banned</option>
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
