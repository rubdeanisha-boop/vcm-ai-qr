<?php
$pageTitle = 'Dashboard Overview';
$convRate = $totalScans > 0 ? round(($positiveClicks / $totalScans) * 100) : 0;
?>
<?php if ($aiStatus['status'] !== 'connected'):
    $isErr = $aiStatus['status'] === 'error';
?>
<div class="mb-6 glass-dark rounded-2xl p-4 <?= $isErr ? 'border-rose-400/35 bg-rose-500/10' : 'border-amber-400/30 bg-amber-500/10' ?> flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="text-sm <?= $isErr ? 'text-rose-200' : 'text-amber-200' ?>">
        <strong>AI <?= e($aiStatus['label']) ?>:</strong> <?= e($aiStatus['message']) ?>
    </div>
    <?php if ($isAdmin): ?>
        <a href="/panel/settings#ai-settings" class="shrink-0 px-4 py-2 rounded-xl <?= $isErr ? 'bg-rose-400 hover:bg-rose-300' : 'bg-amber-400 hover:bg-amber-300' ?> text-slate-950 font-bold text-xs transition">Configure Gemini Key →</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Top KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1">Total QR Scans</div>
        <div class="text-3xl font-black text-white"><?= number_format($totalScans) ?></div>
        <div class="text-[11px] text-sky-400 mt-1"><?= $totalBusinesses ?> active review QR(s)</div>
    </div>
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1">Google Review Clicks</div>
        <div class="text-3xl font-black text-emerald-400"><?= number_format($positiveClicks) ?></div>
        <div class="text-[11px] text-zinc-400 mt-1"><?= $convRate ?>% click rate</div>
    </div>
    <div class="glass-dark rounded-2xl p-5">
        <div class="text-xs text-zinc-400 mb-1"><?= $isAdmin ? 'Total Agency Clients' : 'Active Digital Assets' ?></div>
        <div class="text-3xl font-black text-indigo-400"><?= $isAdmin ? $totalClients : ($totalWebsites + $totalVCards) ?></div>
        <div class="text-[11px] text-zinc-400 mt-1"><?= $totalWebsites ?> sites • <?= $totalVCards ?> cards</div>
    </div>
</div>

<!-- 4-Step Review QR Funnel Analytics -->
<div class="glass-dark rounded-2xl p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
            <h3 class="font-bold text-white">AI Review QR Flow Analytics</h3>
            <p class="text-xs text-zinc-400">End-to-end funnel tracked across QR scans, AI drafts, selections, copies, Google clicks &amp; completions</p>
        </div>
        <a href="/panel/reviews" class="text-xs font-semibold text-sky-400 hover:underline">Manage QR Locations →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-5">
        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-center">
            <div class="text-2xl font-black text-white"><?= number_format($totalScans) ?></div>
            <div class="text-[11px] text-zinc-400 mt-0.5">QR Scans</div>
        </div>
        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-center">
            <div class="text-2xl font-black text-violet-400"><?= number_format($flowAnalytics['ai_generations']) ?></div>
            <div class="text-[11px] text-zinc-400 mt-0.5">AI Generations</div>
        </div>
        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-center">
            <div class="text-2xl font-black text-sky-400"><?= number_format($flowAnalytics['selections']) ?></div>
            <div class="text-[11px] text-zinc-400 mt-0.5">Review Selections</div>
        </div>
        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-center">
            <div class="text-2xl font-black text-amber-400"><?= number_format($flowAnalytics['copy_clicks']) ?></div>
            <div class="text-[11px] text-zinc-400 mt-0.5">Copy Clicks</div>
        </div>
        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-center">
            <div class="text-2xl font-black text-emerald-400"><?= number_format($flowAnalytics['google_clicks']) ?></div>
            <div class="text-[11px] text-zinc-400 mt-0.5">Google Clicks</div>
        </div>
        <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 text-center">
            <div class="text-2xl font-black text-teal-300"><?= number_format($flowAnalytics['completed']) ?></div>
            <div class="text-[11px] text-zinc-400 mt-0.5">Completed Flows</div>
        </div>
    </div>
    <div class="grid sm:grid-cols-5 gap-2">
        <?php
        $totalRated = max(1, array_sum($ratingBreakdown));
        for ($s = 5; $s >= 1; $s--):
            $cnt = $ratingBreakdown[$s] ?? 0;
            $pct = round(($cnt / $totalRated) * 100);
        ?>
        <div class="p-2.5 rounded-xl bg-white/[0.04] border border-white/5">
            <div class="flex justify-between text-[11px] mb-1">
                <span class="font-bold text-amber-300"><?= $s ?> ★</span>
                <span class="text-zinc-400"><?= $cnt ?> (<?= $pct ?>%)</span>
            </div>
            <div class="h-1.5 rounded-full bg-white/10 overflow-hidden">
                <div class="h-full rounded-full bg-gradient-to-r from-violet-500 to-amber-400" style="width: <?= $pct ?>%"></div>
            </div>
        </div>
        <?php endfor; ?>
    </div>
