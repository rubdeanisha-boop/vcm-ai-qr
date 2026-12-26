<?php $pageTitle = 'Loyalty Programs & Digital Stamp Cards'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">QR Loyalty & Rewards</h3>
        <p class="text-xs text-zinc-400">Digital stamp cards that bring customers back — zero app downloads needed.</p>
    </div>
    <button onclick="toggleModal('addLoyaltyModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient">+ New Program</button>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php foreach ($programs as $lp): ?>
    <div class="glass-dark rounded-2xl p-6 flex flex-col justify-between gap-4">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold text-white" style="background: <?= e($lp['accent_color'] ?: '#6366f1') ?>"><?= (int) $lp['stamps_required'] ?> Stamps</span>
                <span class="text-xs text-zinc-400"><?= (int) $lp['member_count'] ?> members</span>
            </div>
            <h4 class="text-lg font-bold text-white"><?= e($lp['title']) ?></h4>
            <div class="text-xs text-zinc-400 mb-2"><?= e($lp['business_name']) ?></div>
            <p class="text-xs text-emerald-300 bg-emerald-500/10 border border-emerald-400/20 rounded-xl p-2.5">🎁 <?= e($lp['reward_title']) ?></p>
        </div>
        <div class="flex gap-2">
            <a href="/panel/loyalty/<?= (int) $lp['id'] ?>" class="flex-1 text-center py-2 rounded-xl brand-gradient text-xs font-bold text-white">Issue Stamps & QR</a>
            <a href="/l/<?= e($lp['slug']) ?>" target="_blank" class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs text-zinc-200">Card ↗</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div id="addLoyaltyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-md border border-white/15">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">Create Loyalty Stamp Card</h4>
            <button onclick="toggleModal('addLoyaltyModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/loyalty" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="title" required placeholder="Program Name (e.g. Coffee Club)" class="input-dark">
            <input type="text" name="business_name" required placeholder="Business Name" class="input-dark">
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="stamps_required" min="2" max="20" value="8" class="input-dark" placeholder="Stamps Needed">
                <input type="color" name="accent_color" value="#6366f1" class="h-11 w-full rounded-xl bg-transparent border border-white/15">
            </div>
            <input type="text" name="reward_title" required placeholder="Reward (e.g. Free Signature Coffee)" class="input-dark">
            <textarea name="terms" rows="2" placeholder="Terms & Conditions" class="input-dark"></textarea>
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Create Program</button>
        </form>
    </div>
</div>
