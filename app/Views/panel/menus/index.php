<?php $pageTitle = 'Restaurant QR Menus'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Contactless QR Menus</h3>
        <p class="text-xs text-zinc-400">Customers scan table QR codes to browse dishes and send live orders to your kitchen.</p>
    </div>
    <div class="flex gap-2">
        <button onclick="toggleModal('addMenuModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient">+ New Menu</button>
    </div>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php foreach ($menus as $m): ?>
    <div class="glass-dark rounded-2xl p-6 flex flex-col justify-between gap-4">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-300"><?= (int) $m['item_count'] ?> dishes</span>
                <?php if ((int) $m['open_orders'] > 0): ?>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/25 text-rose-200 animate-pulse"><?= (int) $m['open_orders'] ?> open order(s)</span>
                <?php endif; ?>
            </div>
            <h4 class="text-lg font-bold text-white"><?= e($m['restaurant_name']) ?></h4>
            <p class="text-xs text-zinc-400 mt-1"><?= e($m['tagline']) ?></p>
            <div class="text-[11px] text-zinc-500 mt-2"><?= (int) $m['views'] ?> menu views</div>
        </div>
        <div class="flex gap-2">
            <a href="/panel/menus/<?= (int) $m['id'] ?>" class="flex-1 text-center py-2 rounded-xl brand-gradient text-xs font-bold text-white">Manage Menu & QR</a>
            <a href="/m/<?= e($m['slug']) ?>" target="_blank" class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs text-zinc-200">View ↗</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div id="addMenuModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-md border border-white/15">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">Create Restaurant QR Menu</h4>
            <button onclick="toggleModal('addMenuModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/menus" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="restaurant_name" required placeholder="Restaurant / Cafe Name" class="input-dark">
            <input type="text" name="tagline" placeholder="Scan • Browse • Order" class="input-dark">
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="currency" value="₹" class="input-dark">
                <input type="color" name="accent_color" value="#f97316" class="h-11 w-full rounded-xl bg-transparent border border-white/15">
            </div>
            <input type="text" name="phone" placeholder="Phone Number" class="input-dark">
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Create Menu</button>
        </form>
    </div>
</div>
