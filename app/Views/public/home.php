<?php
$b = $branding ?? branding();
$products = [
    ['title' => 'AI Reviews & GMB QR', 'badge' => 'Most Popular', 'desc' => 'Smart QR stands that collect honest star ratings, auto-suggest tailored feedback, and craft 3 AI review drafts for Google.', 'link' => '/r/spice-garden-bistro', 'cta' => 'Try Live QR Demo', 'color' => 'from-amber-400 to-orange-500'],
    ['title' => 'Single-Page Website Builder', 'badge' => 'AI Copywriter', 'desc' => 'Launch mobile-optimized local business websites in minutes with built-in Gemini/OpenAI copy rewriting.', 'link' => '/s/spice-garden-bistro', 'cta' => 'View Sample Site', 'color' => 'from-sky-400 to-blue-600'],
    ['title' => 'Digital V-Card & NFC', 'badge' => '1-Tap Save', 'desc' => 'Shareable digital business cards with WhatsApp, social links, maps, QR code, and downloadable .vcf.', 'link' => '/c/rohan-sharma', 'cta' => 'Preview V-Card', 'color' => 'from-emerald-400 to-teal-600'],
];
?>
<!-- Header -->
<header class="sticky top-0 z-30 border-b border-slate-200/70 dark:border-white/10 bg-white/70 dark:bg-[#05050a]/75 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-18 py-3.5 flex items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-3">
            <?php if (!empty($b['logo_url'])): ?>
                <img src="<?= e($b['logo_url']) ?>" alt="Logo" class="h-9 w-9 rounded-xl object-cover">
            <?php else: ?>
                <div class="w-9 h-9 rounded-xl brand-gradient flex items-center justify-center font-black text-white shadow-lg shadow-sky-500/25">
                    <?= e(strtoupper(substr($b['agency_name'], 0, 1))) ?>
                </div>
            <?php endif; ?>
            <span class="font-extrabold text-lg tracking-tight"><?= e($b['agency_name']) ?></span>
        </a>
        <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600 dark:text-zinc-300">
            <a href="#products" class="hover:text-sky-500 transition">Products</a>
            <a href="#how-it-works" class="hover:text-sky-500 transition">How It Works</a>
            <a href="#contact" class="hover:text-sky-500 transition">Contact</a>
        </nav>
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleTheme()" class="p-2 rounded-xl border border-slate-200 dark:border-white/15 bg-white/60 dark:bg-white/5 hover:bg-white dark:hover:bg-white/10 transition text-sm" title="Toggle theme">
                🌓
            </button>
            <a href="/panel" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 dark:text-zinc-200 hover:bg-slate-200/60 dark:hover:bg-white/10 transition">Log in</a>
            <a href="/panel/register" class="px-4 py-2 rounded-xl text-sm font-semibold text-white brand-gradient shadow-lg shadow-sky-500/25 hover:opacity-90 transition">Get Started</a>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-20 pb-20 text-center">
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-500/10 border border-sky-500/25 text-sky-600 dark:text-sky-300 text-xs font-semibold mb-8">
        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
        All-in-One White-Label AI & QR Growth Suite
    </div>
    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight max-w-4xl mx-auto leading-[1.08] mb-6">
        Everything Your Business Needs to <span class="bg-gradient-to-r from-[#fff3c4] via-[#d4af37] to-[#b8891f] bg-clip-text text-transparent">Grow Online</span>
    </h1>
    <p class="text-lg sm:text-xl text-slate-600 dark:text-zinc-400 max-w-2xl mx-auto mb-10 leading-relaxed">
        <?= e($b['tagline']) ?> Power AI Google Reviews, Websites, and NFC V-Cards from one luxury agency panel.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-4 mb-16">
        <a href="/panel" class="px-8 py-4 rounded-2xl text-white font-bold brand-gradient shadow-xl shadow-sky-500/30 hover:scale-[1.02] transition">
            Launch Workspace Panel →
        </a>
        <a href="#products" class="px-8 py-4 rounded-2xl font-semibold glass hover:bg-white/10 transition">
            Explore 3 Live Demos
        </a>
    </div>

    <!-- Live Counters -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto">
        <div class="glass rounded-2xl p-5">
            <div class="text-3xl font-black bg-gradient-to-r from-sky-400 to-indigo-400 bg-clip-text text-transparent">3</div>
            <div class="text-xs text-slate-500 dark:text-zinc-400 mt-1 font-medium">Core SaaS Products</div>
        </div>
        <div class="glass rounded-2xl p-5">
            <div class="text-3xl font-black bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text text-transparent"><?= number_format((int) $stats['scans']) ?>+</div>
            <div class="text-xs text-slate-500 dark:text-zinc-400 mt-1 font-medium">Tracked QR Scans</div>
        </div>
        <div class="glass rounded-2xl p-5">
            <div class="text-3xl font-black bg-gradient-to-r from-emerald-400 to-teal-400 bg-clip-text text-transparent">AI Live</div>
            <div class="text-xs text-slate-500 dark:text-zinc-400 mt-1 font-medium">Gemini & OpenAI Ready</div>
        </div>
        <div class="glass rounded-2xl p-5">
            <div class="text-3xl font-black bg-gradient-to-r from-indigo-400 to-pink-400 bg-clip-text text-transparent">100%</div>
            <div class="text-xs text-slate-500 dark:text-zinc-400 mt-1 font-medium">White-Label Ready</div>
        </div>
    </div>
