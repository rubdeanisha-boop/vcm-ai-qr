<?php $pageTitle = 'AI Reviews & Smart QR Locations'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Smart AI Review QR Codes</h3>
        <p class="text-xs text-zinc-400">Customers scan to rate, pick tailored feedback options, generate 3 AI review drafts, and post to Google.</p>
    </div>
    <div class="flex gap-2">
        <button onclick="toggleModal('addBizModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient shadow-lg shadow-sky-500/20">+ Add Business QR</button>
    </div>
</div>

<div class="glass-dark rounded-2xl overflow-x-auto mb-5">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-white/10">
            <tr>
                <th class="px-4 py-3.5">Logo</th>
                <th class="px-4 py-3.5">Business &amp; QR URL</th>
                <th class="px-4 py-3.5">Status</th>
                <th class="px-4 py-3.5">Category / Owner</th>
                <th class="px-4 py-3.5 text-center">Scans</th>
                <th class="px-4 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            <?php if (empty($businesses)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-zinc-400 text-sm">
                        No business QR codes yet. Click <strong>+ Add Business QR</strong> to create your first smart review funnel.
                    </td>
                </tr>
            <?php else: foreach ($businesses as $biz):
                $conv = $biz['total_scans'] > 0 ? round(($biz['positive_clicks'] / $biz['total_scans']) * 100) : 0;
                $publicUrl = base_url('r/' . $biz['slug']);
            ?>
            <tr class="hover:bg-white/[0.025]">
                <td class="px-4 py-3">
                    <?php if (!empty($biz['logo_url'])): ?>
                        <div class="w-12 h-12 rounded-xl bg-white p-1 border border-white/20 overflow-hidden shadow">
                            <img src="<?= e($biz['logo_url']) ?>" alt="<?= e($biz['name']) ?>" class="w-full h-full object-contain rounded-lg">
                        </div>
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-lg text-[#100d06] shadow" style="background: linear-gradient(145deg, #f3d98b 0%, <?= e($biz['brand_color'] ?: '#d4af37') ?> 100%)">
                            <?= e(strtoupper(substr($biz['name'], 0, 1))) ?>
                        </div>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                    <div class="font-extrabold text-white tracking-wide"><?= e($biz['name']) ?></div>
                    <div class="flex items-center gap-2 mt-0.5">
                        <code class="text-[11px] text-sky-400">/r/<?= e($biz['slug']) ?></code>
                        <button type="button" onclick="copyText('<?= e($publicUrl) ?>', 'QR link copied!')" class="text-[10px] text-zinc-400 hover:text-white underline">Copy</button>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border capitalize <?= ($biz['status'] ?? 'active') === 'active' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-400/25' : 'bg-rose-500/20 text-rose-300 border-rose-400/25' ?>"><?= e($biz['status'] ?? 'active') ?></span>
                        <?php if ((int) $biz['unread_feedback'] > 0): ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/25"><?= (int) $biz['unread_feedback'] ?> new</span>
                        <?php endif; ?>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <div class="font-semibold text-white text-xs"><?= e($biz['category'] ?: 'Local Business') ?></div>
                    <div class="text-[11px] text-zinc-400"><?= e($biz['owner_name'] ?? '') ?> • <?= (int) $biz['positive_clicks'] ?> Google clicks (<?= $conv ?>%)</div>
                </td>
                <td class="px-4 py-3 text-center font-bold text-amber-300"><?= number_format((int) $biz['total_scans']) ?></td>
                <td class="px-4 py-3 text-right">
                    <div class="flex justify-end gap-1.5">
                        <a href="/panel/reviews/<?= (int) $biz['id'] ?>" class="px-2.5 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-400/25 text-[11px] font-semibold text-indigo-200">Manage</a>
                        <a href="/r/<?= e($biz['slug']) ?>" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-sky-300">Open ↗</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Business Modal -->
<div id="addBizModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-lg border border-white/15 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">Create AI Review QR Location</h4>
            <button onclick="toggleModal('addBizModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/reviews" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Business Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Royal Salon" class="input-dark">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Category</label>
                    <input type="text" name="category" placeholder="Restaurant, Clinic, Salon..." class="input-dark">
                </div>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Business Description (shown under business name on QR page)</label>
                <textarea name="description" rows="2" placeholder="Short tagline or description of your business..." class="input-dark"></textarea>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Google Review Direct Link (Place ID URL)</label>
                <input type="url" name="google_review_url" placeholder="https://search.google.com/local/writereview?placeid=..." class="input-dark">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <input type="text" name="branch_id" placeholder="Branch ID (optional)" class="input-dark">
                <input type="text" name="phone" placeholder="Phone Number" class="input-dark">
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">AI Highlight Keywords (comma-separated)</label>
                <input type="text" name="keywords" placeholder="friendly staff, hygienic, fast service, affordable" class="input-dark">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <input type="text" name="address" placeholder="Address / City" class="input-dark">
                <input type="color" name="brand_color" value="#5a3b7d" class="h-11 w-full rounded-xl bg-transparent border border-white/15 cursor-pointer">
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Optional Business Logo</label>
                <input type="file" name="logo_file" accept="image/*" class="input-dark text-xs">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Create Smart QR</button>
        </form>
    </div>
</div>
