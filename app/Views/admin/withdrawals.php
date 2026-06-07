<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Withdrawal & Payout Requests</h1>
        <p class="text-gray-400 mt-1">Verify user payouts and update status to approved after funds distribution.</p>
    </div>

    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">User Account</th>
                        <th class="pb-3">Transfer Amount</th>
                        <th class="pb-3">Details / Ledger Info</th>
                        <th class="pb-3">Date Submitted</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Payout Verification</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if (empty($withdrawals)): ?>
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-500">No withdrawal requests found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($withdrawals as $tx): ?>
                            <tr>
                                <td class="py-4">
                                    <div class="font-medium text-white"><?= htmlspecialchars($tx['user_name']) ?></div>
                                    <span class="text-xs text-gray-505 dark:text-gray-500"><?= htmlspecialchars($tx['user_email']) ?></span>
                                </td>
                                <td class="py-4 font-extrabold text-emerald-400">$<?= number_format($tx['amount'], 2) ?></td>
                                <td class="py-4 text-xs text-gray-450 dark:text-gray-405 max-w-xs truncate"><?= htmlspecialchars($tx['description']) ?></td>
                                <td class="py-4 text-xs text-gray-400"><?= $tx['created_at'] ?></td>
                                <td class="py-4">
                                    <span class="text-xs px-2.5 py-1 rounded-full font-medium uppercase tracking-wider
                                        <?= $tx['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-400' : ($tx['status'] === 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-red-500/10 text-red-400') ?>">
                                        <?= htmlspecialchars($tx['status']) ?>
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <?php if ($tx['status'] === 'pending'): ?>
                                        <form action="/admin/withdrawals/action" method="POST" class="inline-flex space-x-2">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="tx_id" value="<?= $tx['id'] ?>">
                                            <button type="submit" name="status" value="approved" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs px-2.5 py-1 rounded-lg">Verify Paid</button>
                                            <button type="submit" name="status" value="rejected" class="bg-red-600 hover:bg-red-500 text-white text-xs px-2.5 py-1 rounded-lg">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500">Completed</span>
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
