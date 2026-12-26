<?php $pageTitle = 'Templates Gallery — 10 Multi-Page Blueprints'; ?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h3 class="text-xl font-bold text-white">Templates Gallery (<?= (int) $totalTemplates ?> Multi-Page Blueprints)</h3>
        <p class="text-xs text-zinc-400">Each template includes <strong class="text-white">5–6 working pages</strong> (Home, About, Services, Gallery, Testimonials, Contact). Master blueprints are <strong class="text-amber-300">read-only</strong> — clicking <strong class="text-white">Use Template</strong> clones an independent copy into <a href="/panel/websites" class="text-sky-400 hover:underline">My Websites</a>.</p>
    </div>
    <a href="/panel/websites" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-white shrink-0 transition">
        Open My Websites →
    </a>
</div>

<!-- Search Bar -->
<form method="GET" action="/panel/websites/templates" class="glass-dark rounded-2xl p-3.5 mb-4 flex flex-wrap items-center gap-3">
    <?php if ($categoryFilter !== ''): ?>
        <input type="hidden" name="category" value="<?= e($categoryFilter) ?>">
    <?php endif; ?>
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search templates by name, niche, category, or layout..." class="input-dark text-xs flex-1 min-w-[220px]">
    <button type="submit" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">Search</button>
    <?php if ($q !== '' || $categoryFilter !== ''): ?>
        <a href="/panel/websites/templates" class="text-xs text-zinc-400 hover:text-white px-2">Reset</a>
    <?php endif; ?>
</form>

<!-- Category Filter Pills -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="/panel/websites/templates<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition <?= $categoryFilter === '' ? 'brand-gradient border-transparent' : 'bg-white/5 border-white/10 text-zinc-300 hover:bg-white/10' ?>">
        All (<?= (int) $totalTemplates ?>)
    </a>
    <?php foreach ($categoryCounts as $cat => $cnt):
        $url = '/panel/websites/templates?' . http_build_query(array_filter(['category' => $cat, 'q' => $q]));
        $active = $categoryFilter === $cat;
    ?>
        <a href="<?= e($url) ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition <?= $active ? 'brand-gradient border-transparent' : 'bg-white/5 border-white/10 text-zinc-300 hover:bg-white/10' ?>">
            <?= e($cat) ?> <span class="opacity-70">(<?= (int) $cnt ?>)</span>
        </a>
    <?php endforeach; ?>
</div>

<!-- Visual Templates Card Grid -->
<?php if (empty($rows)): ?>
    <div class="glass-dark rounded-2xl p-12 text-center text-zinc-400 text-sm">No templates match your search or category.</div>
