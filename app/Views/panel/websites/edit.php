<?php $pageTitle = 'Edit Website — ' . $site['title']; ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="/panel/websites" class="text-xs text-zinc-400 hover:text-white">← Back to Websites</a>
    <div class="flex gap-2">
        <a href="/s/<?= e($site['slug']) ?>" target="_blank" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-bold text-white">Open Live Site ↗</a>
        <form action="/panel/websites/<?= (int) $site['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this website?')">
            <?= \App\Core\Csrf::field() ?>
            <button class="px-3 py-2 rounded-xl bg-rose-500/15 border border-rose-400/25 text-xs text-rose-300">Delete</button>
        </form>
    </div>
</div>

<!-- AI Copy Rewriter Bar -->
<div class="glass-dark rounded-2xl p-5 mb-6 border border-sky-400/25 bg-sky-500/5">
    <div class="flex flex-col md:flex-row md:items-end gap-3">
        <div class="flex-1">
            <label class="block text-xs font-bold text-sky-300 mb-1">✨ AI Page Copy Rewriter (Gemini / OpenAI)</label>
            <input type="text" id="ai_niche" placeholder="Describe niche (e.g. Luxury Dental Clinic in Pune)" class="input-dark text-xs">
        </div>
        <div class="flex-1">
            <label class="block text-xs text-zinc-400 mb-1">Conversion Goal</label>
            <input type="text" id="ai_goal" value="Get more WhatsApp bookings and local calls" class="input-dark text-xs">
        </div>
        <button type="button" id="aiCopyBtn" onclick="rewriteWithAi()" class="px-5 py-2.5 rounded-xl brand-gradient text-xs font-bold text-white whitespace-nowrap">
            Auto-Write Copy
        </button>
    </div>
</div>

