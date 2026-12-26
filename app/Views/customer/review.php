<?php
$title = 'Rate ' . $biz['name'];
$googleUrl = trim((string) ($biz['google_review_url'] ?? ''));
if ($googleUrl === '') {
    $googleUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($biz['name'] . ' ' . ($biz['address'] ?? ''));
}
$description = trim((string) ($biz['description'] ?? ''));
$initial = strtoupper(mb_substr(trim($biz['name']), 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title><?= e($title) ?></title>
    <meta name="theme-color" content="#0b0906">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #d4af37;
            --gold-light: #f3d98b;
            --gold-dark: #9a7014;
            --obsidian: #070709;
            --card: #12100d;
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 20% 0%, rgba(212, 175, 55, 0.16), transparent 46%),
                radial-gradient(circle at 85% 100%, rgba(154, 112, 20, 0.18), transparent 48%),
                #070709;
            color: #f6f1e3;
            min-height: 100vh;
        }
        h1, h2, h3, h4 {
            font-family: 'Outfit', 'DM Sans', system-ui, sans-serif;
        }
        .gold-btn {
            background: linear-gradient(135deg, #f3d98b 0%, #d4af37 52%, #a67c1c 100%);
            color: #100d06;
            box-shadow: 0 10px 26px -6px rgba(212, 175, 55, 0.42);
            transition: transform 0.15s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }
        .gold-btn:hover { opacity: 0.96; box-shadow: 0 14px 32px -6px rgba(212, 175, 55, 0.55); }
        .gold-btn:active { transform: scale(0.985); }
        .star-btn {
            color: #2f2a22;
            transition: transform 0.16s cubic-bezier(.22,1,.36,1), color 0.15s ease;
            cursor: pointer;
            line-height: 1;
        }
        .star-btn.active {
            color: #e6c25a;
            filter: drop-shadow(0 3px 10px rgba(212, 175, 55, 0.52));
        }
        .star-btn:hover { transform: scale(1.14); }
        .fade-step {
            animation: stepIn 0.28s cubic-bezier(.22,1,.36,1);
        }
        @keyframes stepIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .gold-spinner {
            width: 56px;
            height: 56px;
            border-radius: 9999px;
            border: 4px solid rgba(212, 175, 55, 0.18);
            border-top-color: #d4af37;
            animation: spin 0.85s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .review-card {
            border: 1.5px solid rgba(212, 175, 55, 0.18);
            background: rgba(255, 248, 225, 0.03);
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }
        .review-card.selected {
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.09);
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.14);
        }
        .check-dot {
            border: 1.5px solid rgba(212, 175, 55, 0.35);
            background: transparent;
            color: transparent;
            transition: all 0.15s ease;
        }
        .review-card.selected .check-dot {
            border-color: #d4af37;
            background: #d4af37;
            color: #100d06;
        }
        .kw-chip {
            border: 1px solid rgba(212, 175, 55, 0.25);
            background: rgba(255, 248, 225, 0.04);
            color: #e6dbb8;
            transition: all 0.15s ease;
        }
        .kw-chip.kw-active {
            border-color: #e6c25a;
            background: linear-gradient(135deg, #efd47f 0%, #c89d2a 100%);
            color: #100d06;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(212, 175, 55, 0.28);
        }
        .step-circle {
            border: 2px solid rgba(212, 175, 55, 0.28);
            color: #9e9378;
            background: #14120e;
            transition: all 0.22s ease;
        }
        .step-circle.active, .step-circle.done {
            border-color: #e6c25a;
            background: linear-gradient(135deg, #f3d98b 0%, #c99d2a 100%);
            color: #100d06;
            box-shadow: 0 6px 18px rgba(212, 175, 55, 0.32);
        }
        .step-line {
            height: 2px;
            background: rgba(212, 175, 55, 0.18);
            transition: background-color 0.25s ease;
        }
        .step-line.done { background: #d4af37; }
    </style>
</head>
<body class="px-4 py-6 sm:py-10 flex flex-col items-center justify-center">
    <main class="w-full max-w-[430px] mx-auto">
        <!-- Main Rounded Midnight Card -->
        <div class="bg-[#11100c]/95 backdrop-blur-xl rounded-[28px] shadow-[0_28px_70px_rgba(0,0,0,0.65)] border border-[#d4af37]/25 overflow-hidden">

            <!-- Dynamic Business Header -->
            <div class="px-7 pt-9 pb-6 text-center border-b border-[#d4af37]/15">
                <?php if (!empty($biz['logo_url'])): ?>
                    <img src="<?= e($biz['logo_url']) ?>" alt="<?= e($biz['name']) ?>" class="w-[74px] h-[74px] rounded-2xl mx-auto object-cover shadow-[0_10px_28px_rgba(212,175,55,0.28)] mb-4 border border-[#d4af37]/30">
                <?php else: ?>
                    <div class="w-[74px] h-[74px] rounded-2xl mx-auto flex items-center justify-center text-3xl font-extrabold text-[#100d06] shadow-[0_10px_28px_rgba(212,175,55,0.34)] mb-4" style="background: linear-gradient(145deg, #f3d98b 0%, #d4af37 52%, #9a7014 100%);">
                        <?= e($initial) ?>
                    </div>
                <?php endif; ?>

                <h1 class="text-[23px] sm:text-2xl font-extrabold tracking-tight text-[#fff8e6] leading-snug">
                    <?= e($biz['name']) ?>
                </h1>
                <p class="text-[14px] text-[#cbbd98] mt-1.5 font-medium">
                    We'd love to hear about your experience.
                </p>
                <?php if ($description !== ''): ?>
                    <p class="text-[12px] text-[#9b9075] mt-2 leading-relaxed max-w-xs mx-auto">
                        <?= e($description) ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Card Body -->
            <div class="px-6 sm:px-7 pt-7 pb-7">
                <!-- 3-Step Progress Indicator -->
                <div class="flex items-start justify-center mb-7" aria-label="Review progress">
                    <div class="flex flex-col items-center">
                        <div id="sc-1" class="step-circle active w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold">1</div>
                        <span id="sl-1" class="text-[10px] font-bold tracking-wider uppercase mt-1.5 text-[#e6c25a]">Rate</span>
                    </div>
                    <div id="line-1" class="step-line w-12 mt-5 mx-1.5 rounded-full"></div>
                    <div class="flex flex-col items-center">
                        <div id="sc-2" class="step-circle w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold">2</div>
                        <span id="sl-2" class="text-[10px] font-bold tracking-wider uppercase mt-1.5 text-[#8f846b]">Review</span>
                    </div>
                    <div id="line-2" class="step-line w-12 mt-5 mx-1.5 rounded-full"></div>
                    <div class="flex flex-col items-center">
                        <div id="sc-3" class="step-circle w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold">3</div>
                        <span id="sl-3" class="text-[10px] font-bold tracking-wider uppercase mt-1.5 text-[#8f846b]">Done</span>
                    </div>
                </div>

                <!-- Interactive Star Rating -->
                <div id="starSection" class="text-center mb-5">
                    <h2 id="rateHeading" class="text-[21px] font-extrabold text-[#fff8e6] tracking-tight">How would you rate us?</h2>
                    <p id="rateSub" class="text-[13.5px] text-[#aba083] mt-1 mb-5">Tap a star to continue</p>

                    <div id="starPicker" class="flex items-center justify-center gap-2.5 text-[42px] select-none" role="radiogroup" aria-label="Star rating">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <button type="button" data-star="<?= $s ?>" aria-label="<?= $s ?> stars" onclick="selectRating(<?= $s ?>)" class="star-btn">★</button>
                        <?php endfor; ?>
                    </div>

                    <p id="ratingMessage" class="hidden text-[14px] font-semibold text-[#e6c25a] mt-4"></p>
                </div>

                <!-- STEP 2: Auto-Suggested Business Feedback Options (Select 1–4) -->
                <section id="stepFeedback" class="hidden fade-step space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[13px] font-bold text-[#f3e7c2]">What stood out about your visit?</p>
                        <span id="selectCounter" class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#d4af37]/15 border border-[#d4af37]/30 text-[#f3d98b] shrink-0">0 / 4 selected</span>
                    </div>
                    <p class="text-[11.5px] text-[#9d9277] -mt-2">Select 1 to 4 options based on your experience with <?= e($biz['name']) ?>.</p>

                    <div id="statementCards" class="space-y-2.5">
                        <?php foreach ($suggestedOptions as $idx => $opt): ?>
                            <button
                                type="button"
                                data-statement="<?= e($opt) ?>"
                                onclick="toggleStatement(this)"
                                class="review-card stmt-card w-full text-left rounded-2xl px-4 py-3.5 flex items-start gap-3 active:scale-[0.99] transition"
                            >
                                <span class="check-dot shrink-0 w-5 h-5 rounded-full flex items-center justify-center mt-0.5">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span class="text-[13px] font-normal text-[#f6f1e3] leading-relaxed"><?= e($opt) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="pt-1">
                        <button type="button" id="generateBtn" disabled onclick="generateReviews()" class="gold-btn w-full py-3.5 px-4 rounded-2xl text-[14.5px] font-bold disabled:opacity-40 disabled:cursor-not-allowed disabled:shadow-none">
                            Submit
                        </button>
                    </div>

                    <div id="feedbackError" class="hidden text-[12.5px] text-rose-200 bg-rose-500/15 border border-rose-400/30 rounded-xl px-3.5 py-3 space-y-2">
                        <p id="feedbackErrorText"></p>
                        <button type="button" onclick="skipToManualReview()" class="inline-flex items-center gap-1 font-bold text-[#f3d98b] hover:underline">
                            Write my own review instead →
                        </button>
                    </div>
                    <div class="text-center pt-0.5">
                        <button type="button" onclick="skipToManualReview()" class="text-[12px] font-medium text-[#aba083] hover:text-[#e6c25a] underline">
                            Prefer to write your own review? Continue →
                        </button>
                    </div>
                </section>

                <!-- STEP 2 LOADING STATE -->
                <section id="stepLoading" class="hidden fade-step py-9 text-center">
                    <div class="gold-spinner mx-auto mb-5"></div>
                    <p class="text-[15px] font-semibold text-[#f3d98b]">Creating your personalized review...</p>
                    <p class="text-[12px] text-[#9b9075] mt-1">Using your actual feedback & rating</p>
                </section>

                <!-- STEP 3: REVIEW SELECTION & EDIT -->
                <section id="stepSelect" class="hidden fade-step space-y-4">
                    <div class="text-center mb-1">
                        <h3 class="text-[20px] font-extrabold text-[#fff8e6] tracking-tight">Pick a review (or edit your own)</h3>
                        <p class="text-[13px] text-[#aba083] mt-1">We'll copy it for you — then paste it on Google</p>
                    </div>

                    <div id="reviewCards" class="space-y-2.5"></div>

                    <div class="pt-1">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="finalReviewText" class="text-[11px] font-bold uppercase tracking-wider text-[#cbbd98]">Edit before posting</label>
                            <button type="button" onclick="backToFeedback()" class="text-[11.5px] font-semibold text-[#e6c25a] hover:underline">Edit feedback</button>
                        </div>
                        <textarea
                            id="finalReviewText"
                            rows="4"
                            maxlength="2000"
                            placeholder="Write or refine your review here..."
                            class="w-full rounded-2xl border border-[#d4af37]/25 bg-[#191712] px-4 py-3 text-[13.5px] leading-relaxed text-[#fff8e6] placeholder-[#7f7660] focus:outline-none focus:border-[#d4af37] focus:ring-2 focus:ring-[#d4af37]/20"
                        ></textarea>
                    </div>

                    <label class="flex items-start gap-2.5 text-[12px] text-[#b8ab8a] cursor-pointer select-none px-1">
                        <input type="checkbox" id="consentSave" class="mt-0.5 accent-[#d4af37] rounded">
                        <span>Allow saving my final edited review text with <?= e($biz['name']) ?> to improve service quality.</span>
                    </label>

                    <!-- Primary Action: Copy & Open Google -->
                    <button type="button" id="copyAndOpenBtn" onclick="copyAndOpenGoogle()" class="gold-btn w-full py-3.5 px-5 rounded-2xl text-[15px] font-bold flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        <span>Copy review &amp; open Google</span>
                    </button>

                    <!-- Secondary Split Actions -->
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="copyOnly()" class="py-2.5 px-3 rounded-xl border border-[#d4af37]/30 bg-white/[0.03] hover:bg-[#d4af37]/10 text-[#f3d98b] text-[12.5px] font-semibold transition">
                            Copy Review
                        </button>
                        <button type="button" onclick="openGoogleOnly()" class="py-2.5 px-3 rounded-xl border border-[#d4af37]/30 bg-white/[0.03] hover:bg-[#d4af37]/10 text-[#f3d98b] text-[12.5px] font-semibold transition">
                            Open Google Reviews ↗
                        </button>
                    </div>

                    <p id="copyNotice" class="hidden text-center text-[12.5px] font-semibold text-emerald-300 bg-emerald-500/15 border border-emerald-400/30 rounded-xl px-3 py-2"></p>
                </section>

                <!-- STEP 4: DONE -->
                <section id="stepDone" class="hidden fade-step text-center py-4 space-y-4">
                    <div class="w-16 h-16 rounded-full mx-auto flex items-center justify-center text-[#100d06] shadow-lg shadow-[#d4af37]/30" style="background: linear-gradient(145deg, #f3d98b 0%, #c99d2a 100%);">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-[22px] font-extrabold text-[#fff8e6] tracking-tight">Thank you for sharing your experience!</h2>
                        <div id="doneStars" class="text-[26px] text-[#e6c25a] tracking-wider mt-2"></div>
                        <p class="text-[13.5px] text-[#cbbd98] mt-2 leading-relaxed">
                            Your feedback flow for <strong><?= e($biz['name']) ?></strong> is complete.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-[#d4af37]/10 border border-[#d4af37]/25 px-4 py-3 text-[12px] text-[#ebd9a0] leading-relaxed">
                        Posting happens directly on Google when you paste your copied review — nothing is published automatically.
                    </div>

                    <button type="button" id="doneGoogleBtn" onclick="openGoogleOnly()" class="gold-btn w-full py-3.5 rounded-2xl text-[14.5px] font-bold">
                        Open Google Reviews ↗
                    </button>

                    <button type="button" onclick="resetFlow()" class="text-[12.5px] font-semibold text-[#cbbd98] hover:text-[#f3d98b] underline">
                        Back to edit my review
                    </button>
                </section>
            </div>

            <!-- Card Footer -->
            <div class="px-6 py-4 bg-[#0b0a07] border-t border-[#d4af37]/12 text-center">
                <p class="text-[11.5px] text-[#8f846b] leading-snug">
                    Your privacy is protected · Powered by secure review collection
                </p>
            </div>
        </div>

        <!-- Bottom Trust Badges -->
        <div class="flex items-center justify-center gap-6 mt-5 text-[12.5px] font-medium text-[#a99d80]">
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#d4af37]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Secure
            </span>
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#d4af37]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Honest feedback
            </span>
        </div>
    </main>

    <!-- Minimal Toast -->
    <div id="toast" class="fixed bottom-5 left-1/2 -translate-x-1/2 px-4 py-2.5 rounded-full bg-[#d4af37] text-[#100d06] text-[13px] font-bold shadow-xl opacity-0 pointer-events-none transition-all duration-200 z-50"></div>

<script>
const BIZ_SLUG = <?= json_encode($biz['slug']) ?>;
const BIZ_ID = <?= (int) $biz['id'] ?>;
const BRANCH_ID = <?= json_encode($branchId ?? null) ?>;
const QR_CODE_ID = <?= json_encode($qrCodeId ?? ('qr-' . $biz['slug'])) ?>;
const FLOW_TOKEN = <?= json_encode($flowToken) ?>;
const GOOGLE_URL = <?= json_encode($googleUrl) ?>;
const MAX_SELECTIONS = 4;

let selectedRating = 0;
let selectedStatements = [];
let generatedDrafts = [];
let selectedDraftIdx = 0;
let googleOpened = false;
let isSubmitting = false;

const ratingMessages = {
    1: "We're sorry it wasn't a good experience.",
    2: "Thanks — we'd really like to do better.",
    3: "Thanks for your honest feedback!",
    4: "Glad you enjoyed it!",
    5: "Awesome — thank you so much!",
};

function toast(msg) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.style.opacity = '1';
    el.style.transform = 'translate(-50%, -4px)';
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translate(-50%, 6px)';
    }, 2600);
}

function setStepper(stage) {
    // stage: 1 = Rate, 2 = Review/Feedback/Loading/Select, 3 = Done
    const checkSvg = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
    for (let i = 1; i <= 3; i++) {
        const c = document.getElementById('sc-' + i);
        const l = document.getElementById('sl-' + i);
        c.classList.remove('active', 'done');
        l.classList.remove('text-[#e6c25a]');
        l.classList.add('text-[#8f846b]');

        if (i < stage) {
            c.classList.add('done');
            c.innerHTML = checkSvg;
            l.classList.add('text-[#e6c25a]');
            l.classList.remove('text-[#8f846b]');
        } else if (i === stage) {
            c.classList.add('active');
            c.textContent = String(i);
            l.classList.add('text-[#e6c25a]');
            l.classList.remove('text-[#8f846b]');
        } else {
            c.textContent = String(i);
        }
    }
    document.getElementById('line-1').classList.toggle('done', stage > 1);
    document.getElementById('line-2').classList.toggle('done', stage > 2);
}

function showOnly(sectionId) {
    ['stepFeedback', 'stepLoading', 'stepSelect', 'stepDone'].forEach(id => {
        document.getElementById(id).classList.toggle('hidden', id !== sectionId);
    });
}

async function selectRating(stars) {
    selectedRating = stars;
    document.querySelectorAll('.star-btn').forEach(btn => {
        const s = parseInt(btn.dataset.star, 10);
        btn.classList.toggle('active', s <= stars);
    });
    const msg = document.getElementById('ratingMessage');
    msg.textContent = ratingMessages[stars] || '';
    msg.classList.remove('hidden');

    // Move to Step 2 cleanly without any rating-based gating
    setStepper(2);
    document.getElementById('starSection').classList.remove('hidden');
    if (document.getElementById('stepSelect').classList.contains('hidden')) {
        showOnly('stepFeedback');
    }

    try {
        await fetch('/api/review-flow/rate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ slug: BIZ_SLUG, flow_token: FLOW_TOKEN, rating: stars })
        });
    } catch (e) {}
}

function toggleStatement(btn) {
    const val = (btn.dataset.statement || '').trim();
    if (!val) return;
    const idx = selectedStatements.indexOf(val);
    if (idx >= 0) {
        selectedStatements.splice(idx, 1);
        btn.classList.remove('selected');
    } else {
        if (selectedStatements.length >= MAX_SELECTIONS) {
            toast('You can select up to 4 options.');
            return;
        }
        selectedStatements.push(val);
        btn.classList.add('selected');
    }
    const counter = document.getElementById('selectCounter');
    if (counter) {
        counter.textContent = selectedStatements.length + ' / ' + MAX_SELECTIONS + ' selected';
    }
    const submitBtn = document.getElementById('generateBtn');
    if (submitBtn) {
        submitBtn.disabled = selectedStatements.length === 0;
    }
}

async function generateReviews() {
    if (isSubmitting) return;
    if (!selectedRating) {
        toast('Please select a star rating first.');
        return;
    }

    const errEl = document.getElementById('feedbackError');
    const errText = document.getElementById('feedbackErrorText');
    errEl.classList.add('hidden');

    if (selectedStatements.length === 0) {
        errText.textContent = 'Please select at least 1 feedback option before submitting.';
        errEl.classList.remove('hidden');
        return;
    }

    isSubmitting = true;
    showOnly('stepLoading');
    setStepper(2);

    try {
        const res = await fetch('/api/review-flow/generate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                slug: BIZ_SLUG,
                business_id: BIZ_ID,
                branch_id: BRANCH_ID,
                qr_code_id: QR_CODE_ID,
                flow_token: FLOW_TOKEN,
                rating: selectedRating,
                selected_statements: selectedStatements,
                language: 'English'
            })
        });
        const data = await res.json().catch(() => ({}));
        await new Promise(r => setTimeout(r, 450));

        if (!res.ok || !data.ok || !Array.isArray(data.reviews) || data.reviews.length === 0) {
            showOnly('stepFeedback');
            errText.textContent = data.error || 'Could not generate review drafts right now. Please write your own review below.';
            errEl.classList.remove('hidden');
            return;
        }

        generatedDrafts = data.reviews.slice(0, 3);
        selectedDraftIdx = 0;
        renderReviewCards();
        document.getElementById('finalReviewText').value = generatedDrafts[0] || '';
        document.getElementById('rateHeading').classList.add('hidden');
        document.getElementById('rateSub').classList.add('hidden');
        showOnly('stepSelect');
    } catch (e) {
        showOnly('stepFeedback');
        errText.textContent = 'Network error. Please check your connection and try again.';
        errEl.classList.remove('hidden');
    } finally {
        isSubmitting = false;
    }
}