<?php else: ?>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($rows as $t):
        $key = $t['template_key'];
        $bg = $t['bg_color'] ?: '#070709';
        $text = $t['text_color'] ?: '#f8f2e4';
        $accent = $t['accent_color'] ?: '#d4af37';
        $ly = $t['layout'] ?: 'centered-hero';
        $isLight = (int) $t['is_light'] === 1;
        $used = (int) ($usedCounts[$key] ?? 0);
        $previewUrl = '/template-preview/' . rawurlencode($key);
        $imgUrl = \App\Core\WebsiteTemplates::imageFor((string) $t['niche'], (string) $key);
    ?>
    <div class="glass-dark rounded-2xl overflow-hidden flex flex-col justify-between group hover:-translate-y-0.5 transition-all duration-200 border border-white/10 hover:border-[#d4af37]/35">
        <div>
            <!-- Browser Frame Preview with Real Niche Photo -->
            <div class="relative h-48 overflow-hidden border-b border-white/10" style="background: <?= e($bg) ?>;">
                <img src="<?= e($imgUrl) ?>" alt="<?= e($t['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.12) 45%, <?= e($bg) ?>e8 100%);"></div>

                <!-- Mini Browser Chrome -->
                <div class="absolute inset-x-0 top-0 h-7 px-3 flex items-center justify-between bg-black/45 backdrop-blur-sm">
                    <div class="flex gap-1">
                        <span class="w-2 h-2 rounded-full bg-rose-400/90"></span>
                        <span class="w-2 h-2 rounded-full bg-amber-400/90"></span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400/90"></span>
                    </div>
                    <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full bg-black/50 text-white/90 border border-white/15"><?= e($t['font_family']) ?></span>
                </div>

                <!-- Category & Pages Pill Overlay -->
                <div class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold backdrop-blur-md bg-black/65 text-white border border-white/15">
                        <?= e($t['category']) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold backdrop-blur-md text-white border border-white/20" style="background: <?= e($accent) ?>cc;">
                        <?= count(\App\Core\WebsiteTemplates::pagesFor((string) $key)) ?> Pages
                    </span>
                </div>
            </div>

            <!-- Card Metadata -->
            <div class="p-4">
                <div class="flex items-start justify-between gap-2">
                    <h4 class="font-bold text-white text-sm leading-snug"><?= e($t['name']) ?></h4>
                    <span class="w-3.5 h-3.5 rounded-full shrink-0 border border-white/25 mt-0.5" style="background: <?= e($accent) ?>" title="Accent <?= e($accent) ?>"></span>
                </div>
                <p class="text-[11px] text-zinc-400 mt-1">
                    <?= e($t['niche']) ?> • <?= e(ucwords(str_replace('-', ' ', $ly))) ?> • <?= $isLight ? 'Light' : 'Dark' ?>
                </p>
                <div class="flex flex-wrap gap-1 mt-2">
                    <?php foreach (\App\Core\WebsiteTemplates::pagesFor((string) $key) as $pk => $pl): ?>
                        <a href="<?= e($previewUrl . ($pk === 'home' ? '' : '/' . $pk)) ?>" target="_blank" class="px-1.5 py-0.5 rounded bg-white/5 hover:bg-white/15 border border-white/10 text-[9px] text-zinc-300 transition"><?= e($pl) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="text-[10px] text-zinc-500 mt-2">
                    Master blueprint • <?= $used ?> website<?= $used === 1 ? '' : 's' ?> created
                </div>
            </div>
        </div>

        <!-- Actions: Read-only Preview OR Clone to My Websites -->
        <div class="px-4 pb-4 flex gap-2">
            <a href="<?= e($previewUrl) ?>" target="_blank" class="flex-1 text-center py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-zinc-200 transition">
                Live Preview ↗
            </a>
            <button type="button" onclick="openUseTpl(<?= e(json_encode($key)) ?>, <?= e(json_encode($t['name'])) ?>, <?= e(json_encode($t['category'])) ?>)" class="flex-1 py-2 rounded-xl brand-gradient text-xs font-bold hover:opacity-95 transition">
                Use Template
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Use Template Modal (creates independent editable copy in My Websites) -->
<div id="useTplModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-md border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-lg font-bold text-white">Use Template</h4>
                <p class="text-[11px] text-zinc-400">Cloning <strong id="utTplName" class="text-amber-300"></strong> (<span id="utTplCat"></span>)</p>
            </div>
            <button type="button" onclick="toggleModal('useTplModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-[11px] text-zinc-300">
            This creates a <strong>new editable website inside My Websites</strong>. The master template stays untouched and reusable.
        </div>
        <form id="useTplForm" method="POST" class="space-y-3.5">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Your Business / Website Name *</label>
                <input type="text" name="title" id="utTitle" required placeholder="e.g. Dr. Mehta Wellness Clinic" class="input-dark text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="phone" placeholder="Phone / WhatsApp" class="input-dark text-xs">
                <input type="text" name="address" placeholder="City / Location" class="input-dark text-xs">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm brand-gradient">Create Editable Copy in My Websites →</button>
        </form>
    </div>
</div>

<script>
function openUseTpl(key, name, category) {
    document.getElementById('utTplName').textContent = name;
    document.getElementById('utTplCat').textContent = category;
    document.getElementById('utTitle').value = '';
    document.getElementById('useTplForm').action = '/panel/websites/templates/' + encodeURIComponent(key) + '/use';
    toggleModal('useTplModal', true);
    setTimeout(() => document.getElementById('utTitle').focus(), 80);
}
</script>
