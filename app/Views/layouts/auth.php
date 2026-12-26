<?php
$b = $branding ?? branding();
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
    <title><?= e($title ?? 'Panel Login') ?> — <?= e($b['agency_name']) ?></title>
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="font-sans text-[#f7f4ec] antialiased bg-[#070709] relative overflow-x-hidden w-full min-h-screen">
    <!-- Full Screen Dynamic Background — Midnight Black & Champagne Gold -->
    <div class="fixed inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="absolute inset-0 bg-[#070709]"></div>
        <div class="absolute top-[16%] left-[16%] w-[340px] h-[340px] bg-[#d4af37]/30 rounded-full mix-blend-screen filter blur-[95px] float-particle-1"></div>
        <div class="absolute bottom-[16%] right-[16%] w-[400px] h-[400px] bg-[#9a7014]/35 rounded-full mix-blend-screen filter blur-[115px] float-particle-2"></div>
        <div class="absolute top-[48%] left-[55%] w-[260px] h-[260px] bg-[#f3d98b]/20 rounded-full mix-blend-screen filter blur-[85px] float-particle-3"></div>
    </div>

    <div class="min-h-screen flex relative z-10">
        <!-- Left Side: Brand Visual -->
        <div class="hidden lg:flex lg:w-1/2 items-center justify-center px-12">
            <div class="text-center max-w-xl">
                <?php if (!empty($b['logo_url'])): ?>
                    <img src="<?= e($b['logo_url']) ?>" alt="Logo" class="w-auto h-28 mx-auto drop-shadow-2xl mb-8 rounded-2xl object-contain">
                <?php else: ?>
                    <div class="w-24 h-24 mx-auto mb-8 rounded-3xl brand-gradient flex items-center justify-center shadow-2xl shadow-[#d4af37]/25">
                        <svg class="w-12 h-12 text-[#0b0904]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm11 0a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1h-5a1 1 0 01-1-1V4zM3 15a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H4a1 1 0 01-1-1v-5zm11 0h2v2h-2v-2zm4 0h2v2h-2v-2zm-2 2h2v2h-2v-2zm2 2h2v2h-2v-2zm-4 0h2v2h-2v-2z"/>
                        </svg>
                    </div>
                <?php endif; ?>
                <h1 class="text-5xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-[#fff6d6] via-[#d4af37] to-[#b8891f] mb-6 drop-shadow-sm">
                    <?= e($b['agency_name']) ?>
                </h1>
                <p class="text-xl text-[#e5dcc4]/85 leading-relaxed font-light mb-8">
                    <?= e($b['tagline']) ?>
                </p>
                <div class="flex flex-wrap justify-center gap-2 text-xs text-[#ecdba5]">
                    <span class="px-3 py-1.5 rounded-full bg-[#d4af37]/10 border border-[#d4af37]/25">AI Reviews QR</span>
                    <span class="px-3 py-1.5 rounded-full bg-[#d4af37]/10 border border-[#d4af37]/25">Website Builder</span>
                    <span class="px-3 py-1.5 rounded-full bg-[#d4af37]/10 border border-[#d4af37]/25">Digital V-Card</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Glassmorphic Auth Card -->
        <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 lg:px-16 xl:px-24 py-10">
            <div class="mx-auto w-full max-w-md relative">
                <div class="backdrop-blur-xl bg-white/10 border border-white/20 shadow-[0_8px_32px_0_rgba(0,0,0,0.45)] rounded-3xl p-8 sm:p-10 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="lg:hidden text-center mb-6">
                            <a href="/" class="inline-flex items-center gap-2">
                                <span class="w-10 h-10 rounded-xl brand-gradient flex items-center justify-center font-black text-white">V</span>
                                <span class="text-xl font-bold text-white"><?= e($b['agency_name']) ?></span>
                            </a>
                        </div>

                        <?php if ($flashErr): ?>
                            <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/20 border border-rose-400/30 text-rose-200 text-sm"><?= e($flashErr) ?></div>
                        <?php endif; ?>
                        <?php if ($flashOk): ?>
                            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-sm"><?= e($flashOk) ?></div>
                        <?php endif; ?>

                        <?= $content ?>
                    </div>
                </div>
                <p class="text-center text-xs text-zinc-500 mt-6">
                    <a href="/" class="hover:text-zinc-300 transition">← Back to <?= e($b['agency_name']) ?> Homepage</a>
                </p>
            </div>
        </div>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