function skipToManualReview() {
    generatedDrafts = [];
    document.getElementById('reviewCards').innerHTML = '';
    document.getElementById('finalReviewText').value = selectedStatements.join('. ');
    document.getElementById('rateHeading').classList.add('hidden');
    document.getElementById('rateSub').classList.add('hidden');
    setStepper(2);
    showOnly('stepSelect');
}

function renderReviewCards() {
    const wrap = document.getElementById('reviewCards');
    wrap.innerHTML = '';
    generatedDrafts.forEach((text, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'review-card w-full text-left rounded-2xl p-4 flex items-start gap-3 ' + (idx === selectedDraftIdx ? 'selected' : '');
        btn.onclick = () => pickDraft(idx);

        const dot = document.createElement('span');
        dot.className = 'check-dot shrink-0 w-6 h-6 rounded-full flex items-center justify-center mt-0.5';
        dot.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';

        const p = document.createElement('p');
        p.className = 'text-[13.5px] leading-relaxed text-[#f6f1e3] flex-1';
        p.textContent = text;

        btn.append(dot, p);
        wrap.appendChild(btn);
    });
}

function pickDraft(idx) {
    selectedDraftIdx = idx;
    renderReviewCards();
    document.getElementById('finalReviewText').value = generatedDrafts[idx] || '';
    postFlowEvent('select', { selected_index: idx });
}

