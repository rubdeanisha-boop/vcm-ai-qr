<?php
$pageTitle = $menu['restaurant_name'] . ' — Menu Editor';
$menuUrl = base_url('m/' . $menu['slug']);
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="/panel/menus" class="text-xs text-zinc-400 hover:text-white">← Back to Menus</a>
    <div class="flex gap-2">
        <a href="<?= e($menuUrl) ?>" target="_blank" class="px-4 py-2 rounded-xl brand-gradient text-xs font-bold text-white">Open QR Menu ↗</a>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left: QR Code + Add Category + Add Dish -->
    <div class="lg:col-span-5 space-y-5">
        <div class="glass-dark rounded-2xl p-6 text-center">
            <h4 class="font-bold text-white mb-3">Table Menu QR Code</h4>
            <div class="bg-white p-3 rounded-2xl inline-block mb-3">
                <div id="menu-qr"></div>
            </div>
            <div class="flex gap-2 justify-center">
                <button type="button" onclick="downloadQrCanvas('menu-qr', '<?= e($menu['slug']) ?>-menu-qr.png')" class="px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold text-white">Download PNG</button>
                <button type="button" onclick="copyText('<?= e($menuUrl) ?>', 'Menu URL copied!')" class="px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-xs text-zinc-300">Copy Link</button>
            </div>
        </div>

        <form action="/panel/menus/<?= (int) $menu['id'] ?>/categories" method="POST" class="glass-dark rounded-2xl p-5 flex gap-2">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="name" required placeholder="New Category (e.g. Desserts)" class="input-dark text-xs flex-1">
            <button type="submit" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold text-white">Add</button>
        </form>

        <form action="/panel/menus/<?= (int) $menu['id'] ?>/items" method="POST" enctype="multipart/form-data" class="glass-dark rounded-2xl p-5 space-y-3">
            <?= \App\Core\Csrf::field() ?>
            <h4 class="font-bold text-white text-sm">Add Menu Item</h4>
            <select name="category_id" id="mi_cat" class="input-dark text-xs" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="name" id="mi_name" required placeholder="Dish Name" class="input-dark text-xs">
            <div class="grid grid-cols-2 gap-2">
                <input type="number" step="0.01" name="price" required placeholder="Price (<?= e($menu['currency']) ?>)" class="input-dark text-xs">
                <select name="is_veg" id="mi_veg" class="input-dark text-xs">
                    <option value="1">Veg 🟢</option>
                    <option value="0">Non-Veg 🔴</option>
                </select>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-[11px] text-zinc-400">Description</label>
                    <button type="button" id="aiDishBtn" onclick="aiDescribeDish()" class="text-[11px] font-bold text-sky-400 hover:underline">✨ AI Write</button>
                </div>
                <textarea name="description" id="mi_desc" rows="2" placeholder="Appetizing description..." class="input-dark text-xs"></textarea>
            </div>
            <label class="flex items-center gap-2 text-xs text-zinc-300"><input type="checkbox" name="is_featured" value="1"> Mark as Chef Special</label>
            <button type="submit" class="w-full py-2.5 rounded-xl brand-gradient text-xs font-bold text-white">+ Add Dish</button>
        </form>
    </div>

    <!-- Right: Current Dishes -->
    <div class="lg:col-span-7 glass-dark rounded-2xl p-6">
        <h4 class="font-bold text-white mb-4">Menu Items (<?= count($items) ?>)</h4>
        <div class="space-y-3">
            <?php foreach ($items as $it): ?>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full <?= $it['is_veg'] ? 'bg-emerald-400' : 'bg-rose-400' ?>"></span>
                        <span class="font-bold text-sm text-white"><?= e($it['name']) ?></span>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-zinc-300"><?= e($it['category_name']) ?></span>
                    </div>
                    <p class="text-xs text-zinc-400 mt-1"><?= e($it['description']) ?></p>
                </div>
                <div class="text-right shrink-0 space-y-1">
                    <div class="font-bold text-emerald-400 text-sm"><?= e($menu['currency']) ?><?= number_format((float) $it['price'], 0) ?></div>
                    <form action="/panel/menus/<?= (int) $menu['id'] ?>/items/<?= (int) $it['id'] ?>/delete" method="POST">
                        <?= \App\Core\Csrf::field() ?>
                        <button class="text-[11px] text-rose-400 hover:underline">Remove</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    new QRCode(document.getElementById('menu-qr'), { text: <?= json_encode($menuUrl) ?>, width: 170, height: 170 });
});
async function aiDescribeDish() {
    const name = document.getElementById('mi_name').value.trim();
    if (!name) return showToast('Enter a dish name first', 'error');
    const sel = document.getElementById('mi_cat');
    const category = sel.options[sel.selectedIndex]?.text || 'Special';
    const isVeg = document.getElementById('mi_veg').value === '1';
    const btn = document.getElementById('aiDishBtn');
    btn.textContent = 'Writing...';
    const res = await apiPost('/api/ai/menu-description', { name, category, is_veg: isVeg });
    btn.textContent = '✨ AI Write';
    if (res.ok && res.data.ok) {
        document.getElementById('mi_desc').value = res.data.description;
        showToast('Description generated!');
    } else {
        showToast(res.data.error || 'AI error', 'error');
    }
}
</script>
