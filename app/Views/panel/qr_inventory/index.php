<?php $pageTitle = 'Dynamic QR Studio — 50-Slot Inventory'; ?>

<!-- Header Actions -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-white">QR Code Inventory (QR001 – QR050)</h3>
        <p class="text-xs text-zinc-400">Fixed 50-slot permanent inventory. Upload real QR images, assign/reassign to businesses, and keep dynamic URLs permanently intact.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="/panel/qr-inventory/history" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-white transition">Assignment History</a>
        <button type="button" onclick="toggleModal('bulkUploadModal', true)" class="px-4 py-2.5 rounded-xl font-bold text-xs text-white brand-gradient shadow-lg shadow-sky-500/20">+ Bulk Upload QR Images (up to 50)</button>
    </div>
</div>

<!-- KPI Summary Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1">Total QR Capacity</div>
        <div class="text-3xl font-black text-white"><?= (int) $stats['total'] ?><span class="text-base text-zinc-500 font-semibold">/<?= (int) $stats['capacity'] ?></span></div>
        <div class="text-[11px] text-sky-400 mt-1"><?= (int) $stats['uploaded'] ?> real images uploaded</div>
    </div>
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1">Available</div>
        <div class="text-3xl font-black text-emerald-400"><?= (int) $stats['available'] ?></div>
        <div class="text-[11px] text-zinc-400 mt-1">Ready to assign</div>
    </div>
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1">Assigned</div>
        <div class="text-3xl font-black text-indigo-400"><?= (int) $stats['assigned'] ?></div>
        <div class="text-[11px] text-zinc-400 mt-1">Active dynamic routes</div>
    </div>
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1">Disabled</div>
        <div class="text-3xl font-black text-rose-400"><?= (int) $stats['disabled'] ?></div>
        <div class="text-[11px] text-zinc-400 mt-1">Paused QR codes</div>
    </div>
    <div class="glass-dark rounded-2xl p-5 col-span-2 sm:col-span-1">
        <div class="text-xs text-zinc-400 mb-1">Total Scans</div>
        <div class="text-3xl font-black text-amber-400"><?= number_format((int) $stats['total_scans']) ?></div>
        <div class="text-[11px] text-zinc-400 mt-1">Across all 50 slots</div>
    </div>
</div>

<!-- Search & Filters -->
<form method="GET" action="/panel/qr-inventory" class="glass-dark rounded-2xl p-4 mb-5 flex flex-wrap items-center gap-3">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search QR ID (QR001), label, business, or company..." class="input-dark text-xs flex-1 min-w-[200px]">
    <select name="status" class="input-dark text-xs w-36">
        <option value="">All Status</option>
        <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Available</option>
        <option value="assigned" <?= $status === 'assigned' ? 'selected' : '' ?>>Assigned</option>
        <option value="disabled" <?= $status === 'disabled' ? 'selected' : '' ?>>Disabled</option>
    </select>
    <select name="image" class="input-dark text-xs w-40">
        <option value="">All Images</option>
        <option value="uploaded" <?= $imageFilter === 'uploaded' ? 'selected' : '' ?>>Image Uploaded</option>
        <option value="missing" <?= $imageFilter === 'missing' ? 'selected' : '' ?>>Missing Image</option>
    </select>
    <select name="per_page" class="input-dark text-xs w-28">
        <option value="10" <?= $perPage === 10 ? 'selected' : '' ?>>10 / page</option>
        <option value="25" <?= $perPage === 25 ? 'selected' : '' ?>>25 / page</option>
        <option value="50" <?= $perPage === 50 ? 'selected' : '' ?>>50 / page</option>
    </select>
    <button type="submit" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">Apply</button>
    <?php if ($q !== '' || $status !== '' || $imageFilter !== ''): ?>
        <a href="/panel/qr-inventory" class="text-xs text-zinc-400 hover:text-white px-2">Reset</a>
    <?php endif; ?>
</form>

