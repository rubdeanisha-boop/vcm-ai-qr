<?php $pageTitle = 'QR Assignment History Audit Log'; ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Complete Assignment History<?= $filterCode ? ' — ' . e($filterCode) : '' ?></h3>
        <p class="text-xs text-zinc-400">Tracks every assignment, reassignment, unassignment, status change, and real QR image upload.</p>
    </div>
    <div class="flex gap-2">
        <?php if ($filterCode): ?>
            <a href="/panel/qr-inventory/history" class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-zinc-200">Show All 50</a>
        <?php endif; ?>
        <a href="/panel/qr-inventory" class="px-4 py-2 rounded-xl brand-gradient text-xs font-bold text-white">← Back to Inventory</a>
    </div>
</div>

<div class="glass-dark rounded-2xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-white/10">
            <tr>
                <th class="px-5 py-3.5">Date &amp; Time</th>
                <th class="px-5 py-3.5">QR ID</th>
                <th class="px-5 py-3.5">Action</th>
                <th class="px-5 py-3.5">From → To</th>
                <th class="px-5 py-3.5">By</th>
                <th class="px-5 py-3.5">Notes</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5 text-xs">
            <?php if (empty($logs)): ?>
                <tr><td colspan="6" class="px-6 py-10 text-center text-zinc-500">No history events recorded yet.</td></tr>
            <?php else: foreach ($logs as $l): ?>
                <tr class="hover:bg-white/[0.025]">
                    <td class="px-5 py-3.5 text-zinc-400 whitespace-nowrap"><?= e($l['created_at']) ?></td>
                    <td class="px-5 py-3.5 font-bold text-white"><?= e($l['qr_code']) ?></td>
                    <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full bg-white/10 text-[10px] uppercase font-bold text-zinc-200"><?= e($l['action']) ?></span></td>
                    <td class="px-5 py-3.5 text-zinc-300">
                        <?php if ($l['from_business_name'] || $l['to_business_name']): ?>
                            <?= e($l['from_business_name'] ?: 'Available Pool') ?> → <strong class="text-white"><?= e($l['to_business_name'] ?: 'Available Pool') ?></strong>
                        <?php else: ?>
                            <span class="text-zinc-500">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3.5 text-zinc-300"><?= e($l['performed_by_name'] ?: 'System') ?></td>
                    <td class="px-5 py-3.5 text-zinc-400"><?= e($l['notes'] ?: '—') ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
