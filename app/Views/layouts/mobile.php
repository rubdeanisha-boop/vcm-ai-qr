<?php
$b = $branding ?? branding();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title><?= e($title ?? $b['agency_name']) ?></title>
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="bg-[#070709] text-[#f7f4ec] antialiased min-h-screen relative">
    <?= $content ?>
    <div class="text-center py-6 text-[11px] text-zinc-600">
        Powered by <a href="/" class="text-zinc-400 hover:text-white font-semibold"><?= e($b['agency_name']) ?></a>
    </div>
    <script src="/assets/js/app.js"></script>
</body>
</html>
