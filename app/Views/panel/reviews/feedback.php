<?php $pageTitle = 'Private Feedback Inbox (1–3★)'; ?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Intercepted Negative Feedback</h3>
        <p class="text-xs text-zinc-400">Low ratings (1–3★) stay private here so you can resolve issues before they go public.</p>
    </div>
    <div class="flex gap-2 text-xs">
        <a href="/panel/reviews/feedback" class="px-3 py-1.5 rounded-lg border <?= $statusFilter === '' ? 'bg-white/15 border-white/25 text-white' : 'bg-white/5 border-white/10 text-zinc-400' ?>">All</a>
        <a href="/panel/reviews/feedback?status=new" class="px-3 py-1.5 rounded-lg border <?= $statusFilter === 'new' ? 'bg-rose-500/20 border-rose-400/30 text-rose-200' : 'bg-white/5 border-white/10 text-zinc-400' ?>">New</a>
        <a href="/panel/reviews/feedback?status=in_progress" class="px-3 py-1.5 rounded-lg border <?= $statusFilter === 'in_progress' ? 'bg-amber-500/20 border-amber-400/30 text-amber-200' : 'bg-white/5 border-white/10 text-zinc-400' ?>">In Progress</a>
        <a href="/panel/reviews/feedback?status=resolved" class="px-3 py-1.5 rounded-lg border <?= $statusFilter === 'resolved' ? 'bg-emerald-500/20 border-emerald-400/30 text-emerald-200' : 'bg-white/5 border-white/10 text-zinc-400' ?>">Resolved</a>
    </div>
</div>

<div class="space-y-4">
    <?php if (empty($items)): ?>
        <div class="glass-dark rounded-2xl p-12 text-center text-zinc-400">No private feedback entries match this filter.</div>
    <?php else: foreach ($items as $fb): ?>
        <div class="glass-dark rounded-2xl p-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-3">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-bold text-white"><?= e($fb['customer_name']) ?></span>
                        <span class="text-amber-400 text-sm"><?= str_repeat('★', (int) $fb['rating']) ?><span class="text-zinc-600"><?= str_repeat('★', 5 - (int) $fb['rating']) ?></span></span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] uppercase font-bold <?= $fb['status'] === 'new' ? 'bg-rose-500/20 text-rose-300' : ($fb['status'] === 'resolved' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300') ?>"><?= e($fb['status']) ?></span>
                    </div>
                    <div class="text-xs text-zinc-400 mt-1">
                        <?= e($fb['business_name']) ?> • <?= time_ago($fb['created_at']) ?>
                        <?php if ($fb['customer_phone']): ?> • <a href="tel:<?= e($fb['customer_phone']) ?>" class="text-sky-400 hover:underline"><?= e($fb['customer_phone']) ?></a><?php endif; ?>
                        <?php if ($fb['customer_email']): ?> • <?= e($fb['customer_email']) ?><?php endif; ?>
                    </div>
                </div>
            </div>

            <p class="text-sm text-zinc-200 bg-white/5 rounded-xl p-4 border border-white/10 mb-4"><?= e($fb['message']) ?></p>

            <form action="/panel/reviews/feedback/<?= (int) $fb['id'] ?>/status" method="POST" class="flex flex-col sm:flex-row gap-2">
                <?= \App\Core\Csrf::field() ?>
                <input type="text" name="internal_note" value="<?= e($fb['internal_note'] ?? '') ?>" placeholder="Internal resolution note..." class="input-dark text-xs flex-1">
                <select name="status" class="input-dark text-xs sm:w-40">
                    <option value="new" <?= $fb['status'] === 'new' ? 'selected' : '' ?>>New</option>
                    <option value="in_progress" <?= $fb['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="resolved" <?= $fb['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-bold text-white transition">Update</button>
            </form>
        </div>
    <?php endforeach; endif; ?>
</div>