function backToFeedback() {
    document.getElementById('rateHeading').classList.remove('hidden');
    document.getElementById('rateSub').classList.remove('hidden');
    showOnly('stepFeedback');
}

async function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (e) {}
    }
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    const ok = document.execCommand('copy');
    ta.remove();
    return ok;
}

async function postFlowEvent(eventName, extra = {}) {
    try {
        await fetch('/api/review-flow/event', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(Object.assign({
                slug: BIZ_SLUG,
                flow_token: FLOW_TOKEN,
                event: eventName
            }, extra))
        });
    } catch (e) {}
}

function getFinalPayload() {
    const consent = document.getElementById('consentSave').checked;
    const text = document.getElementById('finalReviewText').value.trim();
    return {
        consent_save_review: consent,
        final_review_text: consent ? text : ''
    };
}

async function copyOnly() {
    const text = document.getElementById('finalReviewText').value.trim();
    if (!text) {
        toast('Please enter or select a review first.');
        return;
    }
    await copyToClipboard(text);
    const notice = document.getElementById('copyNotice');
    notice.textContent = 'Review copied! Paste it on Google Reviews when you are ready.';
    notice.classList.remove('hidden');
    toast('Review copied to clipboard!');
    await postFlowEvent('copy', getFinalPayload());
}

