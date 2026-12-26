<?php
$title = $program['title'] . ' — Loyalty Card';
$accent = $program['accent_color'] ?: '#6366f1';
$req = (int) $program['stamps_required'];
?>
<div class="max-w-sm mx-auto px-4 pt-8 pb-6">
    <div class="rounded-3xl p-6 text-white shadow-2xl border border-white/15 mb-5" style="background: linear-gradient(145deg, <?= e($accent) ?> 0%, #0b0b18 85%);">
        <div class="text-xs uppercase tracking-widest text-white/75 font-semibold"><?= e($program['business_name']) ?></div>
        <h1 class="text-2xl font-black mt-1"><?= e($program['title']) ?></h1>
        <p class="text-xs text-white/85 mt-2 p-2.5 rounded-xl bg-black/25">🎁 Reward: <strong><?= e($program['reward_title']) ?></strong></p>
        <div id="stampGrid" class="grid grid-cols-4 gap-2.5 mt-5"></div>
        <p id="cardStatus" class="text-xs text-center text-white/85 mt-4 font-medium">Enter your phone number below to view your stamps.</p>
    </div>

    <div class="glass-dark rounded-3xl p-6 space-y-3">
        <input type="tel" id="lp_phone" placeholder="Enter Your Phone Number" class="input-dark text-sm">
        <input type="text" id="lp_name" placeholder="Your Name (if joining for first time)" class="input-dark text-sm">
        <button type="button" onclick="checkCard()" class="w-full py-3 rounded-2xl text-white font-extrabold text-sm" style="background: <?= e($accent) ?>">
            Check My Stamps / Join
        </button>
        <p class="text-[11px] text-zinc-400 text-center pt-1"><?= e($program['terms']) ?></p>
    </div>
</div>

<script>
const progSlug = <?= json_encode($program['slug']) ?>;
const stampsReq = <?= $req ?>;

function renderStamps(current) {
    const grid = document.getElementById('stampGrid');
    grid.innerHTML = '';
    for (let i = 1; i <= stampsReq; i++) {
        const filled = i <= current;
        const box = document.createElement('div');
        box.className = `aspect-square rounded-2xl flex items-center justify-center text-lg font-black border ${filled ? 'bg-white text-indigo-700 border-white shadow-lg' : 'bg-white/10 text-white/40 border-white/20'}`;
        box.textContent = filled ? '★' : i;
        grid.appendChild(box);
    }
}
renderStamps(0);

async function checkCard() {
    const phone = document.getElementById('lp_phone').value.trim();
    const name = document.getElementById('lp_name').value.trim();
    if (phone.length < 7) return showToast('Enter a valid phone number', 'error');
    const res = await fetch('/api/loyalty/lookup', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ slug: progSlug, phone, name })
    });
    const data = await res.json().catch(() => ({}));
    if (res.ok && data.ok) {
        const c = data.customer;
        renderStamps(parseInt(c.stamps, 10));
        const msg = c.stamps >= stampsReq
            ? `🎉 Congrats ${c.name}! You have ${c.stamps}/${stampsReq} stamps. Show this screen to redeem!`
            : `Hi ${c.name}! You have ${c.stamps}/${stampsReq} stamps (${stampsReq - c.stamps} more for your reward).`;
        document.getElementById('cardStatus').textContent = msg;
        showToast('Stamp card loaded!');
    } else {
        showToast(data.error || 'Lookup failed', 'error');
    }
}
</script>
