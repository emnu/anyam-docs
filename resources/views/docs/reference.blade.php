@extends('layouts.docs')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 space-y-14">
    <header class="max-w-3xl space-y-4">
        <p class="text-xs font-mono uppercase tracking-wider text-emerald-400">Developer Reference</p>
        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
            SDK, RBAC, Timers &amp; Shadow-Users Reference
        </h1>
        <p class="text-base text-slate-300 leading-relaxed">
            Core runtime contracts for <code class="font-mono text-emerald-300">platform.json</code> v1 and <code class="font-mono text-emerald-300">anyam/laravel-sdk</code>.
        </p>
    </header>

    <section class="space-y-4">
        <h2 class="text-2xl font-bold text-white">1. <code class="font-mono text-emerald-300">platform.json</code> Manifest Contract</h2>
        <p class="text-sm text-slate-300 max-w-3xl">
            Every permission, default business group, menu item, Site Property / secret key, and scheduled timer is declared in <code class="font-mono">platform.json</code> and synced with <code class="font-mono">sync_manifest</code> or <code class="font-mono">anyam sync</code>. Never put user emails in <code class="font-mono">platform.json</code>—user-to-group assignments per environment live in Control Plane → <strong>Access &amp; Identity</strong>.
        </p>
        <div class="code-block">
            <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                <span class="font-mono">platform.json</span>
                <button type="button" data-copy-target="ref-manifest" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                    <span data-copy-label>Copy</span>
                </button>
            </div>
            <pre><code id="ref-manifest">{
  "$schema": "https://anyam.local/schemas/platform.schema.json",
  "app": "invoice-portal",
  "name": "Invoice Portal",
  "runtime": "laravel",
  "health_check": "/_anyam/health",
  "permissions": ["invoice-portal.view", "invoice-portal.approve"],
  "groups": [
    {
      "slug": "invoice-approver",
      "name": "Invoice Approver",
      "permissions": ["invoice-portal.view", "invoice-portal.approve"]
    }
  ],
  "menus": [
    { "label": "Invoices", "route": "/", "permission": "invoice-portal.view" }
  ],
  "required_config_keys": [
    { "key": "STRIPE_SECRET", "type": "string", "is_secret": true, "description": "Stripe API key" }
  ],
  "timers": [
    {
      "key": "daily-digest",
      "command": "app:daily-digest",
      "cron": "0 8 * * *",
      "timeout_seconds": 60
    }
  ]
}</code></pre>
        </div>
    </section>

    <section class="grid gap-8 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">2. RBAC Middleware &amp; <code class="font-mono text-emerald-300">$user-&gt;can()</code></h2>
            <p class="text-sm text-slate-300">
                Never install Spatie or create local <code class="font-mono">roles</code> tables. <code class="font-mono">AnyamServiceProvider</code> wires Laravel's <code class="font-mono">Gate::before</code> to <code class="font-mono">AnyamUser::hasPermission()</code> scoped to the current environment.
            </p>
            <div class="code-block">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                    <span class="font-mono">routes/web.php</span>
                    <button type="button" data-copy-target="ref-rbac" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                        <span data-copy-label>Copy</span>
                    </button>
                </div>
                <pre><code id="ref-rbac">Route::middleware(['anyam.auth', 'anyam.permission:invoice-portal.approve'])
    ->post('/invoices/{invoice}/approve', [InvoiceController::class, 'approve']);

// In PHP / Blade:
// $request->user()->can('invoice-portal.approve')
// In Vue / Inertia:
// $page.props.anyam.permissions.includes('invoice-portal.approve')</code></pre>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">3. Path-Based Routing (<code class="font-mono text-emerald-300">/{slug}</code>)</h2>
            <p class="text-sm text-slate-300">
                Traefik mounts every app under <code class="font-mono">/{slug}</code> with <code class="font-mono">StripPrefix</code> and <code class="font-mono">X-Forwarded-Prefix</code>. Never hardcode root-relative links like <code class="font-mono">/auth/anyam/redirect</code> or <code class="font-mono">/dashboard</code>.
            </p>
            <div class="code-block">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                    <span class="font-mono">bootstrap/app.php</span>
                    <button type="button" data-copy-target="ref-proxy" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                        <span data-copy-label>Copy</span>
                    </button>
                </div>
                <pre><code id="ref-proxy">$middleware->trustProxies(
    at: '*',
    headers: Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_PREFIX
);</code></pre>
            </div>
        </div>
    </section>

    <section class="grid gap-8 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">4. <code class="font-mono text-emerald-300">anyam_users</code> Shadow Table</h2>
            <p class="text-sm text-slate-300">
                Never create a local <code class="font-mono">users</code> table or password form. <code class="font-mono">php artisan migrate --force</code> auto-creates the read-only <code class="font-mono">anyam_users</code> shadow table, synced on SSO login and via <code class="font-mono">php artisan anyam:sync-users</code> (env-scoped).
            </p>
            <div class="code-block">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                    <span class="font-mono">Eloquent JOIN</span>
                    <button type="button" data-copy-target="ref-shadow" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                        <span data-copy-label>Copy</span>
                    </button>
                </div>
                <pre><code id="ref-shadow">use Anyam\Sdk\Models\AnyamUserRecord;

$orders = Order::query()
    ->join('anyam_users', 'orders.approved_by', '=', 'anyam_users.id')
    ->select('orders.*', 'anyam_users.name as approver_name')
    ->get();</code></pre>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">5. Centralized Timers &amp; Signed Logs</h2>
            <p class="text-sm text-slate-300">
                No in-container cron needed. Control Plane dispatches HMAC-SHA256 signed <code class="font-mono">POST /_anyam/timers/{key}/run</code> requests (60s replay protection) and reads <code class="font-mono">GET /_anyam/logs</code> for the Runtime Logs viewer.
            </p>
            <div class="code-block">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                    <span class="font-mono">routes/console.php</span>
                    <button type="button" data-copy-target="ref-timer" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                        <span data-copy-label>Copy</span>
                    </button>
                </div>
                <pre><code id="ref-timer">Artisan::command('app:daily-digest', function () {
    $this->info('Digest dispatched at '.now()->toIso8601String());
});</code></pre>
            </div>
        </div>
    </section>
</div>
@endsection
