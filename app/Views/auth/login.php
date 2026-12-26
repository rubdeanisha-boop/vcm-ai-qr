<div class="mb-7">
    <h2 class="text-2xl font-extrabold text-white tracking-tight">Welcome Back</h2>
    <p class="text-sm text-blue-100/70 mt-1">Sign in to access your agency workspace panel.</p>
</div>

<form action="/panel/login" method="POST" class="space-y-4">
    <?= \App\Core\Csrf::field() ?>
    <div>
        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Email Address</label>
        <input type="email" name="email" required placeholder="admin@vibecreatemedia.in" class="input-dark">
    </div>
    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-semibold text-zinc-300">Password</label>
            <a href="/forgot-password" class="text-xs text-sky-400 hover:underline">Forgot?</a>
        </div>
        <input type="password" name="password" required placeholder="••••••••" class="input-dark">
    </div>
    <button type="submit" class="w-full py-3 rounded-xl font-bold text-white brand-gradient shadow-lg shadow-sky-500/25 hover:opacity-95 transition">
        Sign In to Panel
    </button>
</form>

<!-- Quick Demo Login Credentials -->
<div class="mt-6 p-4 rounded-2xl bg-black/30 border border-white/10 text-xs space-y-2">
    <div class="text-zinc-400 font-semibold uppercase tracking-wider text-[10px]">Demo Accounts</div>
    <div class="flex items-center justify-between gap-2">
        <span class="text-zinc-300">Agency Admin: <code class="text-sky-300">admin@vibecreatemedia.in</code> / <code class="text-sky-300">admin123</code></span>
        <button type="button" onclick="document.querySelector('[name=email]').value='admin@vibecreatemedia.in';document.querySelector('[name=password]').value='admin123';" class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-white text-[10px] font-semibold">Fill</button>
    </div>
    <div class="flex items-center justify-between gap-2">
        <span class="text-zinc-300">Client Demo: <code class="text-emerald-300">demo@spicegarden.in</code> / <code class="text-emerald-300">demo123</code></span>
        <button type="button" onclick="document.querySelector('[name=email]').value='demo@spicegarden.in';document.querySelector('[name=password]').value='demo123';" class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-white text-[10px] font-semibold">Fill</button>
    </div>
</div>

<p class="text-center text-xs text-zinc-400 mt-6">
    New business? <a href="/panel/register" class="text-sky-400 font-semibold hover:underline">Create Workspace</a>
</p>
