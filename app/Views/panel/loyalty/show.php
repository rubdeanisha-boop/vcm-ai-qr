<?php
$pageTitle = $program['title'] . ' — Stamp Desk';
$progUrl = base_url('l/' . $program['slug']);
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="/panel/loyalty" class="text-xs text-zinc-400 hover:text-white">← Back to Programs</a>
    <div class="flex gap-2">
        <a href="<?= e($progUrl) ?>" target="_blank" class="px-4 py-2 rounded-xl brand-gradient text-xs font-bold text-white">Customer Card Page ↗</a>
        <form action="/panel/loyalty/<?= (int) $program['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this loyalty program?')">
            <?= \App\Core\Csrf::field() ?>
            <button class="px-3 py-2 rounded-xl bg-rose-500/15 border border-rose-400/25 text-xs text-rose-300">Delete</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Quick Issue / Redeem Desk + QR -->
    <div class="lg:col-span-5 space-y-5">
        <form action="/panel/loyalty/<?= (int) $program['id'] ?>/stamp" method="POST" class="glass-dark rounded-2xl p-6 space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <h4 class="font-bold text-white">Quick Stamp / Redeem Desk</h4>
            <input type="text" name="phone" required placeholder="Customer Phone Number" class="input-dark">
            <input type="text" name="name" placeholder="Customer Name (if new)" class="input-dark">
            <div class="grid grid-cols-2 gap-3">
                <button type="submit" name="action" value="add" class="py-3 rounded-xl font-bold text-sm text-white brand-gradient">+1 Stamp</button>
                <button type="submit" name="action" value="redeem" class="py-3 rounded-xl font-bold text-sm bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 hover:bg-emerald-500/30">Redeem Reward</button>
            </div>
        </form>

        <div class="glass-dark rounded-2xl p-6 text-center">
            <h4 class="font-bold text-white mb-3">Counter Join QR</h4>
            <div class="bg-white p-3 rounded-2xl inline-block mb-3">
                <div id="loyalty-qr"></div>
            </div>
            <div class="text-[11px] text-zinc-400 break-all mb-3"><?= e($progUrl) ?></div>
            <button type="button" onclick="downloadQrCanvas('loyalty-qr', '<?= e($program['slug']) ?>-loyalty-qr.png')" class="px-4 py-2 rounded-xl bg-white/10 text-xs font-bold text-white">Download QR PNG</button>
        </div>
    </div>

    <!-- Members Ledger -->
    <div class="lg:col-span-7 glass-dark rounded-2xl p-6">
        <h4 class="font-bold text-white mb-4">Enrolled Members (<?= count($customers) ?>)</h4>
        <div class="space-y-3">
            <?php foreach ($customers as $c):
                $eligible = (int) $c['stamps'] >= (int) $program['stamps_required'];
            ?>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="font-bold text-sm text-white"><?= e($c['name']) ?> <?= $eligible ? '<span class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-300">Reward Ready!</span>' : '' ?></div>
                    <div class="text-xs text-zinc-400"><?= e($c['phone']) ?> • Redeemed: <?= (int) $c['total_redeemed'] ?>×</div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-black text-base text-indigo-300"><?= (int) $c['stamps'] ?>/<?= (int) $program['stamps_required'] ?></span>
                    <form action="/panel/loyalty/<?= (int) $program['id'] ?>/stamp" method="POST" class="inline">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="phone" value="<?= e($c['phone']) ?>">
                        <button name="action" value="add" class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white">+1</button>
                        <?php if ($eligible): ?>
                            <button name="action" value="redeem" class="px-2.5 py-1.5 rounded-lg bg-emerald-500/25 text-emerald-200 text-xs font-bold">Redeem</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    new QRCode(document.getElementById('loyalty-qr'), { text: <?= json_encode($progUrl) ?>, width: 170, height: 170 });
});
</script>
