<?php
$b = $branding ?? branding();
$u = $authUser ?? \App\Core\Auth::user();
$isAdmin = \App\Core\Auth::isAdmin();
$pRgb = hex_to_rgb_string($b['primary_color']);
$sRgb = hex_to_rgb_string($b['secondary_color']);
$flashErr = flash('error');
$flashOk = flash('success');
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Workspace Panel') ?> — <?= e($b['agency_name']) ?></title>
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        :root {
            --primary: <?= e($b['primary_color']) ?>;
            --primary-rgb: <?= e($pRgb) ?>;
            --secondary: <?= e($b['secondary_color']) ?>;
            --secondary-rgb: <?= e($sRgb) ?>;
        }
    </style>
</head>
<body class="bg-[#070709] text-[#f7f4ec] antialiased min-h-screen overflow-x-hidden">
    <!-- Subtle Champagne Ambient Orbs -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden no-print">
        <div class="absolute -top-40 left-[10%] w-[500px] h-[500px] rounded-full blur-[140px] opacity-[0.13]" style="background: var(--primary);"></div>
        <div class="absolute bottom-0 right-0 w-[520px] h-[520px] rounded-full blur-[150px] opacity-[0.11]" style="background: var(--secondary);"></div>
    </div>

    <div class="relative z-10 flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="document.getElementById('sidebar').classList.add('-translate-x-full');this.classList.add('hidden')" class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="no-print fixed lg:sticky top-0 left-0 z-40 h-screen w-64 shrink-0 bg-[#0b0a08]/95 backdrop-blur-2xl border-r border-[#d4af37]/15 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <div class="px-5 py-5 border-b border-white/10 flex items-center gap-3">
                <?php if (!empty($b['logo_url'])): ?>
                    <img src="<?= e($b['logo_url']) ?>" alt="Logo" class="w-9 h-9 rounded-xl object-cover">
                <?php else: ?>
                    <div class="w-9 h-9 rounded-xl brand-gradient flex items-center justify-center font-black text-white shadow-lg shadow-sky-500/20">
                        <?= e(strtoupper(substr($b['agency_name'], 0, 1))) ?>
                    </div>
                <?php endif; ?>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-white truncate"><?= e($b['agency_name']) ?></div>
                    <div class="text-[11px] text-zinc-400 truncate"><?= $isAdmin ? 'Agency Admin Panel' : 'Business Workspace' ?></div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
                <div>
                    <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-zinc-500">Overview</div>
                    <a href="/panel/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= active_nav('/panel/dashboard') ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-zinc-500">SaaS Products</div>
                    <div class="space-y-1">
                        <a href="/panel/reviews" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= active_nav('/panel/reviews') ?>">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            <span>AI Reviews & QR</span>
                        </a>

                        <a href="/panel/websites/templates" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= str_starts_with(\App\Core\Request::path(), '/panel/websites/templates') ? 'bg-white/10 text-white border-white/15' : 'text-zinc-400 hover:text-white hover:bg-white/5 border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                            <span>Templates Gallery</span>
                        </a>
                        <a href="/panel/websites" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= str_starts_with(\App\Core\Request::path(), '/panel/websites') && !str_starts_with(\App\Core\Request::path(), '/panel/websites/templates') ? 'bg-white/10 text-white border-white/15' : 'text-zinc-400 hover:text-white hover:bg-white/5 border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            <span>My Websites</span>
                        </a>

                        <a href="/panel/vcards" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= active_nav('/panel/vcards') ?>">
                            <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                            <span>Digital V-Card</span>
                        </a>
                    </div>
                </div>

                <?php if ($isAdmin): ?>
                <div>
                    <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-zinc-500">Agency Admin</div>
                    <div class="space-y-1">
                        <a href="/panel/qr-inventory" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= active_nav('/panel/qr-inventory') ?>">
                            <svg class="w-4 h-4 shrink-0 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm11 0a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1h-5a1 1 0 01-1-1V4zM3 15a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H4a1 1 0 01-1-1v-5zm11 0h2v2h-2v-2zm4 0h2v2h-2v-2zm-2 2h2v2h-2v-2zm2 2h2v2h-2v-2zm-4 0h2v2h-2v-2z"/></svg>
                            <span>QR Inventory (50)</span>
                        </a>
                        <a href="/panel/clients" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= active_nav('/panel/clients') ?>">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Clients</span>
                        </a>
                        <a href="/panel/settings" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border transition <?= active_nav('/panel/settings') ?>">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Branding & AI Keys</span>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </nav>

            <!-- User footer -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center font-bold text-sm text-sky-300">
                        <?= e(strtoupper(substr($u['name'] ?? 'U', 0, 1))) ?>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-semibold text-white truncate"><?= e($u['name'] ?? '') ?></div>
                        <div class="text-[11px] text-zinc-400 truncate"><?= e($u['email'] ?? '') ?></div>
                    </div>
                </div>
                <form action="/panel/logout" method="POST">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="w-full px-3 py-2 rounded-xl bg-white/5 hover:bg-rose-500/20 border border-white/10 hover:border-rose-400/30 text-xs font-medium text-zinc-300 hover:text-rose-200 transition">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="no-print sticky top-0 z-20 h-16 px-4 sm:px-8 border-b border-white/10 bg-[#05050a]/75 backdrop-blur-xl flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="document.getElementById('sidebar').classList.remove('-translate-x-full');document.getElementById('sidebar-backdrop').classList.remove('hidden')" class="lg:hidden p-2 rounded-lg bg-white/5 border border-white/10">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h2 class="text-base sm:text-lg font-bold text-white truncate"><?= e($pageTitle ?? 'Workspace') ?></h2>
                </div>
                <div class="flex items-center gap-3">
                    <?php
                    $hdrAi = \App\Core\AIService::connectionStatus();
                    $hdrClass = match ($hdrAi['status']) {
                        'connected' => 'bg-emerald-500/15 border-emerald-400/25 text-emerald-300',
                        'error' => 'bg-rose-500/15 border-rose-400/25 text-rose-300',
                        default => 'bg-amber-500/15 border-amber-400/25 text-amber-300',
                    };
                    $hdrDot = match ($hdrAi['status']) {
                        'connected' => 'bg-emerald-400 animate-pulse',
                        'error' => 'bg-rose-400',
                        default => 'bg-amber-400',
                    };
                    ?>
                    <a href="<?= $isAdmin ? '/panel/settings#ai-settings' : '#' ?>" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium transition hover:opacity-90 <?= $hdrClass ?>" title="<?= e($hdrAi['message']) ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?= $hdrDot ?>"></span>
                        <?= e(strtoupper($hdrAi['provider'])) ?>: <?= e($hdrAi['label']) ?>
                    </a>
                    <a href="/" target="_blank" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-xs text-zinc-300 transition">View Site ↗</a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                <?php if ($flashErr): ?>
                    <div class="no-print mb-6 px-4 py-3 rounded-2xl bg-rose-500/15 border border-rose-400/30 text-rose-200 text-sm"><?= e($flashErr) ?></div>
                <?php endif; ?>
                <?php if ($flashOk): ?>
                    <div class="no-print mb-6 px-4 py-3 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-200 text-sm"><?= e($flashOk) ?></div>
                <?php endif; ?>

                <?= $content ?>
            </main>
        </div>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
