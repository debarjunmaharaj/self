<div class="py-12 px-4 md:px-8 max-w-4xl mx-auto">
    <div class="bg-white dark:bg-[#111827] border border-gray-100 dark:border-gray-800 rounded-[2.5rem] p-8 md:p-12 shadow-sm space-y-8">
        <div class="text-center space-y-2">
            <h1 class="text-3xl font-black tracking-tight">Identity Verification (KYC)</h1>
            <p class="text-gray-500">Verify your identity to unlock higher withdrawal limits and premium features.</p>
        </div>

        <?php if ($user['kyc_status'] === 'verified'): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/20 p-8 rounded-3xl text-center space-y-4">
                <div class="w-20 h-20 bg-emerald-500 rounded-full flex items-center justify-center text-white text-3xl mx-auto">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <h2 class="text-2xl font-bold text-emerald-500">Account Verified</h2>
                <p class="text-sm text-gray-500">Your identity has been successfully verified. You now have full access to the platform.</p>
            </div>
        <?php elseif ($user['kyc_status'] === 'pending'): ?>
            <div class="bg-amber-500/10 border border-amber-500/20 p-8 rounded-3xl text-center space-y-4">
                <div class="w-20 h-20 bg-amber-500 rounded-full flex items-center justify-center text-white text-3xl mx-auto">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <h2 class="text-2xl font-bold text-amber-500">Verification Pending</h2>
                <p class="text-sm text-gray-500">Our team is currently reviewing your documents. This usually takes 24-48 hours.</p>
            </div>
        <?php else: ?>
            <?php if ($user['kyc_status'] === 'rejected'): ?>
                <div class="bg-rose-500/10 border border-rose-500/20 p-4 rounded-2xl text-rose-500 text-sm font-bold text-center mb-6">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> Your previous submission was rejected. Please upload clear documents and try again.
                </div>
            <?php endif; ?>

            <form action="<?= $basePath ?>/kyc" method="POST" enctype="multipart/form-data" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="space-y-4">
                    <label class="block text-sm font-black text-gray-700 dark:text-gray-300">Upload Identity Document (ID Card / Passport / Driving License)</label>
                    <div class="border-2 border-dashed border-gray-200 dark:border-gray-800 rounded-3xl p-12 text-center hover:border-indigo-500 transition-colors group relative">
                        <input type="file" name="kyc_document" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                        <div class="space-y-4">
                            <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-300 group-hover:text-indigo-500 transition-colors"></i>
                            <div class="text-sm text-gray-500">Click to upload or drag and drop</div>
                            <div class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Supports JPG, PNG, PDF (Max 5MB)</div>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 dark:bg-gray-800/50 rounded-2xl space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-widest text-gray-400">Guidelines:</h4>
                    <ul class="text-xs text-gray-500 space-y-2 list-disc pl-4">
                        <li>The document must be valid and not expired.</li>
                        <li>Ensure the entire document is visible and text is readable.</li>
                        <li>The photo must be clear without glare or blur.</li>
                    </ul>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all">
                    Submit for Verification
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
