<?php
$pageTitle = 'Edit V-Card — ' . $card['full_name'];
$cardUrl = base_url('c/' . $card['slug']);
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="/panel/vcards" class="text-xs text-zinc-400 hover:text-white">← Back to V-Cards</a>
    <div class="flex gap-2">
        <a href="<?= e($cardUrl) ?>" target="_blank" class="px-4 py-2 rounded-xl brand-gradient text-xs font-bold text-white">Open Card ↗</a>
        <form action="/panel/vcards/<?= (int) $card['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this V-Card?')">
            <?= \App\Core\Csrf::field() ?>
            <button class="px-3 py-2 rounded-xl bg-rose-500/15 border border-rose-400/25 text-xs text-rose-300">Delete</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <form action="/panel/vcards/<?= (int) $card['id'] ?>" method="POST" enctype="multipart/form-data" class="lg:col-span-8 glass-dark rounded-2xl p-6 space-y-4">
        <?= \App\Core\Csrf::field() ?>
        <div class="grid sm:grid-cols-2 gap-3">
            <input type="text" name="full_name" value="<?= e($card['full_name']) ?>" required placeholder="Full Name" class="input-dark">
            <input type="text" name="job_title" value="<?= e($card['job_title']) ?>" placeholder="Job Title" class="input-dark">
            <input type="text" name="company" value="<?= e($card['company']) ?>" placeholder="Company" class="input-dark">
            <input type="color" name="theme_color" value="<?= e($card['theme_color']) ?>" class="h-11 w-full rounded-xl bg-transparent border border-white/15">
        </div>
        <textarea name="bio" rows="2" placeholder="Short Bio..." class="input-dark"><?= e($card['bio']) ?></textarea>
        <div class="grid sm:grid-cols-2 gap-3">
            <input type="text" name="phone" value="<?= e($card['phone']) ?>" placeholder="Phone" class="input-dark">
            <input type="text" name="whatsapp" value="<?= e($card['whatsapp']) ?>" placeholder="WhatsApp digits (e.g. 9198...)" class="input-dark">
            <input type="email" name="email" value="<?= e($card['email']) ?>" placeholder="Email" class="input-dark">
            <input type="url" name="website" value="<?= e($card['website']) ?>" placeholder="Website URL" class="input-dark">
        </div>
        <input type="text" name="address" value="<?= e($card['address']) ?>" placeholder="Office Address / City" class="input-dark">
        <div class="grid sm:grid-cols-2 gap-3">
            <input type="url" name="instagram" value="<?= e($socials['instagram'] ?? '') ?>" placeholder="Instagram URL" class="input-dark text-xs">
            <input type="url" name="facebook" value="<?= e($socials['facebook'] ?? '') ?>" placeholder="Facebook URL" class="input-dark text-xs">
            <input type="url" name="linkedin" value="<?= e($socials['linkedin'] ?? '') ?>" placeholder="LinkedIn URL" class="input-dark text-xs">
            <input type="url" name="maps" value="<?= e($socials['maps'] ?? '') ?>" placeholder="Google Maps URL" class="input-dark text-xs">
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">Profile Photo (optional)</label>
            <input type="file" name="avatar_file" accept="image/*" class="input-dark text-xs">
        </div>
        <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white brand-gradient">Save V-Card</button>
    </form>

    <div class="lg:col-span-4 space-y-4">
        <div class="glass-dark rounded-2xl p-6 text-center">
            <h4 class="font-bold text-white mb-3">NFC / QR Share Code</h4>
            <div class="bg-white p-3 rounded-2xl inline-block mb-3">
                <div id="vcard-qr"></div>
            </div>
            <div class="text-[11px] text-zinc-400 break-all mb-3"><?= e($cardUrl) ?></div>
            <div class="flex gap-2">
                <button type="button" onclick="downloadQrCanvas('vcard-qr', '<?= e($card['slug']) ?>-vcard-qr.png')" class="flex-1 py-2 rounded-xl bg-white/10 text-xs font-bold text-white">Download QR</button>
                <button type="button" onclick="copyText('<?= e($cardUrl) ?>', 'V-Card link copied!')" class="flex-1 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-zinc-300">Copy Link</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    new QRCode(document.getElementById('vcard-qr'), { text: <?= json_encode($cardUrl) ?>, width: 170, height: 170 });
});
</script>
