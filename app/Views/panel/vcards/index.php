<?php $pageTitle = 'Digital V-Cards & NFC Profiles'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Digital Visiting Cards</h3>
        <p class="text-xs text-zinc-400">Share contact, WhatsApp, socials, and downloadable <code class="px-1 py-0.5 rounded bg-white/10">.vcf</code> via link, QR, or NFC tap.</p>
    </div>
    <button onclick="toggleModal('addCardModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient">+ New V-Card</button>
</div>

<div class="glass-dark rounded-2xl overflow-x-auto mb-5">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-white/10">
            <tr>
                <th class="px-4 py-3.5">Photo</th>
                <th class="px-4 py-3.5">Name &amp; V-Card URL</th>
                <th class="px-4 py-3.5">Status</th>
                <th class="px-4 py-3.5">Role / Company</th>
                <th class="px-4 py-3.5 text-center">Views</th>
                <th class="px-4 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            <?php if (empty($cards)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-zinc-400 text-sm">
                        No Digital V-Cards yet. Click <strong>+ New V-Card</strong> to create your first profile.
                    </td>
                </tr>
            <?php else: foreach ($cards as $c):
                $publicUrl = base_url('c/' . $c['slug']);
            ?>
            <tr class="hover:bg-white/[0.025]">
                <td class="px-4 py-3">
                    <?php if (!empty($c['avatar_url'])): ?>
                        <div class="w-12 h-12 rounded-xl bg-white p-0.5 border border-white/20 overflow-hidden shadow">
                            <img src="<?= e($c['avatar_url']) ?>" alt="<?= e($c['full_name']) ?>" class="w-full h-full object-cover rounded-lg">
                        </div>
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-lg text-[#100d06] shadow" style="background: linear-gradient(145deg, #f3d98b 0%, <?= e($c['theme_color'] ?: '#d4af37') ?> 100%)">
                            <?= e(strtoupper(substr($c['full_name'], 0, 1))) ?>
                        </div>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                    <div class="font-extrabold text-white tracking-wide"><?= e($c['full_name']) ?></div>
                    <div class="flex items-center gap-2 mt-0.5">
                        <code class="text-[11px] text-sky-400">/c/<?= e($c['slug']) ?></code>
                        <button type="button" onclick="copyText('<?= e($publicUrl) ?>', 'V-Card link copied!')" class="text-[10px] text-zinc-400 hover:text-white underline">Copy</button>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-emerald-500/20 text-emerald-300 border-emerald-400/25">Active</span>
                </td>
                <td class="px-4 py-3">
                    <div class="font-semibold text-white text-xs"><?= e($c['job_title'] ?: 'Digital Profile') ?></div>
                    <div class="text-[11px] text-zinc-400"><?= e($c['company'] ?: ($c['owner_name'] ?? '')) ?><?= !empty($c['phone']) ? ' • ' . e($c['phone']) : '' ?></div>
                </td>
                <td class="px-4 py-3 text-center font-bold text-amber-300"><?= number_format((int) $c['views']) ?></td>
                <td class="px-4 py-3 text-right">
                    <div class="flex justify-end gap-1.5">
                        <a href="/panel/vcards/<?= (int) $c['id'] ?>" class="px-2.5 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-400/25 text-[11px] font-semibold text-indigo-200">Edit</a>
                        <a href="/c/<?= e($c['slug']) ?>" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-sky-300">Open ↗</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<div id="addCardModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-md border border-white/15">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">Create Digital V-Card</h4>
            <button onclick="toggleModal('addCardModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/vcards" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="full_name" required placeholder="Full Name" class="input-dark">
            <input type="text" name="job_title" placeholder="Job Title (e.g. Founder & CEO)" class="input-dark">
            <input type="text" name="company" placeholder="Company Name" class="input-dark">
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="phone" placeholder="Phone / WhatsApp" class="input-dark">
                <input type="color" name="theme_color" value="#0ea5e9" class="h-11 w-full rounded-xl bg-transparent border border-white/15">
            </div>
            <input type="email" name="email" placeholder="Email Address" class="input-dark">
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Create V-Card</button>
        </form>
    </div>
</div>
