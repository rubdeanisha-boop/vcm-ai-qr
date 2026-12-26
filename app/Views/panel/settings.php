<?php
$pageTitle = 'White-Label Branding & Live AI Settings';
$b = $branding ?? branding();
$hasGemini = trim($ai['gemini_api_key']) !== '';
$hasOpenai = trim($ai['openai_api_key']) !== '';
?>
<form action="/panel/settings" method="POST" enctype="multipart/form-data" class="space-y-6">
    <?= \App\Core\Csrf::field() ?>

    <!-- White-Label Branding -->
    <div class="glass-dark rounded-2xl p-6">
        <h3 class="text-lg font-bold text-white mb-1">Agency White-Label Branding</h3>
        <p class="text-xs text-zinc-400 mb-5">Customize how your landing page, <code class="px-1 py-0.5 rounded bg-white/10">/panel</code> login screen, and sidebar look to clients.</p>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Agency / Brand Name</label>
                <input type="text" name="agency_name" value="<?= e($b['agency_name']) ?>" class="input-dark">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Custom Domain</label>
                <input type="text" name="custom_domain" value="<?= e($b['custom_domain']) ?>" class="input-dark" placeholder="yourdomain.in">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tagline</label>
                <input type="text" name="agency_tagline" value="<?= e($b['tagline']) ?>" class="input-dark">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Primary Brand Color</label>
                <div class="flex gap-2">
                    <input type="color" name="primary_color" value="<?= e($b['primary_color']) ?>" class="h-11 w-14 rounded-xl bg-transparent border border-white/15 cursor-pointer">
                    <input type="text" value="<?= e($b['primary_color']) ?>" oninput="this.previousElementSibling.value=this.value" class="input-dark">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Secondary Brand Color</label>
                <div class="flex gap-2">
                    <input type="color" name="secondary_color" value="<?= e($b['secondary_color']) ?>" class="h-11 w-14 rounded-xl bg-transparent border border-white/15 cursor-pointer">
                    <input type="text" value="<?= e($b['secondary_color']) ?>" oninput="this.previousElementSibling.value=this.value" class="input-dark">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Support Email</label>
                <input type="email" name="support_email" value="<?= e($b['support_email']) ?>" class="input-dark">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Support Phone</label>
                <input type="text" name="support_phone" value="<?= e($b['support_phone']) ?>" class="input-dark">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Upload Brand Logo (PNG/JPG/WEBP)</label>
                <input type="file" name="logo_file" accept="image/*" class="input-dark text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Footer Copyright Text</label>
                <input type="text" name="footer_text" value="<?= e($b['footer_text']) ?>" class="input-dark">
            </div>
        </div>
    </div>

    <!-- Live Gemini / OpenAI Integration -->
    <?php
    $stColor = match ($aiStatus['status']) {
        'connected' => 'bg-emerald-500/15 border-emerald-400/35 text-emerald-200',
        'error' => 'bg-rose-500/15 border-rose-400/35 text-rose-200',
        default => 'bg-amber-500/15 border-amber-400/35 text-amber-200',
    };
    $stDot = match ($aiStatus['status']) {
        'connected' => 'bg-emerald-400',
        'error' => 'bg-rose-400',
        default => 'bg-amber-400',
    };
    ?>
    <div id="ai-settings" class="glass-dark rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-lg font-bold text-white mb-1">Live AI Integration (Google Gemini / OpenAI)</h3>
                <p class="text-xs text-zinc-400">API keys are stored securely in backend <code class="px-1 py-0.5 rounded bg-white/10">.env</code> only — never saved in the database or exposed to frontend code. Leave key blank to keep the existing one.</p>
            </div>
            <button type="button" id="testAiBtn" onclick="runAiTest()" class="shrink-0 px-4 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-400/30 text-emerald-200 text-xs font-bold transition">
                Test Live AI Connection
            </button>
        </div>

        <!-- Explicit Connection Status Banner -->
        <div id="aiStatusBanner" class="mb-4 p-3.5 rounded-xl border text-xs flex items-start justify-between gap-3 <?= $stColor ?>">
            <div class="flex items-start gap-2.5">
                <span id="aiStatusDot" class="w-2.5 h-2.5 rounded-full mt-0.5 shrink-0 <?= $stDot ?>"></span>
                <div>
                    <div class="font-bold">Status: <span id="aiStatusLabel"><?= e($aiStatus['label']) ?></span> (<?= e(strtoupper($aiStatus['provider'])) ?> • <?= e($aiStatus['model']) ?>)</div>
                    <div id="aiStatusMessage" class="opacity-90 mt-0.5"><?= e($aiStatus['message']) ?></div>
                </div>
            </div>
            <?php if (!empty($aiStatus['checked_at'])): ?>
                <span class="text-[10px] opacity-70 shrink-0">Checked <?= e(time_ago($aiStatus['checked_at'])) ?></span>
            <?php endif; ?>
        </div>

        <div id="aiTestResult" class="hidden mb-4 p-3 rounded-xl text-xs"></div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Active AI Provider</label>
                <select name="ai_provider" class="input-dark max-w-xs">
                    <option value="gemini" <?= $ai['provider'] === 'gemini' ? 'selected' : '' ?>>Google Gemini API (Recommended)</option>
                    <option value="openai" <?= $ai['provider'] === 'openai' ? 'selected' : '' ?>>OpenAI API (GPT)</option>
                </select>
            </div>

            <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-white">Google Gemini</span>
                    <span class="text-[11px] px-2 py-0.5 rounded-full <?= $hasGemini ? 'bg-emerald-500/20 text-emerald-300' : 'bg-zinc-700 text-zinc-300' ?>">
                        <?= $hasGemini ? 'Set in .env' : 'Not Set' ?>
                    </span>
                </div>
                <input type="password" name="gemini_api_key" autocomplete="new-password" placeholder="<?= $hasGemini ? e($maskedGemini) . ' (saved in .env — paste new to replace)' : 'Paste GEMINI_API_KEY (AIza...)' ?>" class="input-dark text-xs">
                <input type="text" name="gemini_model" value="<?= e($ai['gemini_model']) ?>" placeholder="gemini-2.5-flash" class="input-dark text-xs">
                <?php if ($hasGemini): ?>
                    <label class="flex items-center gap-2 text-[11px] text-rose-300"><input type="checkbox" name="clear_gemini_key" value="1"> Remove GEMINI_API_KEY from .env</label>
                <?php endif; ?>
            </div>

            <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-white">OpenAI</span>
                    <span class="text-[11px] px-2 py-0.5 rounded-full <?= $hasOpenai ? 'bg-emerald-500/20 text-emerald-300' : 'bg-zinc-700 text-zinc-300' ?>">
                        <?= $hasOpenai ? 'Set in .env' : 'Not Set' ?>
                    </span>
                </div>
                <input type="password" name="openai_api_key" autocomplete="new-password" placeholder="<?= $hasOpenai ? e($maskedOpenai) . ' (saved in .env — paste new to replace)' : 'Paste OPENAI_API_KEY (sk-...)' ?>" class="input-dark text-xs">
                <input type="text" name="openai_model" value="<?= e($ai['openai_model']) ?>" placeholder="gpt-4o-mini" class="input-dark text-xs">
                <?php if ($hasOpenai): ?>
                    <label class="flex items-center gap-2 text-[11px] text-rose-300"><input type="checkbox" name="clear_openai_key" value="1"> Clear saved OpenAI key</label>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white brand-gradient shadow-xl shadow-sky-500/25 hover:opacity-95 transition">
            Save All Settings
        </button>
    </div>