<!-- Inventory Table -->
<div class="glass-dark rounded-2xl overflow-x-auto mb-5">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-white/10">
            <tr>
                <th class="px-4 py-3.5">QR Image</th>
                <th class="px-4 py-3.5">QR ID &amp; Dynamic URL</th>
                <th class="px-4 py-3.5">Status</th>
                <th class="px-4 py-3.5">Assigned Business / Company</th>
                <th class="px-4 py-3.5 text-center">Scans</th>
                <th class="px-4 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            <?php if (empty($items)): ?>
                <tr><td colspan="6" class="px-6 py-10 text-center text-zinc-400 text-sm">No QR codes match your current search/filter.</td></tr>
            <?php else: foreach ($items as $qr):
                $hasImg = !empty($qr['image_path']);
                $imgUrl = $hasImg ? '/qr-image/' . rawurlencode($qr['qr_code']) : '';
                $dynUrl = base_url('q/' . $qr['qr_code']);
                $badgeClass = match ($qr['status']) {
                    'assigned' => 'bg-indigo-500/20 text-indigo-300 border-indigo-400/25',
                    'disabled' => 'bg-rose-500/20 text-rose-300 border-rose-400/25',
                    default => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/25',
                };
            ?>
            <tr class="hover:bg-white/[0.025]">
                <td class="px-4 py-3">
                    <?php if ($hasImg): ?>
                        <button type="button" onclick="openPreview('<?= e($qr['qr_code']) ?>', '<?= e($imgUrl) ?>', '<?= e($dynUrl) ?>', '<?= e($qr['business_name'] ?: 'Unassigned') ?>', '<?= e($qr['status']) ?>')" class="w-12 h-12 rounded-xl bg-white p-1 border border-white/20 overflow-hidden hover:scale-105 transition shadow">
                            <img src="<?= e($imgUrl) ?>" alt="<?= e($qr['qr_code']) ?>" class="w-full h-full object-contain">
                        </button>
                    <?php else: ?>
                        <button type="button" onclick="openUpload(<?= (int) $qr['id'] ?>, '<?= e($qr['qr_code']) ?>')" class="w-12 h-12 rounded-xl border border-dashed border-white/25 bg-white/[0.03] hover:bg-white/10 flex flex-col items-center justify-center text-[9px] text-zinc-400 hover:text-white transition" title="Upload real QR image">
                            <span class="text-sm leading-none">+</span>
                            <span>Upload</span>
                        </button>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                    <div class="font-extrabold text-white tracking-wide"><?= e($qr['qr_code']) ?><?= !empty($qr['label']) ? ' <span class="text-xs font-normal text-zinc-400">• ' . e($qr['label']) . '</span>' : '' ?></div>
                    <div class="flex items-center gap-2 mt-0.5">
                        <code class="text-[11px] text-sky-400">/q/<?= e($qr['qr_code']) ?></code>
                        <button type="button" onclick="copyText('<?= e($dynUrl) ?>', 'Permanent URL copied!')" class="text-[10px] text-zinc-400 hover:text-white underline">Copy</button>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border capitalize <?= $badgeClass ?>"><?= e($qr['status']) ?></span>
                </td>
                <td class="px-4 py-3">
                    <?php if (!empty($qr['business_name'])): ?>
                        <div class="font-semibold text-white text-xs"><?= e($qr['business_name']) ?></div>
                        <div class="text-[11px] text-zinc-400"><?= e($qr['company_name'] ?: '') ?><?= !empty($qr['destination_slug']) ? ' • /r/' . e($qr['destination_slug']) : '' ?></div>
                    <?php else: ?>
                        <span class="text-xs text-zinc-500">— Unassigned —</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 text-center font-bold text-amber-300"><?= number_format((int) $qr['scan_count']) ?></td>
                <td class="px-4 py-3 text-right">
                    <div class="flex justify-end gap-1.5">
                        <button type="button" onclick="openAssign(<?= (int) $qr['id'] ?>, '<?= e($qr['qr_code']) ?>', '<?= (int) ($qr['assigned_business_id'] ?? 0) ?>', '<?= e($qr['label'] ?? '') ?>')" class="px-2.5 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-400/25 text-[11px] font-semibold text-indigo-200">Assign</button>
                        <button type="button" onclick="openReplace(<?= (int) $qr['id'] ?>, '<?= e($qr['qr_code']) ?>', '<?= (int) ($qr['assigned_business_id'] ?? 0) ?>', '<?= e($qr['label'] ?? '') ?>', <?= $hasImg ? 'true' : 'false' ?>)" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-sky-300">Replace</button>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="flex flex-wrap items-center justify-between gap-3 text-xs text-zinc-400 mb-8">
    <div>Showing <?= count($items) ?> of <?= (int) $filteredTotal ?> filtered slot(s) (Total inventory capacity: 50)</div>
    <div class="flex items-center gap-1.5">
        <?php for ($p = 1; $p <= $totalPages; $p++):
            $qs = http_build_query(['q' => $q, 'status' => $status, 'image' => $imageFilter, 'per_page' => $perPage, 'page' => $p]);
        ?>
            <a href="/panel/qr-inventory?<?= e($qs) ?>" class="px-3 py-1.5 rounded-lg border <?= $p === $page ? 'bg-white/15 border-white/30 text-white font-bold' : 'bg-white/5 border-white/10 text-zinc-400 hover:text-white' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
