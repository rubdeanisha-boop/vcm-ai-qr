<?php
$title = $menu['restaurant_name'] . ' — Digital Menu';
$accent = $menu['accent_color'] ?: '#f97316';
$currency = $menu['currency'] ?: '₹';
?>
<div class="max-w-lg mx-auto px-4 pt-6 pb-28">
    <!-- Header -->
    <div class="rounded-3xl p-6 mb-4 text-center border border-white/15" style="background: linear-gradient(155deg, <?= e($accent) ?>40 0%, rgba(12,12,20,0.95) 75%);">
        <h1 class="text-2xl font-black text-white"><?= e($menu['restaurant_name']) ?></h1>
        <p class="text-xs text-zinc-300 mt-1"><?= e($menu['tagline']) ?></p>
    </div>

    <!-- Filters -->
    <div class="flex gap-2 mb-4 overflow-x-auto pb-1">
        <button type="button" onclick="filterDiet('all', this)" class="diet-btn px-3 py-1.5 rounded-full text-xs font-bold bg-white text-slate-900">All</button>
        <button type="button" onclick="filterDiet('veg', this)" class="diet-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-zinc-200">🟢 Veg Only</button>
        <button type="button" onclick="filterDiet('nonveg', this)" class="diet-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-zinc-200">🔴 Non-Veg</button>
    </div>

    <!-- Categories & Dishes -->
    <?php foreach ($categories as $cat):
        $catItems = array_filter($items, fn($i) => (int) $i['category_id'] === (int) $cat['id']);
        if (empty($catItems)) continue;
    ?>
    <div class="mb-6">
        <h2 class="text-sm font-extrabold uppercase tracking-wider text-zinc-400 mb-3 px-1"><?= e($cat['name']) ?></h2>
        <div class="space-y-3">
            <?php foreach ($catItems as $it): ?>
            <div class="menu-item glass-dark rounded-2xl p-4 flex items-center justify-between gap-3" data-diet="<?= $it['is_veg'] ? 'veg' : 'nonveg' ?>">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0 <?= $it['is_veg'] ? 'bg-emerald-400' : 'bg-rose-500' ?>"></span>
                        <h3 class="font-bold text-sm text-white truncate"><?= e($it['name']) ?></h3>
                    </div>
                    <?php if ($it['description']): ?>
                        <p class="text-[11px] text-zinc-400 mt-1 leading-relaxed"><?= e($it['description']) ?></p>
                    <?php endif; ?>
                    <div class="font-extrabold text-sm mt-2" style="color: <?= e($accent) ?>"><?= e($currency) ?><?= number_format((float) $it['price'], 0) ?></div>
                </div>
                <button type="button" onclick="addToCart(<?= (int) $it['id'] ?>, <?= e(json_encode($it['name'])) ?>, <?= (float) $it['price'] ?>)" class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold text-white shadow transition active:scale-95" style="background: <?= e($accent) ?>">
                    + Add
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Sticky Cart Bar -->
<div id="cartBar" class="hidden fixed bottom-4 left-1/2 -translate-x-1/2 w-[calc(100%-2rem)] max-w-md z-30">
    <button type="button" onclick="toggleModal('cartModal', true)" class="w-full py-3.5 px-5 rounded-2xl text-white font-bold text-sm shadow-2xl flex items-center justify-between" style="background: <?= e($accent) ?>">
        <span id="cartCountLabel">0 items</span>
        <span>View Order →</span>
    </button>
</div>

<!-- Order Checkout Modal -->
<div id="cartModal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-md border border-white/15 max-h-[85vh] overflow-y-auto space-y-4">
        <div class="flex items-center justify-between">
            <h4 class="font-bold text-lg text-white">Your Table Order</h4>
            <button onclick="toggleModal('cartModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <div id="cartItemsList" class="space-y-2 text-sm"></div>
        <div class="flex justify-between font-black text-base border-t border-white/10 pt-3">
            <span>Total</span>
            <span id="cartTotalLabel"><?= e($currency) ?>0</span>
        </div>
        <input type="text" id="ord_table" placeholder="Table Number (e.g. T-05) *" class="input-dark text-sm">
        <input type="text" id="ord_name" placeholder="Your Name" class="input-dark text-sm">
        <input type="text" id="ord_notes" placeholder="Cooking notes (less spicy, etc.)" class="input-dark text-sm">
        <button type="button" id="placeOrdBtn" onclick="placeOrder()" class="w-full py-3.5 rounded-2xl font-extrabold text-white text-sm" style="background: <?= e($accent) ?>">
            Send Order to Kitchen
        </button>
    </div>
</div>

<script>
const menuSlug = <?= json_encode($menu['slug']) ?>;
const currency = <?= json_encode($currency) ?>;
let cart = [];

function filterDiet(type, btn) {
    document.querySelectorAll('.diet-btn').forEach(b => {
        b.classList.remove('bg-white', 'text-slate-900');
        b.classList.add('bg-white/10', 'text-zinc-200');
    });
    btn.classList.add('bg-white', 'text-slate-900');
    btn.classList.remove('bg-white/10', 'text-zinc-200');
    document.querySelectorAll('.menu-item').forEach(el => {
        el.style.display = (type === 'all' || el.dataset.diet === type) ? 'flex' : 'none';
    });
}

function addToCart(id, name, price) {
    const existing = cart.find(c => c.id === id);
    if (existing) existing.qty++;
    else cart.push({ id, name, price, qty: 1 });
    renderCart();
    showToast(`${name} added!`);
}

function changeQty(id, delta) {
    const item = cart.find(c => c.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) cart = cart.filter(c => c.id !== id);
    renderCart();
}

function renderCart() {
    const bar = document.getElementById('cartBar');
    const count = cart.reduce((s, i) => s + i.qty, 0);
    const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
    bar.classList.toggle('hidden', count === 0);
    document.getElementById('cartCountLabel').textContent = `${count} item${count > 1 ? 's' : ''} • ${currency}${total}`;
    document.getElementById('cartTotalLabel').textContent = `${currency}${total}`;
    const list = document.getElementById('cartItemsList');
    list.innerHTML = cart.map(i => `
        <div class="flex items-center justify-between bg-white/5 rounded-xl p-2.5">
            <div><div class="font-semibold text-white text-xs">${i.name}</div><div class="text-[11px] text-zinc-400">${currency}${i.price} each</div></div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="changeQty(${i.id}, -1)" class="w-6 h-6 rounded bg-white/10 font-bold">-</button>
                <span class="text-xs font-bold">${i.qty}</span>
                <button type="button" onclick="changeQty(${i.id}, 1)" class="w-6 h-6 rounded bg-white/10 font-bold">+</button>
            </div>
        </div>
    `).join('');
}

async function placeOrder() {
    const table = document.getElementById('ord_table').value.trim();
    if (!table || cart.length === 0) return showToast('Enter your table number first', 'error');
    const btn = document.getElementById('placeOrdBtn');
    btn.disabled = true;
    const res = await fetch('/api/menus/order', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            slug: menuSlug,
            table_number: table,
            customer_name: document.getElementById('ord_name').value,
            notes: document.getElementById('ord_notes').value,
            items: cart.map(i => ({ id: i.id, qty: i.qty }))
        })
    });
    const data = await res.json().catch(() => ({}));
    btn.disabled = false;
    if (res.ok && data.ok) {
        cart = [];
        renderCart();
        toggleModal('cartModal', false);
        showToast(`Order #${data.order_id} sent to kitchen!`);
    } else {
        showToast(data.error || 'Order failed', 'error');
    }
}
</script>
