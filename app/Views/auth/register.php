<div class="mb-7">
    <h2 class="text-2xl font-extrabold text-white tracking-tight">Create Your Workspace</h2>
    <p class="text-sm text-blue-100/70 mt-1">Get instant access to all 5 AI & QR growth tools.</p>
</div>

<form action="/panel/register" method="POST" class="space-y-4">
    <?= \App\Core\Csrf::field() ?>
    <div>
        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Full Name</label>
        <input type="text" name="name" required placeholder="Your Name" class="input-dark">
    </div>
    <div>
        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Email Address</label>
        <input type="email" name="email" required placeholder="you@business.com" class="input-dark">
    </div>
    <div>
        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Phone / WhatsApp</label>
        <input type="text" name="phone" placeholder="+91 98765 43210" class="input-dark">
    </div>
    <div>
        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Password (min 6 chars)</label>
        <input type="password" name="password" minlength="6" required placeholder="••••••••" class="input-dark">
    </div>
    <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient shadow-lg shadow-sky-500/25 hover:opacity-95 transition">
        Launch Workspace →
    </button>
</form>

<p class="text-center text-xs text-zinc-400 mt-6">
    Already have an account? <a href="/panel" class="text-sky-400 font-semibold hover:underline">Sign In</a>
</p>
