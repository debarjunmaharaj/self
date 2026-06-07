<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Offer Applications</h1>
        <p class="text-gray-400 mt-1">Review and approve user applications for financial products.</p>
    </div>

    <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-gray-800 text-gray-500 uppercase tracking-wider text-[10px]">
                    <th class="pb-3">User</th>
                    <th class="pb-3">Offer</th>
                    <th class="pb-3">Notes</th>
                    <th class="pb-3 text-right">Commission</th>
                    <th class="pb-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                <?php foreach ($applications as $app): ?>
                    <tr>
                        <td class="py-4">
                            <div class="text-white font-medium"><?= htmlspecialchars($app['user_name']) ?></div>
                            <div class="text-[10px] text-gray-500"><?= $app['created_at'] ?></div>
                        </td>
                        <td class="py-4">
                            <div class="text-indigo-400 font-semibold"><?= htmlspecialchars($app['offer_title']) ?></div>
                        </td>
                        <td class="py-4 text-gray-400 text-xs">
                            <?= nl2br(htmlspecialchars($app['notes'])) ?>
                        </td>
                        <td class="py-4 text-right font-bold text-emerald-400">
                            $<?= number_format($app['commission'], 2) ?>
                        </td>
                        <td class="py-4 text-right">
                            <?php if ($app['status'] === 'pending'): ?>
                                <div class="flex justify-end gap-2">
                                    <form action="/admin/offer-applications/action" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition-colors">Approve</button>
                                    </form>
                                    <form action="/admin/offer-applications/action" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="bg-red-600 hover:bg-red-500 text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition-colors">Reject</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider 
                                    <?= $app['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' ?>">
                                    <?= $app['status'] ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
