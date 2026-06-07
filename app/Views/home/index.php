<?php
$heroTitle = $home['hero_title'] ?? 'Build Your Self-Made Success Story';
$heroDesc = $home['hero_desc'] ?? 'Join premium campaigns, complete simple tasks, refer your network and generate multiple streams of automated income.';
$heroCta = $home['hero_cta_text'] ?? 'Start Earning Now';
$aboutTitle = $home['about_title'] ?? 'Who We Are & What We Do';
$aboutDesc = $home['about_desc'] ?? 'We are the leading gig-economy gateway connecting brands with thousands of remote task contributors globally.';
$aboutMission = $home['about_mission'] ?? 'Empower anyone, anywhere to earn their financial freedom.';
$aboutVision = $home['about_vision'] ?? 'Create the absolute best social referral and learning ecosystem.';

$projects = [
    ['icon' => 'fa-chart-simple', 'title' => 'Social Marketing Campaign', 'tone' => 'bg-sky-100 text-sky-500', 'tag' => 'New'],
    ['icon' => 'fa-file-invoice-dollar', 'title' => 'CPA Conversion Workflow', 'tone' => 'bg-amber-100 text-amber-500', 'tag' => 'Hot'],
    ['icon' => 'fa-users-gear', 'title' => 'Referral Growth Mission', 'tone' => 'bg-emerald-100 text-emerald-600', 'tag' => 'Live'],
    ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Brand Survey Research', 'tone' => 'bg-pink-100 text-pink-500', 'tag' => 'Easy'],
    ['icon' => 'fa-calculator', 'title' => 'App Testing Package', 'tone' => 'bg-violet-100 text-violet-500', 'tag' => 'Pro'],
];

$jobs = [
    ['role' => 'Junior Data Moderator', 'type' => 'Remote', 'pay' => '$400/mo'],
    ['role' => 'Digital Marketing Assistant', 'type' => 'Hybrid', 'pay' => '$550/mo'],
    ['role' => 'Customer Success Trainee', 'type' => 'Remote', 'pay' => '$480/mo'],
    ['role' => 'Community Support Specialist', 'type' => 'Part-time', 'pay' => '$300/mo'],
];

$courses = [
    ['icon' => 'fa-laptop-code', 'title' => 'Freelance Starter Kit', 'tone' => 'bg-sky-100 text-sky-500'],
    ['icon' => 'fa-chart-column', 'title' => 'Digital Marketing Mastery', 'tone' => 'bg-amber-100 text-amber-500'],
    ['icon' => 'fa-palette', 'title' => 'Design for Beginners', 'tone' => 'bg-emerald-100 text-emerald-600'],
    ['icon' => 'fa-store', 'title' => 'E-Commerce Basics', 'tone' => 'bg-fuchsia-100 text-fuchsia-500'],
];
?>

