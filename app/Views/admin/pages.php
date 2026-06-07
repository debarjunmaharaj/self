<div class="space-y-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight">CMS Builder</h1>
            <p class="text-gray-400 mt-1">Customize your platform's landing pages and content blocks.</p>
        </div>
        <button form="pageForm" type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all">
            Publish Homepage Updates
        </button>
    </div>

    <form id="pageForm" action="/admin/pages" method="POST" class="space-y-8">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <!-- Hero Section CMS -->
        <div class="bg-[#111827] border border-gray-800 rounded-[2.5rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3 border-b border-gray-800 pb-4">
                <i class="fa-solid fa-wand-magic-sparkles text-indigo-500"></i>
                <span>Hero Header Customization</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Main Headline</label>
                    <input type="text" name="hero_title" value="<?= htmlspecialchars($home['hero_title'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">CTA Button Text</label>
                    <input type="text" name="hero_cta_text" value="<?= htmlspecialchars($home['hero_cta_text'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="md:col-span-2 space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Sub-headline Description</label>
                    <textarea name="hero_desc" rows="2" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors"><?= htmlspecialchars($home['hero_desc'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- About Section CMS -->
        <div class="bg-[#111827] border border-gray-800 rounded-[2.5rem] p-8 space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-3 border-b border-gray-800 pb-4">
                <i class="fa-solid fa-address-card text-emerald-500"></i>
                <span>About & Vision Section</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2 md:col-span-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">About Section Title</label>
                    <input type="text" name="about_title" value="<?= htmlspecialchars($home['about_title'] ?? '') ?>" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
                <div class="space-y-2 md:col-span-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Company Description</label>
                    <textarea name="about_desc" rows="3" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors"><?= htmlspecialchars($home['about_desc'] ?? '') ?></textarea>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Mission Statement</label>
                    <textarea name="about_mission" rows="2" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors"><?= htmlspecialchars($home['about_mission'] ?? '') ?></textarea>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Vision Statement</label>
                    <textarea name="about_vision" rows="2" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors"><?= htmlspecialchars($home['about_vision'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </form>
</div>
