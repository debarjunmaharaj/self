<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Campaign & Project Creator</h1>
        <p class="text-gray-400 mt-1">Design tasks, verify submissions, and specify point rewards.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Creator Form -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white">New Campaign</h3>
            <form action="/admin/projects" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Campaign Title</label>
                    <input type="text" name="title" placeholder="e.g. Subscribe to channel" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Category</label>
                    <select name="category" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="Surveys">Surveys</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Social Media">Social Media</option>
                        <option value="Data Entry">Data Entry</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Reward Points</label>
                    <input type="number" name="reward_points" placeholder="e.g. 50" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Verification Instructions</label>
                    <textarea name="instructions" rows="3" placeholder="Specify screenshot proof details..." class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Publish Campaign
                </button>
            </form>
        </div>

        <!-- Listings Grid -->
        <div class="bg-[#111827] border border-gray-800 rounded-3xl p-6 lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-white">Active Campaigns</h3>
            <div class="space-y-4">
                <?php foreach ($projects as $p): ?>
                    <div class="p-4 bg-gray-800/40 border border-gray-800 rounded-2xl flex justify-between items-center gap-4">
                        <div>
                            <h4 class="font-bold text-white text-sm"><?= htmlspecialchars($p['title']) ?></h4>
                            <span class="text-xs text-indigo-400 uppercase font-semibold"><?= htmlspecialchars($p['category']) ?></span>
                        </div>
                        <span class="bg-emerald-500/10 text-emerald-400 text-xs px-2.5 py-1 rounded-full font-bold">+<?= $p['reward_points'] ?> Pts</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
