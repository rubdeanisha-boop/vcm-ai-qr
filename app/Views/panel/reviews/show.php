<?php
$pageTitle = $biz['name'] . ' — QR Studio';
$keywordsStr = implode(', ', $keywords);
$totalRatings = max(1, array_sum($ratingBreakdown));
?>
<div class="no-print flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="/panel/reviews" class="text-xs text-zinc-400 hover:text-white transition">← Back to All QR Locations</a>
    <div class="flex flex-wrap gap-2">
        <a href="<?= e($qrPageUrl) ?>" target="_blank" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-white transition">Open Customer Page ↗</a>
        <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl brand-gradient text-xs font-bold text-white shadow-lg shadow-sky-500/20">Print Standee Poster</button>
        <form action="/panel/reviews/<?= (int) $biz['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this business QR and all its feedback?')" class="inline">
            <?= \App\Core\Csrf::field() ?>
            <button class="px-3 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-400/25 text-xs text-rose-300 transition">Delete</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Printable QR Standee Poster Preview -->
    <div class="lg:col-span-5">
        <div id="standee-poster" class="rounded-3xl p-8 text-center shadow-2xl border border-white/15" style="background: linear-gradient(160deg, <?= e($biz['brand_color'] ?: '#0ea5e9') ?> 0%, #090915 70%);">
            <?php if (!empty($biz['logo_url'])): ?>
                <img src="<?= e($biz['logo_url']) ?>" alt="Logo" class="h-16 w-16 mx-auto rounded-2xl object-cover shadow-xl mb-4 bg-white p-1">
            <?php else: ?>
                <div class="w-16 h-16 mx-auto rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-2xl font-black text-white mb-4">
                    <?= e(strtoupper(substr($biz['name'], 0, 1))) ?>
                </div>
            <?php endif; ?>
            <h3 class="text-2xl font-black text-white tracking-tight"><?= e($biz['name']) ?></h3>
            <p class="text-xs text-white/80 mt-1 mb-5"><?= e($biz['category']) ?></p>

            <div class="text-amber-300 text-3xl tracking-widest mb-3">★★★★★</div>
            <p class="text-sm font-bold text-white mb-5">Scan to Rate Us & Leave a Quick Review!</p>

            <div class="bg-white p-4 rounded-2xl inline-block shadow-2xl mb-5">
                <div id="qr-container"></div>
            </div>

            <div class="text-[11px] font-semibold text-white/85 uppercase tracking-widest">No App Needed • Takes 15 Seconds</div>
            <div class="text-[10px] text-white/55 mt-2 break-all"><?= e($qrPageUrl) ?></div>
        </div>

        <div class="no-print mt-4 flex gap-2">
            <button type="button" onclick="downloadQrCanvas('qr-container', '<?= e($biz['slug']) ?>-qr.png')" class="flex-1 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-xs font-bold text-white transition">Download QR PNG</button>
            <button type="button" onclick="copyText('<?= e($qrPageUrl) ?>', 'Review QR URL copied!')" class="flex-1 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-zinc-200 transition">Copy Short Link</button>
        </div>
    </div>

    <!-- Settings & Analytics -->
    <div class="no-print lg:col-span-7 space-y-6">
        <!-- Quick Metrics: Full 4-Step Funnel -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div class="glass-dark rounded-2xl p-4 text-center">
                <div class="text-2xl font-black text-white"><?= (int) $biz['total_scans'] ?></div>
                <div class="text-[11px] text-zinc-400">QR Scans</div>
            </div>
            <div class="glass-dark rounded-2xl p-4 text-center">
                <div class="text-2xl font-black text-violet-400"><?= (int) $flowStats['ai_generations'] ?></div>
                <div class="text-[11px] text-zinc-400">AI Generations</div>
            </div>
            <div class="glass-dark rounded-2xl p-4 text-center">
                <div class="text-2xl font-black text-sky-400"><?= (int) $flowStats['selections'] ?></div>
                <div class="text-[11px] text-zinc-400">Selections</div>
            </div>
            <div class="glass-dark rounded-2xl p-4 text-center">
                <div class="text-2xl font-black text-amber-400"><?= (int) $flowStats['copy_clicks'] ?></div>
                <div class="text-[11px] text-zinc-400">Copy Clicks</div>
            </div>
            <div class="glass-dark rounded-2xl p-4 text-center">
                <div class="text-2xl font-black text-emerald-400"><?= (int) $flowStats['google_clicks'] ?></div>
                <div class="text-[11px] text-zinc-400">Google Link Clicks</div>
            </div>
            <div class="glass-dark rounded-2xl p-4 text-center">
                <div class="text-2xl font-black text-teal-300"><?= (int) $flowStats['completed'] ?></div>
                <div class="text-[11px] text-zinc-400">Completed Flows</div>
            </div>
        </div>

        <!-- Rating Distribution -->
        <div class="glass-dark rounded-2xl p-6">
            <h4 class="font-bold text-white mb-4">Star Rating Distribution</h4>
            <div class="space-y-2.5">
                <?php for ($s = 5; $s >= 1; $s--):
                    $cnt = $ratingBreakdown[$s];
                    $pct = round(($cnt / $totalRatings) * 100);
                    $barColor = $s >= 4 ? 'bg-emerald-400' : ($s === 3 ? 'bg-amber-400' : 'bg-rose-400');
                ?>
                <div class="flex items-center gap-3 text-xs">
                    <span class="w-8 font-bold text-amber-300"><?= $s ?> ★</span>
                    <div class="flex-1 h-2.5 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full <?= $barColor ?> rounded-full" style="width: <?= $pct ?>%"></div>
                    </div>
                    <span class="w-10 text-right text-zinc-400"><?= $cnt ?></span>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="/panel/reviews/<?= (int) $biz['id'] ?>" method="POST" enctype="multipart/form-data" class="glass-dark rounded-2xl p-6 space-y-4">
            <?= \App\Core\Csrf::field() ?>
            <h4 class="font-bold text-white">QR & AI Review Configuration</h4>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Business Name</label>
                    <input type="text" name="name" value="<?= e($biz['name']) ?>" required class="input-dark">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Category</label>
                    <input type="text" name="category" value="<?= e($biz['category']) ?>" class="input-dark">
                </div>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Business Description (shown on QR review page)</label>
                <textarea name="description" rows="2" placeholder="Short description of your business..." class="input-dark"><?= e($biz['description'] ?? '') ?></textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Branch ID (optional)</label>
                    <input type="text" name="branch_id" value="<?= e($biz['branch_id'] ?? '') ?>" placeholder="e.g. main-branch" class="input-dark">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Address / City</label>
                    <input type="text" name="address" value="<?= e($biz['address'] ?? '') ?>" class="input-dark">
                </div>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Google Review URL</label>
                <input type="url" name="google_review_url" value="<?= e($biz['google_review_url']) ?>" placeholder="https://search.google.com/local/writereview?placeid=..." class="input-dark">
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">AI Highlight Keywords (comma-separated chips shown to guests)</label>
                <input type="text" name="keywords" value="<?= e($keywordsStr) ?>" class="input-dark">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Phone</label>
                    <input type="text" name="phone" value="<?= e($biz['phone']) ?>" class="input-dark">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Standee Brand Color</label>
                    <input type="color" name="brand_color" value="<?= e($biz['brand_color'] ?: '#0ea5e9') ?>" class="h-11 w-full rounded-xl bg-transparent border border-white/15 cursor-pointer">
                </div>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Update Logo (optional)</label>
                <input type="file" name="logo_file" accept="image/*" class="input-dark text-xs">
            </div>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-sm text-white brand-gradient">Save QR Settings</button>
        </form>

        <!-- Recent 4-Step Review Flow Records -->
        <div class="glass-dark rounded-2xl p-6">
            <h4 class="font-bold text-white mb-4">Recent Customer Review Flows</h4>
            <?php if (empty($recentFlows)): ?>
                <p class="text-xs text-zinc-500">No review flows recorded yet.</p>
            <?php else: ?>
                <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                    <?php foreach ($recentFlows as $rf): ?>
                        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-xs space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-amber-300"><?= $rf['rating'] ? str_repeat('★', (int) $rf['rating']) . ' (' . (int) $rf['rating'] . '/5)' : 'Unrated' ?></span>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] uppercase font-bold bg-white/10 text-zinc-200"><?= e($rf['status']) ?></span>
                                    <span class="text-zinc-500"><?= time_ago($rf['created_at']) ?></span>
                                </div>
                            </div>
                            <?php if (!empty($rf['customer_feedback'])): ?>
                                <p class="text-zinc-300">Feedback: <?= e($rf['customer_feedback']) ?></p>
                            <?php endif; ?>
                            <?php if ((int) $rf['consent_save_review'] === 1 && !empty($rf['final_review_text'])): ?>
                                <p class="text-emerald-300/90 italic">Saved review (consented): "<?= e($rf['final_review_text']) ?>"</p>
                            <?php endif; ?>
                            <div class="text-[10px] text-zinc-500">
                                QR: <?= e($rf['qr_code_id'] ?: '-') ?> <?= $rf['branch_id'] ? '• Branch: ' . e($rf['branch_id']) : '' ?>
                                • Copies: <?= (int) $rf['copied_count'] ?> • Google click: <?= (int) $rf['google_clicked'] ? 'Yes' : 'No' ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    new QRCode(document.getElementById('qr-container'), {
        text: <?= json_encode($qrPageUrl) ?>,
        width: 210,
        height: 210,
        colorDark: '#09090b',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });
});
</script>
