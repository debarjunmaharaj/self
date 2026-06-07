<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">CMS Content Customizer</h1>
        <p class="text-gray-400 mt-1">Adjust headers, CTA buttons, and descriptions instantly.</p>
    </div>

    <form action="/admin/pages" method="POST" class="space-y-6">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <!-- Hero Section Settings -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-home text-indigo-400 mr-2"></i> Landing Hero Content</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Hero Title</label>
                    <input type="text" name="hero_title" value="<?= htmlspecialchars($home['hero_title'] ?? 'Build Your Self-Made Success Story') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Hero Description</label>
                    <textarea name="hero_desc" rows="3" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500"><?= htmlspecialchars($home['hero_desc'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Hero CTA Button Text</label>
                    <input type="text" name="hero_cta_text" value="<?= htmlspecialchars($home['hero_cta_text'] ?? 'Join Campaign Now') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
            </div>
        </div>

        <!-- About Section Settings -->
        <div class="bg-[#111827] border border-gray-800 p-6 rounded-3xl space-y-4">
            <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-circle-info text-indigo-400 mr-2"></i> About Us content</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">About Section Title</label>
                    <input type="text" name="about_title" value="<?= htmlspecialchars($home['about_title'] ?? 'Who We Are & What We Do') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">About Description Details</label>
                    <textarea name="about_desc" rows="3" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500"><?= htmlspecialchars($home['about_desc'] ?? '') ?></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Company Mission Statement</label>
                        <input type="text" name="about_mission" value="<?= htmlspecialchars($home['about_mission'] ?? 'Empower anyone, anywhere to earn their financial freedom.') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Company Vision Statement</label>
                        <input type="text" name="about_vision" value="<?= htmlspecialchars($home['about_vision'] ?? 'Create the absolute best social referral and learning ecosystem.') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-3 rounded-xl text-sm transition-colors shadow-lg">
            Save Page Content Changes
        </button>
    </form>
</div>