<style>
    .sms-section { padding: 86px 0; }
    .sms-wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }
    .sms-kicker { color: #d9a617; font-size: 12px; font-weight: 800; text-transform: uppercase; }
    .sms-title { font-family: 'Playfair Display', serif; color: #07172f; font-weight: 800; line-height: .95; }
    .sms-card { background: #fff; border: 1px solid #e9edf3; border-radius: 8px; box-shadow: 0 16px 42px rgba(7, 23, 47, .06); }
    .sms-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 999px; padding: 12px 20px; font-size: 13px; font-weight: 800; }
    .sms-btn-dark { color: #fff; background: #07172f; box-shadow: 0 12px 26px rgba(7, 23, 47, .22); }
    .sms-btn-light { color: #07172f; background: #fff; border: 1px solid #dbe2ea; }
    .sms-line { height: 1px; background: linear-gradient(90deg, transparent, #e3e8f0, transparent); }
</style>

<section class="relative overflow-hidden bg-white">
    <div class="sms-wrap grid gap-12 py-16 md:grid-cols-[1fr_.9fr] md:items-center md:py-24">
        <div>
            <div class="sms-kicker mb-5 inline-flex rounded-full bg-[#fff6d8] px-4 py-2">Financial Freedom Platform</div>
            <h1 class="sms-title text-[54px] sm:text-[72px] md:text-[76px]">
                <?= htmlspecialchars(str_replace('Self-Made', 'Self-Made', $heroTitle)) ?>
            </h1>
            <p class="mt-6 max-w-xl text-[15px] leading-7 text-slate-500"><?= htmlspecialchars($heroDesc) ?></p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?= $basePath ?>/register" class="sms-btn sms-btn-dark"><?= htmlspecialchars($heroCta) ?></a>
                <a href="#projects" class="sms-btn sms-btn-light"><i class="fa-regular fa-circle-play"></i> View Projects</a>
            </div>
            <div class="mt-10 grid max-w-md grid-cols-3 gap-6">
                <div><div class="text-2xl font-extrabold">1k</div><p class="text-xs text-slate-500">Active users</p></div>
                <div><div class="text-2xl font-extrabold">30+</div><p class="text-xs text-slate-500">Live projects</p></div>
                <div><div class="text-2xl font-extrabold">11k</div><p class="text-xs text-slate-500">Paid tasks</p></div>
            </div>
        </div>
        <div class="relative min-h-[430px]">
            <div class="absolute right-2 top-10 w-[310px] rounded-xl bg-[#07172f] p-7 text-white shadow-2xl md:right-10">
                <div class="text-[11px] font-bold uppercase text-[#d9a617]">Your profile preview</div>
                <h3 class="mt-4 font-display text-2xl font-bold leading-tight">Your Earnings & Personal Freedom.</h3>
                <div class="mt-7 space-y-4">
                    <div class="rounded-lg bg-white/8 p-4">
                        <div class="flex items-center gap-3"><span class="h-9 w-9 rounded-full bg-[#d9a617] grid place-items-center"><i class="fa-solid fa-wallet text-[#07172f]"></i></span><div><p class="text-xs text-slate-300">Today earned</p><p class="font-bold">$48.90</p></div></div>
                    </div>
                    <div class="rounded-lg bg-white/8 p-4">
                        <div class="flex items-center gap-3"><span class="h-9 w-9 rounded-full bg-white grid place-items-center"><i class="fa-solid fa-chart-line text-[#07172f]"></i></span><div><p class="text-xs text-slate-300">Growth rate</p><p class="font-bold">+28%</p></div></div>
                    </div>
                </div>
                <div class="mt-7 h-2 rounded-full bg-white/10"><div class="h-2 w-3/4 rounded-full bg-[#d9a617]"></div></div>
            </div>
            <div class="absolute right-0 top-24 rounded-lg bg-[#f1fff7] p-4 shadow-xl">
                <p class="text-xs font-bold text-slate-500">Affiliate bonus</p>
                <p class="text-xl font-extrabold text-emerald-600">+$120</p>
            </div>
            <div class="absolute bottom-16 left-6 rounded-lg bg-white p-4 shadow-xl">
                <p class="text-xs font-bold text-slate-500">Task completed</p>
                <p class="text-xl font-extrabold text-[#07172f]">98%</p>
            </div>
        </div>
    </div>
    <div class="bg-[#07172f] py-3 text-white">
        <div class="sms-wrap flex flex-wrap justify-between gap-4 text-[11px] font-bold uppercase tracking-wide">
            <span><i class="fa-solid fa-star text-[#d9a617]"></i> Smart Campaigns</span>
            <span><i class="fa-solid fa-star text-[#d9a617]"></i> Daily Rewards</span>
            <span><i class="fa-solid fa-star text-[#d9a617]"></i> Online Courses</span>
            <span><i class="fa-solid fa-star text-[#d9a617]"></i> Affiliate Income</span>
            <span><i class="fa-solid fa-star text-[#d9a617]"></i> Secure Wallet</span>
        </div>
    </div>
</section>

<section class="sms-section bg-[#f7f8fb]">
    <div class="sms-wrap grid gap-14 md:grid-cols-[.95fr_1.05fr] md:items-center">
        <div class="relative">
            <div class="h-[360px] max-w-[460px] rounded-lg bg-[#07172f] p-10 text-white shadow-2xl">
                <div class="mt-24 text-[96px] font-display font-bold text-white/5">SMS</div>
                <div class="-mt-16 text-center">
                    <p class="font-display text-2xl font-bold">Self Made</p>
                    <p class="text-[#d9a617]">Society</p>
                </div>
            </div>
            <div class="absolute bottom-8 right-8 rounded-lg bg-white p-5 shadow-xl">
                <p class="text-3xl font-extrabold text-[#d9a617]">98%</p>
                <p class="text-xs text-slate-500">Success rate</p>
            </div>
        </div>
        <div>
            <p class="sms-kicker">About us</p>
            <h2 class="sms-title mt-3 text-4xl md:text-5xl"><?= htmlspecialchars($aboutTitle) ?></h2>
            <p class="mt-6 leading-7 text-slate-500"><?= htmlspecialchars($aboutDesc) ?></p>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="sms-card p-5"><h3 class="font-bold">Our Mission</h3><p class="mt-2 text-sm leading-6 text-slate-500"><?= htmlspecialchars($aboutMission) ?></p></div>
                <div class="sms-card p-5"><h3 class="font-bold">Our Vision</h3><p class="mt-2 text-sm leading-6 text-slate-500"><?= htmlspecialchars($aboutVision) ?></p></div>
                <div class="sms-card p-5"><h3 class="font-bold">Smart Earnings</h3><p class="mt-2 text-sm leading-6 text-slate-500">Task-based projects with fast verification and clear payouts.</p></div>
                <div class="sms-card p-5"><h3 class="font-bold">Career Growth</h3><p class="mt-2 text-sm leading-6 text-slate-500">Courses, placements, and community support in one place.</p></div>
            </div>
        </div>
    </div>
</section>

<section id="projects" class="sms-section bg-white">
    <div class="sms-wrap">
        <div class="mx-auto max-w-xl text-center">
            <p class="sms-kicker">Featured work</p>
            <h2 class="sms-title mt-3 text-4xl md:text-5xl">Our Projects</h2>
            <p class="mt-4 text-sm leading-6 text-slate-500">Choose simple campaign tasks, submit proof, and build a repeatable earning flow.</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <?php foreach ($projects as $index => $project): ?>
                <article class="sms-card overflow-hidden <?= $index === 5 ? 'bg-[#07172f] text-white' : '' ?>">
                    <div class="<?= $project['tone'] ?> h-28 grid place-items-center text-3xl"><i class="fa-solid <?= $project['icon'] ?>"></i></div>
                    <div class="p-6">
                        <div class="mb-4 flex justify-end"><span class="rounded-full bg-white px-3 py-1 text-[10px] font-bold text-slate-500 shadow-sm"><?= htmlspecialchars($project['tag']) ?></span></div>
                        <h3 class="font-bold"><?= htmlspecialchars($project['title']) ?></h3>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Complete a guided assignment and receive approval after proof review.</p>
                        <div class="mt-6 flex items-center justify-between text-xs font-bold">
                            <a href="<?= $basePath ?>/projects">View Details</a>
                            <span class="h-8 w-8 rounded-full bg-[#07172f] text-white grid place-items-center"><i class="fa-solid fa-arrow-right text-xs"></i></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
            <article class="sms-card overflow-hidden bg-[#07172f] text-white">
                <div class="h-28 grid place-items-center text-3xl text-[#d9a617]"><i class="fa-solid fa-bolt"></i></div>
                <div class="p-6">
                    <span class="rounded-full bg-[#d9a617] px-3 py-1 text-[10px] font-bold text-[#07172f]">Premium</span>
                    <h3 class="mt-5 font-bold">VIP Promo Projects</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-300">Higher value campaigns for verified and active members.</p>
                    <div class="mt-6 flex items-center justify-between text-xs font-bold">
                        <a href="<?= $basePath ?>/projects">View Details</a>
                        <span class="h-8 w-8 rounded-full bg-[#d9a617] text-[#07172f] grid place-items-center"><i class="fa-solid fa-arrow-right text-xs"></i></span>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="sms-section bg-[#f7f8fb]">
    <div class="sms-wrap">
        <div class="mx-auto max-w-xl text-center">
            <p class="sms-kicker">Career area</p>
            <h2 class="sms-title mt-3 text-4xl md:text-5xl">Job Placement</h2>
            <p class="mt-4 text-sm leading-6 text-slate-500">Apply for remote-friendly openings after building your profile and skills.</p>
        </div>
        <div class="mx-auto mt-10 max-w-4xl space-y-4">
            <?php foreach ($jobs as $job): ?>
                <div class="sms-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <span class="h-11 w-11 rounded-lg bg-[#fff6d8] text-[#d9a617] grid place-items-center"><i class="fa-solid fa-briefcase"></i></span>
                        <div><h3 class="font-bold"><?= htmlspecialchars($job['role']) ?></h3><p class="text-xs text-slate-500">Self Made Society partner network</p></div>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-bold">
                        <span><?= htmlspecialchars($job['type']) ?></span>
                        <span><?= htmlspecialchars($job['pay']) ?></span>
                        <a href="<?= $basePath ?>/jobs" class="rounded-full bg-[#07172f] px-5 py-2 text-white">Apply Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-9 text-center"><a href="<?= $basePath ?>/jobs" class="sms-btn sms-btn-dark">View All Jobs</a></div>
    </div>
</section>

<section id="courses" class="sms-section bg-white">
    <div class="sms-wrap">
        <div class="mx-auto max-w-xl text-center">
            <p class="sms-kicker">Skill builder</p>
            <h2 class="sms-title mt-3 text-4xl md:text-5xl">Online Courses</h2>
            <p class="mt-4 text-sm leading-6 text-slate-500">Learn practical skills that support campaign work, freelancing, and online business.</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-4">
            <?php foreach ($courses as $course): ?>
                <article class="sms-card overflow-hidden">
                    <div class="<?= $course['tone'] ?> h-24 grid place-items-center text-3xl"><i class="fa-solid <?= $course['icon'] ?>"></i></div>
                    <div class="p-5">
                        <h3 class="font-bold"><?= htmlspecialchars($course['title']) ?></h3>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Short lessons, guided tasks, and a beginner-friendly path.</p>
                        <div class="mt-5 flex items-center justify-between text-xs font-bold"><span>12 lessons</span><a class="rounded-full border border-[#d9a617] px-3 py-1 text-[#d9a617]" href="<?= $basePath ?>/courses">Enroll</a></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="affiliate" class="sms-section bg-[#07172f] text-white">
    <div class="sms-wrap">
        <div class="mx-auto max-w-2xl text-center">
            <p class="sms-kicker">Earn more</p>
            <h2 class="font-display mt-3 text-4xl font-extrabold md:text-5xl">Affiliate Program</h2>
            <p class="mt-4 text-sm leading-6 text-slate-300">Invite members, grow your team, and unlock structured commissions across multiple levels.</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-[1.1fr_1fr]">
            <div class="rounded-lg border border-white/10 bg-white/5 p-7">
                <div class="rounded-lg bg-[#d9a617] p-5 text-[#07172f]"><span class="text-4xl font-extrabold">50%</span><span class="ml-3 text-sm font-bold">Direct commission</span></div>
                <div class="mt-7 space-y-5">
                    <?php foreach ([85, 70, 55, 38, 26] as $i => $width): ?>
                        <div>
                            <div class="mb-2 flex justify-between text-xs font-bold"><span>Level <?= $i + 1 ?> commission</span><span><?= [50, 20, 12, 8, 5][$i] ?>%</span></div>
                            <div class="h-2 rounded-full bg-white/10"><div class="h-2 rounded-full bg-[#d9a617]" style="width: <?= $width ?>%"></div></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <?php foreach ([['fa-user-plus','Shared Links'],['fa-coins','Recurring Payout'],['fa-chart-line','Real Time Tracking'],['fa-trophy','Royalty Rewards'],['fa-globe','Global Network'],['fa-heart','Support Team']] as $item): ?>
                    <div class="rounded-lg border border-white/10 bg-white/5 p-5"><i class="fa-solid <?= $item[0] ?> text-[#d9a617]"></i><h3 class="mt-4 font-bold"><?= $item[1] ?></h3><p class="mt-2 text-sm leading-6 text-slate-300">Simple tools to grow faster with your community.</p></div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="mt-10 text-center"><a href="<?= $basePath ?>/register" class="sms-btn bg-[#d9a617] text-[#07172f]">Start Affiliate Program</a></div>
    </div>
</section>

<section class="sms-section bg-[#f7f8fb]">
    <div class="sms-wrap">
        <div class="mx-auto max-w-xl text-center">
            <p class="sms-kicker">Testimonials</p>
            <h2 class="sms-title mt-3 text-4xl md:text-5xl">What Our Members Say</h2>
            <p class="mt-4 text-sm leading-6 text-slate-500">Real stories from members building new digital income habits.</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <?php foreach (['The projects are clear and payments are easy to track.', 'The course section helped me start with confidence.', 'The affiliate program gave my team a real structure.'] as $i => $quote): ?>
                <div class="sms-card p-6">
                    <div class="text-[#d9a617] text-xs"><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i></div>
                    <p class="mt-5 text-sm leading-6 text-slate-600"><?= htmlspecialchars($quote) ?></p>
                    <div class="mt-6 flex items-center gap-3"><span class="h-9 w-9 rounded-full bg-[#07172f] text-white grid place-items-center text-xs"><?= chr(65 + $i) ?></span><div><p class="text-sm font-bold">Member <?= $i + 1 ?></p><p class="text-xs text-slate-500">Verified earner</p></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="contact" class="sms-section bg-white">
    <div class="sms-wrap">
        <div class="mx-auto max-w-xl text-center">
            <p class="sms-kicker">Need help?</p>
            <h2 class="sms-title mt-3 text-4xl md:text-5xl">Contact Us</h2>
            <p class="mt-4 text-sm leading-6 text-slate-500">Reach our support team for campaign, course, wallet, or affiliate questions.</p>
        </div>
        <div class="mt-12 grid gap-8 md:grid-cols-[.9fr_1.1fr]">
            <div>
                <h3 class="text-2xl font-extrabold">We are always here for you</h3>
                <p class="mt-4 text-sm leading-7 text-slate-500">Send a message and our team will help you choose the right path inside the platform.</p>
                <div class="mt-7 space-y-3">
                    <div class="sms-card p-4 text-sm"><i class="fa-solid fa-location-dot mr-3 text-[#d9a617]"></i> Dhaka, Bangladesh</div>
                    <div class="sms-card p-4 text-sm"><i class="fa-solid fa-envelope mr-3 text-[#d9a617]"></i> support@selfmadesociety.com</div>
                    <div class="sms-card p-4 text-sm"><i class="fa-solid fa-phone mr-3 text-[#d9a617]"></i> +880 1700 000 000</div>
                </div>
            </div>
            <form class="sms-card p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <input class="rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#d9a617]" placeholder="Your name">
                    <input class="rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#d9a617]" placeholder="Your email">
                </div>
                <input class="mt-4 w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#d9a617]" placeholder="Subject">
                <select class="mt-4 w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#d9a617]"><option>General inquiry</option><option>Campaign support</option><option>Wallet support</option></select>
                <textarea class="mt-4 h-32 w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#d9a617]" placeholder="Message"></textarea>
                <button type="button" class="sms-btn sms-btn-dark mt-4 w-full">Send Message</button>
            </form>
        </div>
    </div>
</section>
