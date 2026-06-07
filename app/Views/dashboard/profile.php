<div class="py-12 px-4 max-w-xl mx-auto">
    <div class="bg-white dark:bg-[#111827] border border-gray-200 dark:border-gray-800 rounded-3xl p-6 md:p-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Edit Profile</h1>
            <p class="text-sm text-gray-400 mt-1">Keep your contact information up to date</p>
        </div>

        <form action="/profile" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="current_photo" value="<?= htmlspecialchars($user['profile_photo'] ?? '') ?>">

            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-full bg-gray-800 border border-gray-700 overflow-hidden flex items-center justify-center">
                    <?php if (!empty($user['profile_photo'])): ?>
                        <img src="<?= htmlspecialchars($user['profile_photo']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fa-solid fa-user text-2xl text-gray-500"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Profile Photo</label>
                    <input type="file" name="profile_photo" class="text-sm text-gray-400">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="w-full bg-gray-50 dark:bg-[#1f2937] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm dark:text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Email Address</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" class="w-full bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm dark:text-gray-400 cursor-not-allowed" disabled>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="w-full bg-gray-50 dark:bg-[#1f2937] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm dark:text-white focus:outline-none focus:border-indigo-500 transition-colors">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Country</label>
                <input type="text" name="country" value="<?= htmlspecialchars($user['country'] ?? '') ?>" class="w-full bg-gray-50 dark:bg-[#1f2937] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm dark:text-white focus:outline-none focus:border-indigo-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl shadow-lg transition-colors mt-6">
                Save Changes
            </button>
        </form>
    </div>
</div>
