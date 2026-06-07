<div class="py-12 px-4 md:px-8 max-w-5xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold">Your Wallet & Payments</h1>
            <p class="text-gray-400 mt-1">Convert earned points into real currency or request a payout.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Balance Info -->
        <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl space-y-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-gray-400">Available Balance</span>
                <div class="text-4xl font-extrabold text-indigo-400 mt-1">$<?= number_format($wallet_balance, 2) ?></div>
            </div>
            <div class="pt-4 border-t border-gray-800 space-y-2 text-sm text-gray-400">
                <div class="flex justify-between">
                    <span>Point conversion rate:</span>
                    <span class="font-semibold text-white">1 Pts = $<?= $settings['points_rate'] ?? '0.01' ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Minimum Payout:</span>
                    <span class="font-semibold text-white">$<?= number_format(floatval($settings['min_withdrawal'] ?? 5.00), 2) ?></span>
                </div>
            </div>
        </div>

        <!-- Request Payout -->
        <?php if (($settings['toggle_withdrawals'] ?? '1') == '1'): ?>
            <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 p-6 rounded-3xl lg:col-span-2 space-y-4">
                <h3 class="text-lg font-bold">Request Withdrawal</h3>
                <form action="/wallet/withdraw" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Amount ($)</label>
                            <input type="number" step="0.01" name="amount" min="<?= floatval($settings['min_withdrawal'] ?? 5.00) ?>" max="<?= $wallet_balance ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Payout Method</label>
                            <select name="method" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                                <option value="paypal">PayPal</option>
                                <option value="bank">Bank Transfer</option>
                                <option value="upi">UPI / Manual Payout</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Payment Account Details</label>
                        <textarea name="details" rows="3" placeholder="Enter bank account number, PayPal email or UPI address details..." class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required></textarea>
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl text-sm font-semibold transition-colors">
                        Submit Request
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Full Transactions Ledger -->
    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl p-6 space-y-4">
        <h3 class="text-lg font-bold">Audit Ledger</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-800 text-gray-400 uppercase tracking-wider text-xs">
                        <th class="pb-3">Transaction Info</th>
                        <th class="pb-3">Type</th>
                        <th class="pb-3 text-right">Points</th>
                        <th class="pb-3 text-right">Amount</th>
                        <th class="pb-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td class="py-4">
                                <div class="font-medium"><?= htmlspecialchars($tx['description']) ?></div>
                                <span class="text-xs text-gray-500"><?= $tx['created_at'] ?></span>
                            </td>
                            <td class="py-4 uppercase text-xs font-semibold">
                                <span class="<?= $tx['type'] === 'credit' ? 'text-indigo-400' : 'text-amber-400' ?>">
                                    <?= $tx['type'] ?>
                                </span>
                            </td>
                            <td class="py-4 text-right font-medium"><?= $tx['points'] ?> pts</td>
                            <td class="py-4 text-right font-bold">$<?= number_format($tx['amount'], 2) ?></td>
                            <td class="py-4 text-right">
                                <span class="text-xs px-2.5 py-1 rounded-full font-medium uppercase tracking-wider
                                    <?= $tx['status'] === 'approved' ? 'bg-emerald-500/10 text-emerald-400' : ($tx['status'] === 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-red-500/10 text-red-400') ?>">
                                    <?= htmlspecialchars($tx['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
