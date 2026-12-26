<?php $pageTitle = 'Live Table Orders Board'; ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Kitchen & Table Orders</h3>
        <p class="text-xs text-zinc-400">Orders submitted from your QR menu pages appear here instantly.</p>
    </div>
    <a href="/panel/menus" class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-white">← Menus</a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php if (empty($orders)): ?>
        <div class="md:col-span-3 glass-dark rounded-2xl p-12 text-center text-zinc-400">No table orders yet. Open a QR menu link and place a test order!</div>
    <?php else: foreach ($orders as $ord):
        $items = json_decode_array($ord['items_json']);
        $badge = match($ord['status']) {
            'pending' => 'bg-rose-500/20 text-rose-300',
            'preparing' => 'bg-amber-500/20 text-amber-300',
            'served' => 'bg-emerald-500/20 text-emerald-300',
            default => 'bg-zinc-700 text-zinc-300',
        };
    ?>
    <div class="glass-dark rounded-2xl p-5 flex flex-col justify-between gap-4">
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="font-black text-white text-lg">Table <?= e($ord['table_number']) ?></span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] uppercase font-bold <?= $badge ?>"><?= e($ord['status']) ?></span>
            </div>
            <div class="text-xs text-zinc-400 mb-3"><?= e($ord['restaurant_name']) ?> • <?= e($ord['customer_name']) ?> • <?= time_ago($ord['created_at']) ?></div>
            <ul class="space-y-1.5 text-xs text-zinc-200 border-y border-white/10 py-3">
                <?php foreach ($items as $it): ?>
                    <li class="flex justify-between">
                        <span><?= (int) ($it['qty'] ?? 1) ?>× <?= e($it['name']) ?></span>
                        <span class="text-zinc-400"><?= e($ord['currency']) ?><?= number_format((float) ($it['price'] ?? 0) * (int) ($it['qty'] ?? 1), 0) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($ord['notes']): ?>
                <div class="text-[11px] text-amber-300 mt-2">Note: <?= e($ord['notes']) ?></div>
            <?php endif; ?>
            <div class="flex justify-between font-bold text-sm mt-3">
                <span>Total</span>
                <span class="text-emerald-400"><?= e($ord['currency']) ?><?= number_format((float) $ord['total_amount'], 0) ?></span>
            </div>
        </div>

        <form action="/panel/menus/orders/<?= (int) $ord['id'] ?>/status" method="POST" class="flex gap-2">
            <?= \App\Core\Csrf::field() ?>
            <select name="status" class="input-dark text-xs flex-1">
                <option value="pending" <?= $ord['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="preparing" <?= $ord['status'] === 'preparing' ? 'selected' : '' ?>>Preparing</option>
                <option value="served" <?= $ord['status'] === 'served' ? 'selected' : '' ?>>Served</option>
                <option value="cancelled" <?= $ord['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            <button type="submit" class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white">Save</button>
        </form>
    </div>
    <?php endforeach; endif; ?>
</div>
