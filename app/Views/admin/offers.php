<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Lead & Offer Management</h1>
        <p class="text-gray-400 mt-1">Manage financial products, Demat accounts, and savings offer listings.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Offer Creator -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white">New Financial Offer</h3>
            <form action="/admin/offers" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Brand Logo</label>
                    <input type="file" name="logo" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2 text-xs text-white">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Offer Title</label>
                    <input type="text" name="title" placeholder="e.g. Kotak 811 Savings Account" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Category</label>
                    <select name="category" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="Savings Account">Savings Account</option>
                        <option value="Demat Account">Demat Account</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Loans">Loans</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Commission ($)</label>
                    <input type="number" step="0.01" name="commission" placeholder="e.g. 5.00" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Benefits (One per line)</label>
                    <textarea name="benefits" rows="2" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Instructions</label>
                    <textarea name="instructions" rows="2" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Save Offer
                </button>
            </form>
        </div>

        <!-- Offers List -->
        <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6 lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-white">Existing Offers</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-800 text-gray-500 uppercase tracking-wider text-[10px]">
                            <th class="pb-3">Title</th>
                            <th class="pb-3">Category</th>
                            <th class="pb-3 text-right">Commission</th>
                            <th class="pb-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        <?php foreach ($offers as $o): ?>
                            <tr>
                                <td class="py-4 text-white font-medium"><?= htmlspecialchars($o['title']) ?></td>
                                <td class="py-4 text-gray-400"><?= htmlspecialchars($o['category']) ?></td>
                                <td class="py-4 text-right font-bold text-emerald-400">$<?= number_format($o['commission'], 2) ?></td>
                                <td class="py-4 text-right">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/10 text-emerald-400">
                                        <?= $o['status'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