</form>

<script>
async function runAiTest() {
    const btn = document.getElementById('testAiBtn');
    const out = document.getElementById('aiTestResult');
    btn.disabled = true;
    btn.textContent = 'Testing...';
    out.className = 'mb-4 p-3 rounded-xl text-xs bg-white/5 border border-white/10 text-zinc-300';
    out.textContent = 'Connecting to AI provider...';
    const res = await apiPost('/api/ai/test', {});
    btn.disabled = false;
    btn.textContent = 'Test Live AI Connection';
    if (res.ok && res.data.ok) {
        out.className = 'mb-4 p-3 rounded-xl text-xs bg-emerald-500/15 border border-emerald-400/30 text-emerald-200';
        out.textContent = `✓ Connected to ${res.data.provider.toUpperCase()} (${res.data.model}): ${res.data.message}`;
        document.getElementById('aiStatusBanner').className = 'mb-4 p-3.5 rounded-xl border text-xs flex items-start justify-between gap-3 bg-emerald-500/15 border-emerald-400/35 text-emerald-200';
        document.getElementById('aiStatusDot').className = 'w-2.5 h-2.5 rounded-full mt-0.5 shrink-0 bg-emerald-400';
        document.getElementById('aiStatusLabel').textContent = 'Connected';
        document.getElementById('aiStatusMessage').textContent = res.data.message;
    } else {
        const isDisc = res.data.status === 'disconnected';
        out.className = isDisc
            ? 'mb-4 p-3 rounded-xl text-xs bg-amber-500/15 border border-amber-400/30 text-amber-200'
            : 'mb-4 p-3 rounded-xl text-xs bg-rose-500/15 border border-rose-400/30 text-rose-200';
        out.textContent = '✕ ' + (res.data.error || 'Connection failed');
        document.getElementById('aiStatusBanner').className = 'mb-4 p-3.5 rounded-xl border text-xs flex items-start justify-between gap-3 ' + (isDisc ? 'bg-amber-500/15 border-amber-400/35 text-amber-200' : 'bg-rose-500/15 border-rose-400/35 text-rose-200');
        document.getElementById('aiStatusDot').className = 'w-2.5 h-2.5 rounded-full mt-0.5 shrink-0 ' + (isDisc ? 'bg-amber-400' : 'bg-rose-400');
        document.getElementById('aiStatusLabel').textContent = isDisc ? 'Disconnected' : 'Error';
        document.getElementById('aiStatusMessage').textContent = res.data.error || 'Connection failed';
    }
}
</script>
