<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-[#0b0f19] to-gray-950 text-white overflow-hidden py-24 px-6 md:px-12">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(99,102,241,0.15),transparent_45%)]"></div>
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-10">
        <div class="space-y-6 text-center lg:text-left">
            <span class="inline-flex items-center space-x-2 bg-indigo-500/10 text-indigo-400 px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider">
                <i class="fa-solid fa-fire-flame-curved"></i>
                <span>Leading Gig-Ecosystem</span>
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-tight">
                <?= htmlspecialchars($homepage['hero_title'] ?? 'Build Your Self-Made Success Story') ?>
            </h1>
            <p class="text-gray-400 text-base md:text-lg max-w-xl mx-auto lg:mx-0">
                <?= htmlspecialchars($homepage['hero_desc'] ?? 'Join premium campaigns, complete simple tasks, refer your network and generate multiple streams of automated income.') ?>
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                <a href="<?= htmlspecialchars($homepage['hero_cta_link'] ?? '/register') ?>" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-4 rounded-xl shadow-lg hover:shadow-indigo-500/20 transition-all text-center">
                    <?= htmlspecialchars($homepage['hero_cta_text'] ?? 'Join Campaign Now') ?>
                </a>
                <a href="#about" class="w-full sm:w-auto border border-gray-700 hover:border-gray-500 text-gray-300 font-semibold px-8 py-4 rounded-xl transition-all text-center">
                    Learn More
                </a>
            </div>
        </div>
        
        <!-- Showcase Mockup Graphic -->
        <div class="relative flex justify-center">
            <div class="w-full max-w-md bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-3xl p-1 shadow-2xl">
                <div class="bg-gray-900 rounded-[22px] p-6 space-y-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-white">Wallet Overview</h4>
                                <p class="text-xs text-gray-400">Updated just now</p>
                            </div>
                        </div>
                        <span class="bg-emerald-500/10 text-emerald-400 text-xs px-2.5 py-1 rounded-full font-medium">+15.4%</span>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-gray-400 uppercase tracking-wider">Available Balance</span>
                        <div class="text-3xl font-extrabold text-white">$1,482.50</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="bg-gray-800/50 rounded-2xl p-4 text-center">
                            <span class="text-xs text-gray-400 block mb-1">Approved Tasks</span>
                            <span class="text-lg font-bold text-emerald-400">248</span>
                        </div>
                        <div class="bg-gray-800/50 rounded-2xl p-4 text-center">
                            <span class="text-xs text-gray-400 block mb-1">Pending Review</span>
                            <span class="text-lg font-bold text-amber-400">12</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-white dark:bg-[#111827] border-y border-gray-100 dark:border-gray-800 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($homepage['about_title'] ?? 'Who We Are & What We Do') ?></h2>
            <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                <?= htmlspecialchars($homepage['about_desc'] ?? 'We are the leading gig-economy gateway connecting brands with thousands of remote task contributors globally.') ?>
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                <div class="p-4 bg-gray-50 dark:bg-gray-900/60 rounded-2xl border border-gray-100 dark:border-gray-800">
                    <h4 class="font-bold text-indigo-500 mb-1">Our Mission</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($homepage['about_mission'] ?? 'Empower anyone, anywhere to earn their financial freedom.') ?></p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-900/60 rounded-2xl border border-gray-100 dark:border-gray-800">
                    <h4 class="font-bold text-indigo-500 mb-1">Our Vision</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($homepage['about_vision'] ?? 'Create the absolute best social referral and learning ecosystem.') ?></p>
                </div>
            </div>
        </div>
        <div class="flex justify-center">
            <div class="w-full max-w-md h-80 bg-gray-800 rounded-3xl overflow-hidden relative shadow-2xl flex items-center justify-center text-gray-500 border border-gray-800">
                <i class="fa-solid fa-users-viewfinder text-6xl text-indigo-500/20"></i>
            </div>
        </div>
    </div>
</section>

<!-- Projects Showcase -->
<?php if (($settings['toggle_projects'] ?? '1') == '1'): ?>
<section class="py-20 bg-gray-50 dark:bg-darkBg px-6">
    <div class="max-w-7xl mx-auto space-y-12">
        <div class="text-center space-y-4">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Active Campaigns & Projects</h2>
            <p class="text-gray-500 max-w-lg mx-auto">Complete simple surveys, install applications, or write social reviews to earn reward points immediately.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($projects as $proj): ?>
                <div class="bg-white dark:bg-[#111827] rounded-3xl p-6 border border-gray-100 dark:border-gray-800 flex flex-col justify-between hover:shadow-xl transition-all">
                    <div class="space-y-4">
                        <div class="flex justify-between items-start">
                            <span class="bg-indigo-500/10 text-indigo-400 text-xs px-3 py-1 rounded-full font-medium uppercase tracking-wider"><?= htmlspecialchars($proj['category']) ?></span>
                            <span class="bg-emerald-500/10 text-emerald-400 text-sm px-3 py-1 rounded-full font-bold">+<?= $proj['reward_points'] ?> Pts</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($proj['title']) ?></h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-3"><?= htmlspecialchars($proj['description']) ?></p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-800/60 flex items-center justify-between">
                        <a href="/projects/<?= $proj['id'] ?>" class="text-indigo-400 hover:text-indigo-300 font-semibold text-sm inline-flex items-center space-x-1">
                            <span>View Task Details</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Jobs Showcase -->
<?php if (($settings['toggle_jobs'] ?? '1') == '1' && !empty($jobs)): ?>
<section class="py-20 bg-white dark:bg-[#111827] px-6">
    <div class="max-w-7xl mx-auto space-y-12">
        <div class="text-center space-y-4">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Premium Job Placements</h2>
            <p class="text-gray-500 max-w-lg mx-auto">Get hired by global companies partnering with Netfie.</p>
        </div>
        
        <div class="space-y-4">
            <?php foreach ($jobs as $job): ?>
                <div class="bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-800 p-6 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-6 hover:shadow-lg transition-all">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-indigo-600/10 text-indigo-400 rounded-xl flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($job['title']) ?></h3>
                            <p class="text-sm text-gray-400"><?= htmlspecialchars($job['company_name']) ?> &bull; <?= htmlspecialchars($job['location']) ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6">
                        <span class="text-sm font-semibold text-emerald-400"><?= htmlspecialchars($job['salary']) ?></span>
                        <a href="/jobs/<?= $job['id'] ?>" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition-colors">Apply Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Courses Showcase -->
<?php if (($settings['toggle_courses'] ?? '1') == '1' && !empty($courses)): ?>
<section class="py-20 bg-gray-50 dark:bg-darkBg px-6">
    <div class="max-w-7xl mx-auto space-y-12">
        <div class="text-center space-y-4">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">LMS Academy Courses</h2>
            <p class="text-gray-500 max-w-lg mx-auto">Enhance your professional skills and receive verified, dynamic certificates.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <?php foreach ($courses as $course): ?>
                <div class="bg-white dark:bg-[#111827] rounded-3xl p-5 border border-gray-100 dark:border-gray-800 flex flex-col justify-between hover:shadow-xl transition-all">
                    <div class="space-y-4">
                        <div class="w-full h-40 bg-gray-900 rounded-2xl flex items-center justify-center text-indigo-500/20 border border-gray-800">
                            <i class="fa-solid fa-graduation-cap text-4xl text-indigo-400"></i>
                        </div>
                        <span class="bg-indigo-500/10 text-indigo-400 text-xs px-2.5 py-1 rounded-full font-semibold uppercase tracking-wider"><?= htmlspecialchars($course['category']) ?></span>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-2"><?= htmlspecialchars($course['title']) ?></h3>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-800/60 flex items-center justify-between">
                        <span class="font-extrabold text-indigo-400"><?= $course['price'] == 0 ? 'Free' : '$' . number_format($course['price'], 2) ?></span>
                        <a href="/courses/<?= $course['id'] ?>" class="text-sm font-semibold text-gray-400 hover:text-white">Learn More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Contact Section -->
<section class="py-20 bg-white dark:bg-[#111827] px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Get In Touch</h2>
            <p class="text-gray-500 dark:text-gray-400 leading-relaxed">Have questions about task approvals, payments, or course certificates? Reach out to our technical support team immediately.</p>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 text-sm">
                    <i class="fa-solid fa-envelope text-indigo-400 w-5 text-center"></i>
                    <span>support@netfie.com</span>
                </div>
                <div class="flex items-center space-x-3 text-sm">
                    <i class="fa-solid fa-phone text-indigo-400 w-5 text-center"></i>
                    <span>+1 (555) 019-2834</span>
                </div>
            </div>
        </div>
        
        <form class="space-y-4 bg-gray-50 dark:bg-gray-900/60 p-6 md:p-8 rounded-3xl border border-gray-100 dark:border-gray-800">
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Your Name</label>
                <input type="text" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" placeholder="Jane Doe" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Email Address</label>
                <input type="email" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" placeholder="jane@example.com" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Your Message</label>
                <textarea rows="4" class="w-full bg-[#1f2937] border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" placeholder="Type your message..." required></textarea>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl shadow-lg transition-colors">Send Message</button>
        </form>
    </div>
</section>
