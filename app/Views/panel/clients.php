<?php $pageTitle = 'Agency Clients & Workspaces'; ?>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">Client Accounts</h3>
        <p class="text-xs text-zinc-400">Create and manage white-label SaaS client workspaces and subscriptions.</p>
    </div>
    <button onclick="toggleModal('addClientModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient shadow-lg shadow-sky-500/20">+ Add Client</button>
</div>

<div class="glass-dark rounded-2xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-white/10">
            <tr>
                <th class="px-5 py-3.5">Client</th>
                <th class="px-5 py-3.5">Role</th>
                <th class="px-5 py-3.5">Assets</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            <?php foreach ($clients as $c): ?>
            <tr class="hover:bg-white/[0.03]">
                <td class="px-5 py-4">
                    <div class="font-semibold text-white"><?= e($c['name']) ?></div>
                    <div class="text-xs text-zinc-400"><?= e($c['email']) ?> <?= $c['phone'] ? '• ' . e($c['phone']) : '' ?></div>
                </td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-white/10 text-zinc-200"><?= e($c['role']) ?></span>
                </td>
                <td class="px-5 py-4 text-xs text-zinc-300">
                    <?= (int) $c['biz_count'] ?> QR • <?= (int) $c['site_count'] ?> Site
                </td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold <?= $c['status'] === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' ?>"><?= e($c['status']) ?></span>
                </td>
                <td class="px-5 py-4 text-right">
                    <?php if ((int) $c['id'] !== (int) \App\Core\Auth::id()): ?>
                    <form action="/panel/clients/<?= (int) $c['id'] ?>/toggle" method="POST" class="inline">
                        <?= \App\Core\Csrf::field() ?>
                        <button class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-xs text-zinc-200 transition">
                            <?= $c['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                        </button>
                    </form>
                    <?php else: ?>
                        <span class="text-xs text-zinc-500">You</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Client Modal -->
<div id="addClientModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-md border border-white/15">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white">Add New Client Account</h4>
            <button onclick="toggleModal('addClientModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form action="/panel/clients" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="name" required placeholder="Full Name / Business Owner" class="input-dark">
            <input type="email" name="email" required placeholder="client@business.com" class="input-dark">
            <input type="text" name="phone" placeholder="+91 98765 43210" class="input-dark">
            <input type="password" name="password" required minlength="6" placeholder="Temporary Password" class="input-dark">
            <select name="role" class="input-dark">
                <option value="business_user">Business Client</option>
                <option value="agency_admin">Agency Admin</option>
            </select>
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient">Create Client</button>
        </form>
    </div>
</div>
