<?php $pageTitle = 'My Websites — Editable Copies'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">My Websites (<?= (int) $totalCount ?> Editable Copies)</h3>
        <p class="text-xs text-zinc-400">Your editable websites live here separately — editing a site here <strong class="text-amber-300">never changes</strong> any master template.</p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="/panel/websites/templates" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-white transition">Browse Templates Gallery</a>
        <button onclick="toggleModal('addSiteModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient">+ Create Website</button>
    </div>
</div>

<!-- Search, Category & Layout Filter -->
<form method="GET" action="/panel/websites" class="glass-dark rounded-2xl p-4 mb-5 flex flex-wrap items-center gap-3">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search website name, slug, or template..." class="input-dark text-xs flex-1 min-w-[180px]">
    <select name="category" class="input-dark text-xs w-52">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $categoryFilter === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="layout" class="input-dark text-xs w-44">
        <option value="">All 10 Layouts</option>
        <?php foreach ($uniqueLayouts as $ly): ?>
            <option value="<?= e($ly) ?>" <?= $layoutFilter === $ly ? 'selected' : '' ?>><?= e(ucwords(str_replace('-', ' ', $ly))) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="per_page" class="input-dark text-xs w-28">
        <option value="15" <?= $perPage === 15 ? 'selected' : '' ?>>15 / page</option>
        <option value="25" <?= $perPage === 25 ? 'selected' : '' ?>>25 / page</option>
        <option value="50" <?= $perPage === 50 ? 'selected' : '' ?>>50 / page</option>
    </select>
    <button type="submit" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">Apply</button>
    <?php if ($q !== '' || $categoryFilter !== '' || $layoutFilter !== ''): ?>
        <a href="/panel/websites" class="text-xs text-zinc-400 hover:text-white px-2">Reset</a>
    <?php endif; ?>
</form>

<!-- Sleek Horizontal Row Table -->
<div class="glass-dark rounded-2xl overflow-x-auto mb-5">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-white/10">
            <tr>
                <th class="px-4 py-3.5">Style</th>
                <th class="px-4 py-3.5">Website &amp; Live URL</th>
                <th class="px-4 py-3.5">Status</th>
                <th class="px-4 py-3.5">Template &amp; Layout</th>
                <th class="px-4 py-3.5 text-center">Views</th>
                <th class="px-4 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            <?php if (empty($sites)): ?>
                <tr><td colspan="6" class="px-6 py-10 text-center text-zinc-400 text-sm">No websites match your search or filter.</td></tr>
            <?php else: foreach ($sites as $s):
                $tpl = \App\Core\WebsiteTemplates::get((string) $s['theme']);
                $liveUrl = base_url('s/' . $s['slug']);
            ?>
            <tr class="hover:bg-white/[0.025]">
                <td class="px-4 py-3">
                    <div class="w-16 h-12 rounded-xl border border-white/20 shadow overflow-hidden bg-black/40">
                        <img src="<?= e(!empty($s['hero_image']) ? $s['hero_image'] : $tpl['image']) ?>" alt="<?= e($s['title']) ?>" loading="lazy" class="w-full h-full object-cover">
                    </div>
                </td>
                <td class="px-4 py-3">
                    <div class="font-extrabold text-white tracking-wide"><?= e($s['title']) ?></div>
                    <div class="flex items-center gap-2 mt-0.5">
                        <code class="text-[11px] text-sky-400">/s/<?= e($s['slug']) ?></code>
                        <button type="button" onclick="copyText('<?= e($liveUrl) ?>', 'Website URL copied!')" class="text-[10px] text-zinc-400 hover:text-white underline">Copy</button>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border capitalize <?= $s['status'] === 'published' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-400/25' : 'bg-zinc-700/60 text-zinc-300 border-white/10' ?>"><?= e($s['status']) ?></span>
                </td>
                <td class="px-4 py-3">
                    <div class="font-semibold text-white text-xs"><?= e($tpl['name']) ?> <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-amber-500/15 text-amber-200 border border-amber-400/20"><?= e($tpl['category']) ?></span></div>
                    <div class="text-[11px] text-zinc-400 flex items-center gap-1.5 mt-0.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full border border-white/20" style="background: <?= e($tpl['accent']) ?>"></span>
                        <?= e(ucwords(str_replace('-', ' ', $tpl['layout']))) ?> • <?= e($tpl['font']) ?>
                    </div>
                </td>
                <td class="px-4 py-3 text-center font-bold text-amber-300"><?= number_format((int) $s['views']) ?></td>
                <td class="px-4 py-3 text-right">
                    <div class="flex justify-end gap-1.5">
                        <a href="/panel/websites/<?= (int) $s['id'] ?>" class="px-2.5 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-400/25 text-[11px] font-semibold text-indigo-200">Edit</a>
                        <a href="/s/<?= e($s['slug']) ?>" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-sky-300">Live ↗</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="flex flex-wrap items-center justify-between gap-3 text-xs text-zinc-400">
    <div>Showing <?= count($sites) ?> of <?= (int) $filteredTotal ?> website(s)</div>
    <div class="flex items-center gap-1.5">
        <?php for ($p = 1; $p <= $totalPages; $p++):
            $qs = http_build_query(['q' => $q, 'category' => $categoryFilter, 'layout' => $layoutFilter, 'per_page' => $perPage, 'page' => $p]);
        ?>
            <a href="/panel/websites?<?= e($qs) ?>" class="px-3 py-1.5 rounded-lg border <?= $p === $page ? 'bg-white/15 border-white/30 text-white font-bold' : 'bg-white/5 border-white/10 text-zinc-400 hover:text-white' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<!-- Create Website Modal (all 50 templates) -->
<div id="addSiteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-md border border-white/15">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">New Single-Page Website</h4>
            <button onclick="toggleModal('addSiteModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/websites" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="title" required placeholder="Business Name" class="input-dark">
            <select name="theme" class="input-dark">
                <?php foreach ($templates as $tKey => $tVal): ?>
                    <option value="<?= e($tKey) ?>">[<?= e($tVal['category']) ?>] <?= e($tVal['name']) ?> — <?= e($tVal['layout']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="phone" placeholder="Phone / WhatsApp" class="input-dark">
                <input type="color" name="primary_color" value="#d4af37" class="h-11 w-full rounded-xl bg-transparent border border-white/15">
            </div>
            <input type="email" name="email" placeholder="Contact Email" class="input-dark">
            <input type="text" name="address" placeholder="Address / City" class="input-dark">
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Create Website</button>
        </form>
    </div>
</div>