</div>

<!-- Recent Assignment History Snippet -->
<div class="glass-dark rounded-2xl p-6">
    <div class="flex items-center justify-between mb-4">
        <h4 class="font-bold text-white">Recent Inventory Activity</h4>
        <a href="/panel/qr-inventory/history" class="text-xs text-sky-400 hover:underline">Full Audit Log →</a>
    </div>
    <?php if (empty($recentHistory)): ?>
        <p class="text-xs text-zinc-500">No uploads or assignments yet.</p>
    <?php else: ?>
        <div class="space-y-2 text-xs">
            <?php foreach ($recentHistory as $h): ?>
                <div class="flex flex-wrap items-center justify-between gap-2 p-2.5 rounded-xl bg-white/[0.03] border border-white/5">
                    <div>
                        <span class="font-bold text-white"><?= e($h['qr_code']) ?></span>
                        <span class="ml-1.5 px-2 py-0.5 rounded bg-white/10 text-[10px] uppercase text-zinc-200"><?= e($h['action']) ?></span>
                        <?php if ($h['from_business_name'] || $h['to_business_name']): ?>
                            <span class="text-zinc-300 ml-1"><?= e($h['from_business_name'] ?: 'Pool') ?> → <?= e($h['to_business_name'] ?: 'Pool') ?></span>
                        <?php endif; ?>
                        <?php if ($h['notes']): ?>
                            <span class="text-zinc-500 ml-1">(<?= e($h['notes']) ?>)</span>
                        <?php endif; ?>
                    </div>
                    <span class="text-zinc-500"><?= e($h['performed_by_name']) ?> • <?= time_ago($h['created_at']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Single Upload Modal -->
<div id="uploadModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-md border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
            <h4 class="text-lg font-bold text-white">Upload Real QR Image — <span id="upQrLabel" class="text-sky-400"></span></h4>
            <button type="button" onclick="toggleModal('uploadModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <p class="text-xs text-zinc-400">Upload your existing printed PNG, JPG, or WEBP QR image (max 4 MB). Stored securely outside the public web root.</p>
        <form id="uploadForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="file" name="qr_image" accept="image/png,image/jpeg,image/webp" required class="input-dark text-xs">
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm text-white brand-gradient">Save QR Image</button>
        </form>
    </div>
</div>

<!-- Bulk Upload Modal -->
<div id="bulkUploadModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-lg border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
            <h4 class="text-lg font-bold text-white">Bulk Upload QR Images (Max 50)</h4>
            <button type="button" onclick="toggleModal('bulkUploadModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <p class="text-xs text-zinc-400 leading-relaxed">
            Select up to <strong>50 existing QR images</strong> (PNG/JPG/WEBP). Files named like <code>QR001.png</code> … <code>QR050.png</code> automatically map to their exact slot; other filenames fill the next empty slots in order. No fake QR images are ever generated.
        </p>
        <form action="/panel/qr-inventory/bulk-upload" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <input type="file" name="qr_images[]" accept="image/png,image/jpeg,image/webp" multiple required class="input-dark text-xs">
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm text-white brand-gradient">Upload Selected QR Images</button>
        </form>
    </div>
</div>

<!-- Assign / Reassign Modal -->
<div id="assignModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-md border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
            <h4 class="text-lg font-bold text-white">Assign <span id="asQrLabel" class="text-indigo-400"></span></h4>
            <button type="button" onclick="toggleModal('assignModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <form id="assignForm" method="POST" class="space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Select Company / Business *</label>
                <select name="business_id" id="asBizSelect" required class="input-dark text-xs">
                    <option value="">Choose a business...</option>
                    <?php foreach ($businesses as $biz): ?>
                        <option value="<?= (int) $biz['id'] ?>"><?= e($biz['name']) ?> — <?= e($biz['company_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Optional Standee / Placement Label</label>
                <input type="text" name="label" id="asLabelInput" placeholder="e.g. Reception Desk Standee" class="input-dark text-xs">
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Assignment Notes (saved in history)</label>
                <input type="text" name="notes" placeholder="e.g. Delivered to Pune branch" class="input-dark text-xs">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm text-white brand-gradient">Save Assignment</button>
        </form>
    </div>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-sm border border-white/15 text-center space-y-4">
        <div class="flex items-center justify-between">
            <h4 class="text-lg font-bold text-white" id="pvCode">QR001</h4>
            <button type="button" onclick="toggleModal('previewModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>
        <div class="bg-white rounded-2xl p-4 inline-block shadow-2xl">
            <img id="pvImg" src="" alt="QR Preview" class="w-56 h-56 object-contain">
        </div>
        <div class="text-xs text-zinc-300 space-y-1">
            <div>Status: <strong id="pvStatus" class="capitalize text-white"></strong></div>
            <div>Business: <strong id="pvBiz" class="text-white"></strong></div>
            <div class="text-sky-400 break-all pt-1" id="pvUrl"></div>
        </div>
        <div class="flex gap-2">
            <button type="button" onclick="copyText(document.getElementById('pvUrl').textContent, 'Permanent URL copied!')" class="flex-1 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white">Copy URL</button>
            <a id="pvOpenLink" href="#" target="_blank" class="flex-1 py-2.5 rounded-xl brand-gradient text-xs font-bold text-white">Test Redirect ↗</a>
        </div>
    </div>
</div>

<!-- Replace QR Image or Business Assignment Modal -->
<div id="replaceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="glass-dark rounded-3xl p-6 w-full max-w-md border border-white/15 space-y-5">
        <div class="flex items-center justify-between">
            <h4 class="text-lg font-bold text-white">Replace — <span id="rpQrLabel" class="text-sky-400"></span></h4>
            <button type="button" onclick="toggleModal('replaceModal', false)" class="text-zinc-400 hover:text-white">✕</button>
        </div>

        <form id="replaceImageForm" method="POST" enctype="multipart/form-data" class="space-y-3 pb-4 border-b border-white/10" onsubmit="return confirm('Replace the QR image for ' + document.getElementById('rpQrLabel').textContent + '?')">
            <?= \App\Core\Csrf::field() ?>
            <div class="text-xs font-semibold text-zinc-200">Option 1: Replace QR Image</div>
            <p class="text-[11px] text-zinc-400">Upload a new PNG, JPG, or WEBP QR image (max 4 MB). Permanent ID and URL stay unchanged.</p>
            <input type="file" name="qr_image" accept="image/png,image/jpeg,image/webp" required class="input-dark text-xs">
            <button type="submit" class="w-full py-2.5 rounded-xl font-bold text-xs text-white brand-gradient">Confirm &amp; Replace QR Image</button>
        </form>

        <form id="replaceAssignForm" method="POST" class="space-y-3" onsubmit="return confirm('Update the business assignment for ' + document.getElementById('rpQrLabel').textContent + '?')">
            <?= \App\Core\Csrf::field() ?>
            <div class="text-xs font-semibold text-zinc-200">Option 2: Change Business Assignment</div>
            <select name="business_id" id="rpBizSelect" required class="input-dark text-xs">
                <option value="">Choose a business...</option>
                <?php foreach ($businesses as $biz): ?>
                    <option value="<?= (int) $biz['id'] ?>"><?= e($biz['name']) ?> — <?= e($biz['company_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="label" id="rpLabelInput" placeholder="Optional label (e.g. Reception Standee)" class="input-dark text-xs">
            <input type="text" name="notes" placeholder="Reason / note (saved in history)" class="input-dark text-xs">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 font-bold text-xs text-white transition">Confirm &amp; Change Assignment</button>
        </form>
    </div>
</div>

<script>
function openUpload(id, code) {
    document.getElementById('upQrLabel').textContent = code;
    document.getElementById('uploadForm').action = '/panel/qr-inventory/' + id + '/upload';
    toggleModal('uploadModal', true);
}
function openReplace(id, code, bizId, label) {
    document.getElementById('rpQrLabel').textContent = code;
    document.getElementById('replaceImageForm').action = '/panel/qr-inventory/' + id + '/upload';
    document.getElementById('replaceAssignForm').action = '/panel/qr-inventory/' + id + '/assign';
    document.getElementById('rpBizSelect').value = bizId > 0 ? String(bizId) : '';
    document.getElementById('rpLabelInput').value = label || '';
    toggleModal('replaceModal', true);
}
function openAssign(id, code, bizId, label) {
    document.getElementById('asQrLabel').textContent = code;
    document.getElementById('assignForm').action = '/panel/qr-inventory/' + id + '/assign';
    document.getElementById('asBizSelect').value = bizId > 0 ? String(bizId) : '';
    document.getElementById('asLabelInput').value = label || '';
    toggleModal('assignModal', true);
}
function openPreview(code, imgUrl, dynUrl, bizName, status) {
    document.getElementById('pvCode').textContent = code;
    document.getElementById('pvImg').src = imgUrl;
    document.getElementById('pvUrl').textContent = dynUrl;
    document.getElementById('pvBiz').textContent = bizName;
    document.getElementById('pvStatus').textContent = status;
    document.getElementById('pvOpenLink').href = dynUrl;
    toggleModal('previewModal', true);
}
</script>