</div>

<!-- Product Quick Launch Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
    <a href="/panel/reviews" class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition group">
        <div class="text-xs font-semibold text-amber-400 mb-1">AI Reviews QR</div>
        <div class="text-2xl font-black text-white"><?= $totalBusinesses ?></div>
        <div class="text-[11px] text-zinc-400 mt-1 group-hover:text-white">Manage →</div>
    </a>
    <a href="/panel/websites" class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition group">
        <div class="text-xs font-semibold text-sky-400 mb-1">Websites</div>
        <div class="text-2xl font-black text-white"><?= $totalWebsites ?></div>
        <div class="text-[11px] text-zinc-400 mt-1 group-hover:text-white">Builder →</div>
    </a>
    <a href="/panel/vcards" class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition group">
        <div class="text-xs font-semibold text-emerald-400 mb-1">Digital V-Cards</div>
        <div class="text-2xl font-black text-white"><?= $totalVCards ?></div>
        <div class="text-[11px] text-zinc-400 mt-1 group-hover:text-white">Edit →</div>
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
    <!-- Analytics Chart -->
    <div class="lg:col-span-2 glass-dark rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-white">7-Day QR Scan & Google Redirect Activity</h3>
                <p class="text-xs text-zinc-400">Live scan telemetry from your smart QR pages</p>
            </div>
        </div>
        <div class="h-64">
            <canvas id="scanChart"></canvas>
        </div>
    </div>

    <!-- Top Businesses -->
    <div class="glass-dark rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-white">Top QR Locations</h3>
            <a href="/panel/reviews" class="text-xs text-sky-400 hover:underline">All</a>
        </div>
        <div class="space-y-3">
            <?php if (empty($topBusinesses)): ?>
                <p class="text-sm text-zinc-500">No businesses yet. Add your first AI Review QR!</p>
            <?php else: foreach ($topBusinesses as $biz): ?>
                <a href="/panel/reviews/<?= (int) $biz['id'] ?>" class="block p-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-sm text-white truncate"><?= e($biz['name']) ?></span>
                        <span class="text-xs font-bold text-sky-400"><?= (int) $biz['total_scans'] ?> scans</span>
                    </div>
                    <div class="text-[11px] text-zinc-400 mt-0.5"><?= e($biz['category']) ?> • <?= (int) $biz['positive_clicks'] ?> Google clicks</div>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('scanChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [
                {
                    label: 'Total QR Scans',
                    data: <?= json_encode($chartTotal) ?>,
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                },
                {
                    label: '4–5★ Google Clicks',
                    data: <?= json_encode($chartPositive) ?>,
                    borderColor: '#34d399',
                    backgroundColor: 'rgba(52, 211, 153, 0.08)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#a1a1aa', font: { size: 11 } } } },
            scales: {
                x: { ticks: { color: '#71717a' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { beginAtZero: true, ticks: { color: '#71717a', precision: 0 }, grid: { color: 'rgba(255,255,255,0.06)' } }
            }
        }
    });
});
</script>
