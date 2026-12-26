<?php $pageTitle = 'AI Google Review Reply Studio'; ?>
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Generator Form -->
    <div class="lg:col-span-6 glass-dark rounded-2xl p-6 space-y-4">
        <div>
            <h3 class="text-lg font-bold text-white">Generate Smart Owner Reply</h3>
            <p class="text-xs text-zinc-400">Powered by your live <?= e(strtoupper(\App\Core\AIService::config()['provider'])) ?> API connection.</p>
        </div>

        <div id="replyErrorBox" class="hidden p-3.5 rounded-xl bg-rose-500/15 border border-rose-400/35 text-rose-200 text-xs"></div>

        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Business</label>
                <select id="r_biz" class="input-dark text-xs">
                    <?php foreach ($businesses as $biz): ?>
                        <option value="<?= (int) $biz['id'] ?>"><?= e($biz['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Reviewer Name</label>
                <input type="text" id="r_name" placeholder="e.g. Rahul" class="input-dark text-xs">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Star Rating</label>
                <select id="r_rating" class="input-dark text-xs">
                    <option value="5">5 Stars ★★★★★</option>
                    <option value="4">4 Stars ★★★★</option>
                    <option value="3">3 Stars ★★★</option>
                    <option value="2">2 Stars ★★</option>
                    <option value="1">1 Star ★</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-zinc-300 mb-1">Reply Tone</label>
                <select id="r_tone" class="input-dark text-xs">
                    <option>Warm & Professional</option>
                    <option>Friendly & Casual</option>
                    <option>Formal & Empathetic</option>
                    <option>Short & Grateful</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs text-zinc-300 mb-1">Paste Customer Review *</label>
            <textarea id="r_text" rows="4" placeholder="Paste the Google review here..." class="input-dark text-sm"></textarea>
        </div>
        <button type="button" id="genReplyBtn" onclick="generateReply()" class="w-full py-3 rounded-xl font-bold text-sm text-white brand-gradient shadow-lg shadow-sky-500/20 hover:opacity-95 transition">
            ✨ Generate AI Reply
        </button>

        <div id="replyOutputBox" class="hidden space-y-2 pt-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold text-emerald-300">Generated Reply (Ready to paste on Google)</label>
                <span id="replySourceBadge" class="text-[10px] px-2 py-0.5 rounded-full bg-white/10 text-zinc-300"></span>
            </div>
            <textarea id="replyOutput" rows="5" class="input-dark text-sm"></textarea>
            <button type="button" onclick="copyText(document.getElementById('replyOutput').value, 'AI reply copied!')" class="px-4 py-2 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-xs font-bold">Copy Reply</button>
        </div>
    </div>

    <!-- Reply History -->
    <div class="lg:col-span-6 glass-dark rounded-2xl p-6">
        <h3 class="text-lg font-bold text-white mb-4">Recent Reply History</h3>
        <div id="historyList" class="space-y-4 max-h-[600px] overflow-y-auto pr-1">
            <?php foreach ($history as $h): ?>
                <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-white"><?= e($h['reviewer_name'] ?: 'Guest') ?> <span class="text-amber-400 ml-1"><?= str_repeat('★', (int) $h['rating']) ?></span></span>
                        <span class="text-zinc-500"><?= time_ago($h['created_at']) ?></span>
                    </div>
                    <p class="text-xs text-zinc-400 italic">"<?= e($h['review_text']) ?>"</p>
                    <div class="p-3 rounded-lg bg-sky-500/10 border border-sky-400/20 text-xs text-sky-100"><?= e($h['ai_reply']) ?></div>
                    <button type="button" onclick="copyText(<?= e(json_encode($h['ai_reply'])) ?>, 'Reply copied!')" class="text-[11px] font-semibold text-sky-400 hover:underline">Copy Reply</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
async function generateReply() {
    const btn = document.getElementById('genReplyBtn');
    const reviewText = document.getElementById('r_text').value.trim();
    if (!reviewText) return showToast('Paste a customer review first.', 'error');
    const errBox = document.getElementById('replyErrorBox');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.textContent = 'Generating with Live AI...';
    const res = await apiPost('/api/ai/reply', {
        business_id: document.getElementById('r_biz').value,
        reviewer_name: document.getElementById('r_name').value,
        rating: document.getElementById('r_rating').value,
        tone: document.getElementById('r_tone').value,
        review_text: reviewText,
    });
    btn.disabled = false;
    btn.textContent = '✨ Generate AI Reply';
    if (res.ok && res.data.ok) {
        document.getElementById('replyOutput').value = res.data.reply;
        document.getElementById('replyOutputBox').classList.remove('hidden');
        const badge = document.getElementById('replySourceBadge');
        if (badge) {
            badge.textContent = 'Live ' + (res.data.provider ? res.data.provider.toUpperCase() : 'AI');
            badge.className = 'text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-semibold';
        }
        const list = document.getElementById('historyList');
        if (list) {
            const card = document.createElement('div');
            card.className = 'p-4 rounded-xl bg-white/5 border border-sky-400/30 space-y-2';
            const stars = '★'.repeat(parseInt(res.data.rating || 5, 10));
            const top = document.createElement('div');
            top.className = 'flex items-center justify-between text-xs';
            const nameSpan = document.createElement('span');
            nameSpan.className = 'font-bold text-white';
            nameSpan.textContent = (res.data.reviewer_name || 'Guest') + ' ';
            const starSpan = document.createElement('span');
            starSpan.className = 'text-amber-400 ml-1';
            starSpan.textContent = stars;
            nameSpan.appendChild(starSpan);
            const timeSpan = document.createElement('span');
            timeSpan.className = 'text-emerald-400';
            timeSpan.textContent = 'just now';
            top.append(nameSpan, timeSpan);
            const quote = document.createElement('p');
            quote.className = 'text-xs text-zinc-400 italic';
            quote.textContent = '"' + (res.data.review_text || '') + '"';
            const replyDiv = document.createElement('div');
            replyDiv.className = 'p-3 rounded-lg bg-sky-500/10 border border-sky-400/20 text-xs text-sky-100';
            replyDiv.textContent = res.data.reply;
            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'text-[11px] font-semibold text-sky-400 hover:underline';
            copyBtn.textContent = 'Copy Reply';
            copyBtn.onclick = () => copyText(res.data.reply, 'Reply copied!');
            card.append(top, quote, replyDiv, copyBtn);
            list.prepend(card);
        }
        showToast('Live AI reply generated!');
    } else {
        errBox.textContent = res.data.error || 'Live AI failed. Check your Gemini/OpenAI API key in Admin Settings.';
        errBox.classList.remove('hidden');
        showToast(res.data.error || 'Failed to generate reply', 'error');
    }
}
</script>
