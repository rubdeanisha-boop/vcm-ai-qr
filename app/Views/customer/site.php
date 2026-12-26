<?php
$tpl = \App\Core\WebsiteTemplates::get((string) ($site['theme'] ?? 'obsidian-gold'));
$pages = $pages ?? \App\Core\WebsiteTemplates::pagesFor($tpl['key']);
$activePage = $activePage ?? 'home';
$siteBaseUrl = $siteBaseUrl ?? ('/s/' . rawurlencode((string) $site['slug']));
$pageUrl = fn(string $p) => $p === 'home' ? $siteBaseUrl : ($siteBaseUrl . '/' . $p);
$galleryImages = \App\Core\WebsiteTemplates::galleryImagesFor($tpl['key']);

$accent = $site['primary_color'] ?: $tpl['accent'];
$secondary = $tpl['secondary'];
$bg = $tpl['bg'];
$card = $tpl['card'];
$text = $tpl['text'];
$muted = $tpl['muted'];
$font = $tpl['font'];
$fontUrl = urlencode($font);
$radius = $tpl['radius'];
$tplLayout = $tpl['layout'];
$isLight = (bool) $tpl['is_light'];
$borderCol = $isLight ? 'rgba(15,23,42,0.10)' : 'rgba(255,255,255,0.10)';
$ctaTextColor = (in_array(strtolower($accent), ['#d4af37', '#e5b94c', '#eab308', '#f59e0b', '#a3e635', '#d4d4d8', '#38bdf8', '#fb923c', '#22c55e'], true)) ? '#0b0a08' : '#ffffff';
$heroImage = !empty($site['hero_image']) ? $site['hero_image'] : $tpl['image'];
$initial = strtoupper(mb_substr(trim($site['title']), 0, 1));
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pages[$activePage] ?? 'Home') ?> — <?= e($site['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=<?= $fontUrl ?>:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: <?= e($bg) ?>;
            color: <?= e($text) ?>;
            font-family: 'DM Sans', system-ui, sans-serif;
        }
        h1, h2, h3, h4, .tpl-display {
            font-family: '<?= e($font) ?>', 'DM Sans', system-ui, sans-serif;
        }
        .tpl-card {
            background: <?= e($card) ?>;
            border: 1px solid <?= $borderCol ?>;
            border-radius: <?= e($radius) ?>;
        }
        .tpl-btn {
            background: linear-gradient(135deg, <?= e($accent) ?>, <?= e($secondary) ?>);
            color: <?= $ctaTextColor ?>;
            border-radius: <?= e($radius) ?>;
        }
    </style>
</head>
<body class="min-h-screen antialiased overflow-x-hidden relative flex flex-col">

    <?php if ($tplLayout === 'glass-obsidian'): ?>
        <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
            <div class="absolute -top-32 left-[10%] w-[520px] h-[520px] rounded-full blur-[130px] opacity-25" style="background: <?= e($accent) ?>"></div>
            <div class="absolute bottom-0 right-0 w-[480px] h-[480px] rounded-full blur-[130px] opacity-20" style="background: <?= e($secondary) ?>"></div>
        </div>
    <?php elseif ($tplLayout === 'diagonal-accent'): ?>
        <div class="fixed inset-x-0 top-0 h-[440px] pointer-events-none z-0 opacity-15" style="background: linear-gradient(135deg, <?= e($accent) ?> 0%, transparent 65%); clip-path: polygon(0 0, 100% 0, 100% 72%, 0 100%);"></div>
    <?php endif; ?>

    <div class="relative z-10 flex-1 flex flex-col">
        <!-- Multi-Page Header Navigation -->
        <header class="sticky top-0 z-30 backdrop-blur-xl" style="background: <?= $isLight ? 'rgba(255,255,255,0.88)' : 'rgba(8,8,12,0.80)' ?>; border-bottom: 1px solid <?= $borderCol ?>;">
            <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between gap-4">
                <a href="<?= e($pageUrl('home')) ?>" class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 flex items-center justify-center font-extrabold text-sm shrink-0 tpl-btn"><?= e($initial) ?></span>
                    <span class="tpl-display font-bold text-base sm:text-lg truncate"><?= e($site['title']) ?></span>
                </a>
                <nav class="hidden md:flex items-center gap-1 text-xs font-semibold">
                    <?php foreach ($pages as $pKey => $pLabel):
                        $isAct = $pKey === $activePage;
                    ?>
                        <a href="<?= e($pageUrl($pKey)) ?>" class="px-3.5 py-2 rounded-full transition" style="<?= $isAct ? 'background:' . e($accent) . '22;color:' . e($accent) . ';' : 'color:' . e($muted) . ';' ?>">
                            <?= e($pLabel) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <a href="<?= e($pageUrl('contact')) ?>" class="px-4 py-2 text-xs sm:text-sm font-bold shadow-lg tpl-btn whitespace-nowrap">
                    <?= e($site['cta_text'] ?: 'Book Now') ?>
                </a>
            </div>
            <!-- Mobile Horizontal Page Nav -->
            <div class="md:hidden px-4 pb-2.5 flex gap-1.5 overflow-x-auto">
                <?php foreach ($pages as $pKey => $pLabel):
                    $isAct = $pKey === $activePage;
                ?>
                    <a href="<?= e($pageUrl($pKey)) ?>" class="px-3 py-1 rounded-full text-[11px] font-semibold whitespace-nowrap border" style="<?= $isAct ? 'background:' . e($accent) . ';color:' . $ctaTextColor . ';border-color:transparent;' : 'border-color:' . $borderCol . ';color:' . e($muted) . ';' ?>">
                        <?= e($pLabel) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </header>

        <main class="flex-1">
        <?php if ($activePage === 'about'): ?>
            <!-- DEDICATED ABOUT PAGE -->
            <section class="max-w-5xl mx-auto px-5 py-16 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>;">About Us</span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Our Story &amp; Mission</h1>
                    <p class="text-base leading-relaxed" style="color: <?= e($muted) ?>"><?= e($site['about_text']) ?></p>
                </div>
                <div class="tpl-card overflow-hidden shadow-2xl">
                    <img src="<?= e($heroImage) ?>" alt="<?= e($site['title']) ?>" class="w-full h-72 sm:h-[400px] object-cover">
                </div>
                <div class="grid md:grid-cols-3 gap-5">
                    <div class="tpl-card p-6 text-center">
                        <div class="text-3xl font-extrabold" style="color: <?= e($accent) ?>">10+</div>
                        <div class="text-xs mt-1" style="color: <?= e($muted) ?>">Years of Experience</div>
                    </div>
                    <div class="tpl-card p-6 text-center">
                        <div class="text-3xl font-extrabold" style="color: <?= e($accent) ?>">2,500+</div>
                        <div class="text-xs mt-1" style="color: <?= e($muted) ?>">Happy Customers</div>
                    </div>
                    <div class="tpl-card p-6 text-center">
                        <div class="text-3xl font-extrabold" style="color: <?= e($accent) ?>">4.9 ★</div>
                        <div class="text-xs mt-1" style="color: <?= e($muted) ?>">Average Rating</div>
                    </div>
                </div>
            </section>

        <?php elseif ($activePage === 'services'): ?>
            <!-- DEDICATED SERVICES PAGE -->
            <section class="max-w-6xl mx-auto px-5 py-16 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>;">Our Services</span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">What We Offer at <?= e($site['title']) ?></h1>
                    <p class="text-base" style="color: <?= e($muted) ?>">Explore our core <?= e($tpl['niche']) ?> solutions built around reliability, comfort, and results.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    <?php foreach ($services as $idx => $svc): ?>
                    <div class="tpl-card p-7 flex flex-col justify-between gap-4">
                        <div>
                            <div class="w-11 h-11 flex items-center justify-center font-extrabold text-sm mb-4 tpl-btn">0<?= $idx + 1 ?></div>
                            <h2 class="text-xl font-bold mb-2"><?= e($svc['title']) ?></h2>
                            <p class="text-sm leading-relaxed" style="color: <?= e($muted) ?>"><?= e($svc['description']) ?></p>
                        </div>
                        <a href="<?= e($pageUrl('contact')) ?>" class="text-xs font-bold hover:underline" style="color: <?= e($accent) ?>">Inquire Now →</a>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="tpl-card p-8 text-center">
                    <h3 class="text-2xl font-bold mb-2">Need a Custom Package?</h3>
                    <p class="text-sm mb-5" style="color: <?= e($muted) ?>">Reach out directly and our team will tailor a plan for your exact needs.</p>
                    <a href="<?= e($pageUrl('contact')) ?>" class="inline-block px-8 py-3 font-bold text-sm tpl-btn">Contact Our Team</a>
                </div>
            </section>

        <?php elseif ($activePage === 'gallery'): ?>
            <!-- DEDICATED GALLERY PAGE -->
            <section class="max-w-6xl mx-auto px-5 py-16 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>;">Gallery</span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Inside <?= e($site['title']) ?></h1>
                    <p class="text-base" style="color: <?= e($muted) ?>">A closer look at our space, quality standards, and work.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-6">
                    <?php foreach ($galleryImages as $idx => $gImg): ?>
                    <div class="tpl-card overflow-hidden shadow-lg group">
                        <img src="<?= e($gImg) ?>" alt="<?= e($site['title']) ?> photo <?= $idx + 1 ?>" class="w-full h-64 sm:h-72 object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

        <?php elseif ($activePage === 'testimonials'): ?>
            <!-- DEDICATED TESTIMONIALS PAGE -->
            <section class="max-w-5xl mx-auto px-5 py-16 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>;">Testimonials</span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Loved by Our Customers</h1>
                    <p class="text-base" style="color: <?= e($muted) ?>">Real feedback from guests and clients who chose <?= e($site['title']) ?>.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    <?php
                    $reviews = [
                        ['name' => 'Aarav Patel', 'role' => 'Verified Client', 'quote' => "Outstanding {$tpl['niche']} experience! Clear communication, friendly team, and attention to every detail."],
                        ['name' => 'Meera Joshi', 'role' => 'Local Guest', 'quote' => "I felt welcomed right away at {$site['title']}. Smooth process from booking to completion — highly recommended."],
                        ['name' => 'Siddharth Rao', 'role' => 'Repeat Customer', 'quote' => "Consistent quality every single visit. Easily one of the most dependable {$tpl['niche']} providers around."],
                    ];
                    foreach ($reviews as $rv): ?>
                    <div class="tpl-card p-7 flex flex-col justify-between gap-4">
                        <div>
                            <div class="text-lg tracking-wider mb-3" style="color: <?= e($accent) ?>">★★★★★</div>
                            <p class="text-sm leading-relaxed" style="color: <?= e($muted) ?>">"<?= e($rv['quote']) ?>"</p>
                        </div>
                        <div class="pt-3 border-t" style="border-color: <?= $borderCol ?>">
                            <div class="font-bold text-sm"><?= e($rv['name']) ?></div>
                            <div class="text-[11px]" style="color: <?= e($muted) ?>"><?= e($rv['role']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

        <?php elseif ($activePage === 'contact'): ?>
            <!-- DEDICATED CONTACT PAGE -->
            <section class="max-w-5xl mx-auto px-5 py-16">
                <div class="grid md:grid-cols-2 gap-8 items-start">
                    <div class="space-y-4">
                        <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>;">Contact Us</span>
                        <h1 class="text-4xl font-extrabold tracking-tight">Get in Touch with <?= e($site['title']) ?></h1>
                        <p class="text-sm leading-relaxed" style="color: <?= e($muted) ?>">Reach out for appointments, quotes, or general questions. We respond quickly during business hours.</p>
                        <div class="tpl-card p-6 space-y-3 text-sm">
                            <?php if ($site['phone']): ?><div>📞 <a href="tel:<?= e($site['phone']) ?>" class="hover:underline font-semibold"><?= e($site['phone']) ?></a></div><?php endif; ?>
                            <?php if ($site['email']): ?><div>✉️ <a href="mailto:<?= e($site['email']) ?>" class="hover:underline"><?= e($site['email']) ?></a></div><?php endif; ?>
                            <?php if ($site['address']): ?><div>📍 <?= e($site['address']) ?></div><?php endif; ?>
                            <?php if (!empty($site['whatsapp'])): ?>
                                <a href="https://wa.me/<?= e($site['whatsapp']) ?>" target="_blank" class="inline-block mt-2 px-5 py-2.5 rounded-xl bg-emerald-500 text-white text-xs font-bold">Chat on WhatsApp</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <form onsubmit="event.preventDefault(); alert('Thank you! Your inquiry has been noted — connect directly via phone or WhatsApp for fastest response.');" class="tpl-card p-7 space-y-4">
                        <h2 class="text-xl font-bold">Send an Inquiry</h2>
                        <input type="text" required placeholder="Your Name" class="w-full px-4 py-3 text-sm rounded-xl bg-transparent border outline-none" style="border-color: <?= $borderCol ?>;">
                        <input type="tel" required placeholder="Phone / WhatsApp Number" class="w-full px-4 py-3 text-sm rounded-xl bg-transparent border outline-none" style="border-color: <?= $borderCol ?>;">
                        <textarea rows="4" required placeholder="How can we help you?" class="w-full px-4 py-3 text-sm rounded-xl bg-transparent border outline-none" style="border-color: <?= $borderCol ?>;"></textarea>
                        <button type="submit" class="w-full py-3.5 font-bold text-sm tpl-btn">Send Message</button>
                    </form>
                </div>
            </section>

        <?php else: ?>
            <!-- HOME PAGE (10 distinct layout archetypes) -->
            <?php if ($tplLayout === 'split-left' || $tplLayout === 'split-right'): ?>
                <section class="max-w-6xl mx-auto px-5 py-16 sm:py-24 grid lg:grid-cols-12 gap-10 items-center">
                    <div class="<?= $tplLayout === 'split-right' ? 'lg:order-2' : '' ?> lg:col-span-7 space-y-5">
                        <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>; border: 1px solid <?= e($accent) ?>44;"><?= e($tpl['niche']) ?></span>
                        <h1 class="text-4xl sm:text-6xl font-extrabold leading-[1.08] tracking-tight"><?= e($site['hero_title']) ?></h1>
                        <p class="text-base sm:text-lg leading-relaxed max-w-xl" style="color: <?= e($muted) ?>"><?= e($site['hero_subtitle']) ?></p>
                        <div class="flex flex-wrap gap-3 pt-2">
                            <a href="<?= e($pageUrl('contact')) ?>" class="px-7 py-3.5 font-bold text-sm shadow-xl tpl-btn"><?= e($site['cta_text'] ?: 'Book Now') ?></a>
                            <a href="<?= e($pageUrl('services')) ?>" class="px-7 py-3.5 font-bold text-sm tpl-card">Explore Services</a>
                        </div>
                    </div>
                    <div class="<?= $tplLayout === 'split-right' ? 'lg:order-1' : '' ?> lg:col-span-5">
                        <div class="tpl-card overflow-hidden shadow-2xl">
                            <img src="<?= e($heroImage) ?>" alt="<?= e($site['title']) ?>" class="w-full h-64 sm:h-80 object-cover">
                            <div class="p-5 flex items-center justify-between gap-3">
                                <div>
                                    <div class="tpl-display text-lg font-bold"><?= e($site['title']) ?></div>
                                    <p class="text-xs mt-0.5" style="color: <?= e($muted) ?>"><?= e($site['address'] ?: $tpl['niche']) ?></p>
                                </div>
                                <a href="<?= e($pageUrl('contact')) ?>" class="px-3 py-1.5 text-xs font-bold tpl-btn shrink-0">Contact</a>
                            </div>
                        </div>
                    </div>
                </section>
            <?php elseif ($tplLayout === 'bold-banner'): ?>
                <section class="relative w-full py-20 sm:py-28 px-5 text-center overflow-hidden">
                    <img src="<?= e($heroImage) ?>" alt="<?= e($site['title']) ?>" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0" style="background: linear-gradient(135deg, <?= e($accent) ?>e6 0%, <?= e($secondary) ?>df 100%);"></div>
                    <div class="relative z-10 max-w-4xl mx-auto space-y-5" style="color: <?= $ctaTextColor ?>;">
                        <span class="inline-block px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest rounded-full bg-black/15"><?= e($tpl['niche']) ?></span>
                        <h1 class="text-4xl sm:text-6xl font-extrabold leading-tight tracking-tight"><?= e($site['hero_title']) ?></h1>
                        <p class="text-base sm:text-xl opacity-90 max-w-2xl mx-auto"><?= e($site['hero_subtitle']) ?></p>
                        <div class="pt-3 flex flex-wrap justify-center gap-3">
                            <a href="<?= e($pageUrl('contact')) ?>" class="px-8 py-3.5 rounded-full bg-white text-slate-900 font-bold text-sm shadow-xl"><?= e($site['cta_text'] ?: 'Book Now') ?></a>
                            <a href="<?= e($pageUrl('services')) ?>" class="px-8 py-3.5 rounded-full bg-black/25 font-bold text-sm border border-white/30">View Services</a>
                        </div>
                    </div>
                </section>
            <?php elseif ($tplLayout === 'minimal-framed'): ?>
                <section class="max-w-5xl mx-auto px-5 py-14 sm:py-18">
                    <div class="overflow-hidden tpl-card" style="border: 2px solid <?= e($accent) ?>66;">
                        <img src="<?= e($heroImage) ?>" alt="<?= e($site['title']) ?>" class="w-full h-64 sm:h-80 object-cover">
                        <div class="p-8 sm:p-14 text-center">
                            <div class="text-xs font-bold uppercase tracking-[0.25em] mb-4" style="color: <?= e($accent) ?>"><?= e($tpl['niche']) ?></div>
                            <h1 class="text-4xl sm:text-6xl font-bold leading-tight mb-5"><?= e($site['hero_title']) ?></h1>
                            <p class="text-base sm:text-lg max-w-2xl mx-auto mb-8" style="color: <?= e($muted) ?>"><?= e($site['hero_subtitle']) ?></p>
                            <a href="<?= e($pageUrl('contact')) ?>" class="inline-block px-9 py-3.5 font-bold text-sm tpl-btn"><?= e($site['cta_text'] ?: 'Contact Us') ?></a>
                        </div>
                    </div>
                </section>
            <?php elseif ($tplLayout === 'editorial-serif'): ?>
                <section class="max-w-5xl mx-auto px-5 pt-20 pb-14 space-y-10">
                    <div class="border-l-4 pl-6 sm:pl-10 space-y-5" style="border-color: <?= e($accent) ?>">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em]" style="color: <?= e($accent) ?>"><?= e($tpl['name']) ?> • <?= e($tpl['niche']) ?></div>
                        <h1 class="text-4xl sm:text-6xl font-bold leading-[1.08]"><?= e($site['hero_title']) ?></h1>
                        <p class="text-lg leading-relaxed max-w-2xl" style="color: <?= e($muted) ?>"><?= e($site['hero_subtitle']) ?></p>
                        <div class="pt-2 flex flex-wrap gap-3">
                            <a href="<?= e($pageUrl('contact')) ?>" class="px-8 py-3.5 font-bold text-sm tpl-btn"><?= e($site['cta_text'] ?: 'Book Now') ?></a>
                            <a href="<?= e($pageUrl('about')) ?>" class="px-7 py-3.5 font-semibold text-sm tpl-card">Read Our Story</a>
                        </div>
                    </div>
                    <div class="tpl-card overflow-hidden shadow-2xl">
                        <img src="<?= e($heroImage) ?>" alt="<?= e($site['title']) ?>" class="w-full h-64 sm:h-[420px] object-cover">
                    </div>
                </section>
            <?php else: ?>
                <section class="max-w-5xl mx-auto px-5 pt-16 sm:pt-20 pb-12 text-center space-y-6">
                    <span class="inline-block px-4 py-1.5 text-[11px] font-bold uppercase tracking-widest rounded-full" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>; border: 1px solid <?= e($accent) ?>40;"><?= e($tpl['niche']) ?></span>
                    <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.08]"><?= e($site['hero_title']) ?></h1>
                    <p class="text-base sm:text-xl max-w-2xl mx-auto leading-relaxed" style="color: <?= e($muted) ?>"><?= e($site['hero_subtitle']) ?></p>
                    <div class="flex flex-wrap justify-center gap-3 pt-2">
                        <a href="<?= e($pageUrl('contact')) ?>" class="px-8 py-3.5 font-bold text-sm shadow-xl tpl-btn"><?= e($site['cta_text'] ?: 'Book Now') ?></a>
                        <a href="<?= e($pageUrl('services')) ?>" class="px-8 py-3.5 font-bold text-sm tpl-card">Explore Services</a>
                    </div>
                    <div class="tpl-card overflow-hidden shadow-2xl mt-8">
                        <img src="<?= e($heroImage) ?>" alt="<?= e($site['title']) ?>" class="w-full h-64 sm:h-[380px] object-cover">
                    </div>
                </section>
            <?php endif; ?>

            <!-- Home Highlights & Multi-Page Quick Links -->
            <section class="max-w-6xl mx-auto px-5 py-12">
                <div class="grid md:grid-cols-3 gap-6">
                    <?php foreach (array_slice($services, 0, 3) as $idx => $svc): ?>
                    <div class="tpl-card p-7">
                        <div class="w-10 h-10 flex items-center justify-center font-extrabold text-sm mb-4" style="background: <?= e($accent) ?>22; color: <?= e($accent) ?>; border-radius: <?= e($radius) ?>; border: 1px solid <?= e($accent) ?>44;">0<?= $idx + 1 ?></div>
                        <h3 class="text-lg font-bold mb-2"><?= e($svc['title']) ?></h3>
                        <p class="text-sm leading-relaxed" style="color: <?= e($muted) ?>"><?= e($svc['description']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
        </main>

        <!-- Multi-Page Footer -->
        <footer class="py-10 px-5 mt-8" style="border-top: 1px solid <?= $borderCol ?>;">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs" style="color: <?= e($muted) ?>">
                <div class="font-semibold">© <?= date('Y') ?> <?= e($site['title']) ?> • <?= count($pages) ?>-Page Website</div>
                <div class="flex flex-wrap justify-center gap-4">
                    <?php foreach ($pages as $pKey => $pLabel): ?>
                        <a href="<?= e($pageUrl($pKey)) ?>" class="hover:underline"><?= e($pLabel) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