</section>

<!-- Products Grid -->
<section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="text-center mb-14">
        <h2 class="text-3xl sm:text-5xl font-black tracking-tight mb-4">Choose Your Products. Grow Your Business.</h2>
        <p class="text-slate-600 dark:text-zinc-400 max-w-2xl mx-auto">Every product below is live, database-backed, and immediately testable with realistic sample data.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($products as $p): ?>
        <div class="glass rounded-3xl p-7 flex flex-col justify-between group hover:-translate-y-1 transition-all duration-300">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br <?= e($p['color']) ?> shadow-lg flex items-center justify-center text-white font-black text-lg">
                        <?= e(substr($p['title'], 0, 1)) ?>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-white/10 border border-slate-200 dark:border-white/15"><?= e($p['badge']) ?></span>
                </div>
                <h3 class="text-xl font-bold mb-2"><?= e($p['title']) ?></h3>
                <p class="text-sm text-slate-600 dark:text-zinc-400 leading-relaxed mb-6"><?= e($p['desc']) ?></p>
            </div>
            <a href="<?= e($p['link']) ?>" target="_blank" class="inline-flex items-center gap-2 text-sm font-bold text-sky-500 group-hover:gap-3 transition-all">
                <?= e($p['cta']) ?> <span>→</span>
            </a>
        </div>
        <?php endforeach; ?>

        <!-- Agency Panel Card -->
        <div class="rounded-3xl p-7 flex flex-col justify-between brand-gradient text-white shadow-2xl shadow-indigo-500/20">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-white/20 mb-5">White-Label Core</span>
                <h3 class="text-2xl font-black mb-2">Agency Reseller Panel</h3>
                <p class="text-sm text-white/85 leading-relaxed mb-6">
                    Manage unlimited clients, custom pricing plans, white-label logos/colors, and connect your own Gemini or OpenAI API keys.
                </p>
            </div>
            <a href="/panel" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white text-slate-900 font-bold text-sm hover:bg-white/90 transition">
                Open Admin Panel →
            </a>
        </div>
    </div>
</section>

<!-- How It Works -->
<section id="how-it-works" class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="glass rounded-3xl p-8 sm:p-12">
        <h2 class="text-3xl font-black text-center mb-10">Built for Growth. Designed for Scale.</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-12 h-12 rounded-2xl brand-gradient text-white font-black flex items-center justify-center mx-auto mb-4">1</div>
                <h3 class="font-bold text-lg mb-2">Brand Your Workspace</h3>
                <p class="text-sm text-slate-600 dark:text-zinc-400">Set your agency name, logo, colors, custom domain, and live Gemini or OpenAI API key in seconds.</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 rounded-2xl brand-gradient text-white font-black flex items-center justify-center mx-auto mb-4">2</div>
                <h3 class="font-bold text-lg mb-2">Print & Share Smart QR Codes</h3>
                <p class="text-sm text-slate-600 dark:text-zinc-400">Generate printable standee posters for Google reviews, NFC V-Cards, and digital loyalty stamp cards.</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 rounded-2xl brand-gradient text-white font-black flex items-center justify-center mx-auto mb-4">3</div>
                <h3 class="font-bold text-lg mb-2">Convert Scans Into Growth</h3>
                <p class="text-sm text-slate-600 dark:text-zinc-400">Track every QR scan, AI review generation, copy click, and Google review link click in real time.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="contact" class="border-t border-slate-200 dark:border-white/10 mt-16 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500 dark:text-zinc-400">
        <div>
            <div class="font-bold text-slate-900 dark:text-white"><?= e($b['agency_name']) ?></div>
            <div class="text-xs mt-1"><?= e($b['footer_text']) ?></div>
        </div>
        <div class="flex flex-wrap items-center gap-5 text-xs">
            <a href="mailto:<?= e($b['support_email']) ?>" class="hover:text-sky-500 transition"><?= e($b['support_email']) ?></a>
            <span><?= e($b['support_phone']) ?></span>
            <a href="/panel" class="font-semibold text-sky-500 hover:underline">Log In to Panel</a>
        </div>
    </div>
</footer>