async function openGoogleOnly() {
    googleOpened = true;
    await postFlowEvent('google_open');
    window.open(GOOGLE_URL, '_blank', 'noopener,noreferrer');
    if (!document.getElementById('stepDone').classList.contains('hidden')) {
        document.getElementById('doneGoogleBtn').textContent = 'Open Google Reviews Again ↗';
    }
}

async function copyAndOpenGoogle() {
    const text = document.getElementById('finalReviewText').value.trim();
    if (!text) {
        toast('Please enter or select a review first.');
        return;
    }
    await copyToClipboard(text);
    toast('Review copied — paste it on Google!');
    const payload = getFinalPayload();
    await postFlowEvent('copy', payload);
    googleOpened = true;
    await postFlowEvent('google_open');
    await postFlowEvent('complete', payload);

    window.open(GOOGLE_URL, '_blank', 'noopener,noreferrer');
    goToDone();
}

function goToDone() {
    setStepper(3);
    document.getElementById('starSection').classList.add('hidden');
    document.getElementById('doneStars').textContent = '★'.repeat(selectedRating) + '☆'.repeat(5 - selectedRating);
    document.getElementById('doneGoogleBtn').textContent = googleOpened
        ? 'Open Google Reviews Again ↗'
        : 'Open Google Reviews ↗';
    showOnly('stepDone');
}

function resetFlow() {
    setStepper(2);
    document.getElementById('starSection').classList.remove('hidden');
    showOnly('stepSelect');
}
</script>
</body>
</html>