<form action="/panel/websites/<?= (int) $site['id'] ?>" method="POST" enctype="multipart/form-data" class="glass-dark rounded-2xl p-6 space-y-5">
    <?= \App\Core\Csrf::field() ?>
    <?php
    $currentTpl = \App\Core\WebsiteTemplates::get((string) $site['theme']);
    $previewHeroImg = !empty($site['hero_image']) ? $site['hero_image'] : $currentTpl['image'];
    ?>
    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <img src="<?= e($previewHeroImg) ?>" alt="Hero preview" class="w-32 h-20 rounded-xl object-cover border border-white/15 shrink-0">
        <div class="flex-1 space-y-2 w-full">
            <label class="block text-xs font-semibold text-zinc-200">Hero Image (upload your own photo or paste URL)</label>
            <div class="grid sm:grid-cols-2 gap-2">
                <input type="file" name="hero_image_file" accept="image/*" class="input-dark text-xs">
                <input type="url" name="hero_image" value="<?= e($site['hero_image'] ?? '') ?>" placeholder="Or paste https://... image URL" class="input-dark text-xs">
            </div>
        </div>
    </div>
    <div class="grid sm:grid-cols-4 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-xs text-zinc-300 mb-1">Business / Site Title</label>
            <input type="text" name="title" id="f_title" value="<?= e($site['title']) ?>" required class="input-dark">
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">Template (50 Unique Designs)</label>
            <select name="theme" class="input-dark text-xs">
                <?php foreach ($templates as $tKey => $tVal): ?>
                    <option value="<?= e($tKey) ?>" <?= $site['theme'] === $tKey ? 'selected' : '' ?>>[<?= e($tVal['category']) ?>] <?= e($tVal['name']) ?> — <?= e($tVal['layout']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">Accent Color</label>
            <input type="color" name="primary_color" value="<?= e($site['primary_color']) ?>" class="h-11 w-full rounded-xl bg-transparent border border-white/15">
        </div>
    </div>

    <div>
        <label class="block text-xs text-zinc-300 mb-1">Hero Headline</label>
        <input type="text" name="hero_title" id="f_hero_title" value="<?= e($site['hero_title']) ?>" class="input-dark">
    </div>
    <div>
        <label class="block text-xs text-zinc-300 mb-1">Hero Subtitle</label>
        <textarea name="hero_subtitle" id="f_hero_subtitle" rows="2" class="input-dark"><?= e($site['hero_subtitle']) ?></textarea>
    </div>
    <div>
        <label class="block text-xs text-zinc-300 mb-1">About Section</label>
        <textarea name="about_text" id="f_about" rows="3" class="input-dark"><?= e($site['about_text']) ?></textarea>
    </div>

    <div>
        <label class="block text-xs font-semibold text-zinc-200 mb-2">Services / Offerings (3 Cards)</label>
        <div class="grid md:grid-cols-3 gap-3">
            <?php for ($i = 0; $i < 3; $i++):
                $svc = $services[$i] ?? ['title' => '', 'description' => ''];
            ?>
            <div class="p-3 rounded-xl bg-white/5 border border-white/10 space-y-2">
                <input type="text" name="service_title[]" id="svc_t_<?= $i ?>" value="<?= e($svc['title']) ?>" placeholder="Service Title" class="input-dark text-xs">
                <textarea name="service_desc[]" id="svc_d_<?= $i ?>" rows="2" placeholder="Short description" class="input-dark text-xs"><?= e($svc['description']) ?></textarea>
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div>
            <label class="block text-xs text-zinc-300 mb-1">CTA Button Text</label>
            <input type="text" name="cta_text" id="f_cta" value="<?= e($site['cta_text']) ?>" class="input-dark text-xs">
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">CTA URL</label>
            <input type="text" name="cta_url" value="<?= e($site['cta_url']) ?>" class="input-dark text-xs">
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">Phone</label>
            <input type="text" name="phone" value="<?= e($site['phone']) ?>" class="input-dark text-xs">
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">WhatsApp (digits)</label>
            <input type="text" name="whatsapp" value="<?= e($site['whatsapp']) ?>" placeholder="919876543210" class="input-dark text-xs">
        </div>
    </div>
    <div class="grid sm:grid-cols-3 gap-3">
        <input type="email" name="email" value="<?= e($site['email']) ?>" placeholder="Email" class="input-dark text-xs">
        <input type="text" name="address" value="<?= e($site['address']) ?>" placeholder="Address" class="input-dark text-xs">
        <select name="status" class="input-dark text-xs">
            <option value="published" <?= $site['status'] === 'published' ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= $site['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
    </div>

    <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white brand-gradient">Save & Publish Website</button>
</form>

<script>
async function rewriteWithAi() {
    const btn = document.getElementById('aiCopyBtn');
    const name = document.getElementById('f_title').value.trim();
    const niche = document.getElementById('ai_niche').value.trim() || 'Local Business';
    const goal = document.getElementById('ai_goal').value.trim();
    btn.disabled = true;
    btn.textContent = 'Writing...';
    const res = await apiPost('/api/ai/website-copy', { business_name: name, niche, goal });
    btn.disabled = false;
    btn.textContent = 'Auto-Write Copy';
    if (res.ok && res.data.ok && res.data.copy) {
        const c = res.data.copy;
        if (c.hero_title) document.getElementById('f_hero_title').value = c.hero_title;
        if (c.hero_subtitle) document.getElementById('f_hero_subtitle').value = c.hero_subtitle;
        if (c.about_text) document.getElementById('f_about').value = c.about_text;
        if (c.cta_text) document.getElementById('f_cta').value = c.cta_text;
        if (Array.isArray(c.services)) {
            c.services.slice(0, 3).forEach((s, i) => {
                document.getElementById('svc_t_' + i).value = s.title || '';
                document.getElementById('svc_d_' + i).value = s.description || '';
            });
        }
        showToast('AI copy applied! Click Save & Publish.');
    } else {
        showToast(res.data.error || 'AI generation failed', 'error');
    }
}
</script>
