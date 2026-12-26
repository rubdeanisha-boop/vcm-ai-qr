<?php
$title = $card['full_name'] . ' — Digital V-Card';
$accent = $card['theme_color'] ?: '#0ea5e9';
$selfUrl = base_url('c/' . $card['slug']);
?>
<div class="max-w-sm mx-auto px-4 pt-8 pb-6">
    <div class="glass-dark rounded-3xl overflow-hidden shadow-2xl border border-white/15">
        <div class="h-28 relative" style="background: linear-gradient(135deg, <?= e($accent) ?>, #090915);"></div>
        <div class="px-6 pb-7 -mt-12 text-center relative">
            <?php if (!empty($card['avatar_url'])): ?>
                <img src="<?= e($card['avatar_url']) ?>" alt="<?= e($card['full_name']) ?>" class="w-24 h-24 rounded-3xl object-cover mx-auto ring-4 ring-[#05050a] shadow-xl">
            <?php else: ?>
                <div class="w-24 h-24 rounded-3xl mx-auto ring-4 ring-[#05050a] shadow-xl flex items-center justify-center text-3xl font-black text-white" style="background: <?= e($accent) ?>">
                    <?= e(strtoupper(substr($card['full_name'], 0, 1))) ?>
                </div>
            <?php endif; ?>

            <h1 class="text-2xl font-black text-white mt-4"><?= e($card['full_name']) ?></h1>
            <p class="text-xs font-semibold mt-0.5" style="color: <?= e($accent) ?>"><?= e($card['job_title']) ?></p>
            <p class="text-xs text-zinc-400"><?= e($card['company']) ?></p>

            <?php if ($card['bio']): ?>
                <p class="text-xs text-zinc-300 mt-4 leading-relaxed"><?= e($card['bio']) ?></p>
            <?php endif; ?>

            <!-- Quick Action Buttons -->
            <div class="grid grid-cols-3 gap-2 mt-6">
                <?php if ($card['phone']): ?>
                    <a href="tel:<?= e($card['phone']) ?>" class="py-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold">📞 Call</a>
                <?php endif; ?>
                <?php if ($card['whatsapp']): ?>
                    <a href="https://wa.me/<?= e($card['whatsapp']) ?>" target="_blank" class="py-3 rounded-2xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-400/25 text-emerald-300 text-xs font-semibold">💬 WhatsApp</a>
                <?php endif; ?>
                <?php if ($card['email']): ?>
                    <a href="mailto:<?= e($card['email']) ?>" class="py-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold">✉️ Email</a>
                <?php endif; ?>
            </div>

            <!-- Save Contact (.vcf) -->
            <a href="/c/<?= e($card['slug']) ?>/download" class="block w-full mt-4 py-3.5 rounded-2xl text-white font-extrabold text-sm shadow-xl" style="background: <?= e($accent) ?>">
                + Save Contact (.vcf)
            </a>

            <!-- Details -->
            <div class="mt-5 space-y-2 text-left text-xs text-zinc-300">
                <?php if ($card['website']): ?>
                    <a href="<?= e($card['website']) ?>" target="_blank" class="block p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 truncate">🌐 <?= e($card['website']) ?></a>
                <?php endif; ?>
                <?php if ($card['address']): ?>
                    <div class="p-3 rounded-xl bg-white/5 border border-white/10">📍 <?= e($card['address']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Social Links -->
            <?php if (!empty($socials)): ?>
            <div class="flex flex-wrap justify-center gap-2 mt-5">
                <?php foreach ($socials as $name => $url): ?>
                    <a href="<?= e($url) ?>" target="_blank" class="px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/15 border border-white/10 text-xs capitalize text-zinc-200"><?= e($name) ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="mt-6 pt-5 border-t border-white/10">
                <div class="bg-white p-2.5 rounded-xl inline-block mb-2">
                    <div id="pub-vcard-qr"></div>
                </div>
                <div class="text-[10px] text-zinc-500">Scan to share this card</div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new QRCode(document.getElementById('pub-vcard-qr'), { text: <?= json_encode($selfUrl) ?>, width: 110, height: 110 });
});
</script>
