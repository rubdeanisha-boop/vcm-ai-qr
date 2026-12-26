<?php
$b = $branding ?? branding();
$pRgb = hex_to_rgb_string($b['primary_color']);
$sRgb = hex_to_rgb_string($b['secondary_color']);
?>
<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? $b['agency_name']) ?></title>
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>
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
<body class="bg-[#faf8f2] text-[#17130a] dark:bg-[#070709] dark:text-[#f7f4ec] antialiased min-h-screen overflow-x-hidden relative transition-colors duration-300">
    <!-- Animated Champagne Gold Mesh Orbs -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-32 -left-24 w-[520px] h-[520px] rounded-full blur-[120px] opacity-20 dark:opacity-[0.18] float-particle-1" style="background: var(--primary);"></div>
        <div class="absolute top-[35%] -right-28 w-[520px] h-[520px] rounded-full blur-[130px] opacity-15 dark:opacity-[0.16] float-particle-2" style="background: var(--secondary);"></div>
        <div class="absolute -bottom-32 left-[30%] w-[600px] h-[600px] rounded-full blur-[140px] opacity-10 float-particle-3" style="background: #f3d98b;"></div>
    </div>

    <div class="relative z-10">
        <?= $content ?>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
