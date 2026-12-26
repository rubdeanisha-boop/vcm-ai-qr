<?php $pageTitle = 'Subscription Plans & Pricing'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">SaaS Subscription Plans</h3>
        <p class="text-xs text-zinc-400">Plans automatically sync to your public homepage pricing section.</p>
    </div>
    <button onclick="toggleModal('addPlanModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient">+ New Plan</button>
</div>

<div class="grid md:grid-cols-3 gap-6">
    <?php foreach ($plans as $pl):
        $feats = json_decode_array($pl['features_json']);
    ?>
    <div class="glass-dark rounded-2xl p-6 flex flex-col justify-between <?= $pl['is_popular'] ? 'ring-1 ring-sky-400' : '' ?>">
        <div>
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-lg font-bold text-white"><?= e($pl['name']) ?></h4>
                <?php if ($pl['is_popular']): ?>
                    <span class="text-[10px] px-2 py-0.5 rounded-full brand-gradient text-white font-bold">Popular</span>
                <?php endif; ?>
            </div>
            <div class="text-3xl font-black text-white mb-1"><?= money_inr($pl['price_monthly']) ?><span class="text-xs font-normal text-zinc-400">/mo</span></div>
            <div class="text-xs text-zinc-400 mb-4"><?= money_inr($pl['price_yearly']) ?>/yr • Max <?= (int) $pl['max_businesses'] ?> biz • <?= (int) $pl['subscriber_count'] ?> users</div>
            <ul class="space-y-2 text-xs text-zinc-300 mb-6">
                <?php foreach ($feats as $f): ?>
                    <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> <?= e($f) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <form action="/panel/plans/<?= (int) $pl['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this plan?')">
            <?= \App\Core\Csrf::field() ?>
            <button class="w-full py-2 rounded-xl bg-white/5 hover:bg-rose-500/20 border border-white/10 text-xs text-zinc-300 hover:text-rose-200 transition">Delete Plan</button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<div id="addPlanModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-md border border-white/15">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">Create Subscription Plan</h4>
            <button onclick="toggleModal('addPlanModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/plans" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="name" required placeholder="Plan Name (e.g. Pro Agency)" class="input-dark">
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="price_monthly" step="1" required placeholder="Monthly ₹" class="input-dark">
                <input type="number" name="price_yearly" step="1" required placeholder="Yearly ₹" class="input-dark">
            </div>
            <input type="number" name="max_businesses" min="1" value="5" placeholder="Max Businesses" class="input-dark">
            <textarea name="features" rows="4" placeholder="One feature per line..." class="input-dark"></textarea>
            <label class="flex items-center gap-2 text-xs text-zinc-300">
                <input type="checkbox" name="is_popular" value="1" class="rounded"> Highlight as Most Popular
            </label>
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Save Plan</button>
        </form>
    </div>
</div>
