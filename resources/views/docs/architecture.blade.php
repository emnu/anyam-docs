@extends('layouts.docs')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 space-y-16">
    <header class="max-w-3xl space-y-4">
        <p class="text-xs font-mono uppercase tracking-wider text-emerald-400">Platform Architecture</p>
        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
            How Anyam Connects AI Coding to Enterprise Runtime
        </h1>
        <p class="text-base text-slate-300 leading-relaxed">
            The Anyam Platform monorepo (<code class="font-mono text-emerald-300">project-x</code>) unites the Control Plane, reusable SDKs, pull-based Go Deployer, unified CLI/MCP server, and Private Gateway tunnels—while business apps stay in independent Git repositories.
        </p>
    </header>

    <section class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-emerald-400">control-plane/</div>
            <h2 class="text-lg font-semibold text-white">Control Plane (Laravel 13 + Vue 3)</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Central Identity &amp; Governance hub ("Service Center + Users"). Runs Laravel Passport OAuth2 PKCE, Email TAC &amp; TOTP 2FA, Microsoft Entra ID SSO, encrypted Site Properties, LifeTime Promote Board, and append-only Audit Logs.
            </p>
        </article>

        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-cyan-400">packages/laravel-sdk/</div>
            <h2 class="text-lg font-semibold text-white">Anyam Laravel SDK</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Mirrored to <code class="font-mono text-slate-200">emnu/anyam-laravel-sdk</code>. Provides stateless <code class="font-mono text-slate-200">AnyamUser</code> session guard, <code class="font-mono text-slate-200">anyam.auth</code> &amp; <code class="font-mono text-slate-200">anyam.permission</code> middleware, HMAC-signed timers &amp; logs, and the <code class="font-mono text-slate-200">anyam_users</code> shadow table.
            </p>
        </article>

        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-violet-400">services/deployer/</div>
            <h2 class="text-lg font-semibold text-white">Pull-Based Go Deployer</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Polls Control Plane via <code class="font-mono text-slate-200">anyam_node_...</code> tokens—zero inbound SSH ports required. Clones app repos, applies managed Dockerfiles if omitted, runs migrations, probes <code class="font-mono text-slate-200">/_anyam/health</code>, and swaps Traefik v3 routes with zero downtime.
            </p>
        </article>

        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-amber-400">services/mcp-cli/</div>
            <h2 class="text-lg font-semibold text-white">Unified <code class="font-mono">anyam</code> CLI &amp; MCP</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Single dependency-free Go binary for macOS, Linux, and Windows. Powers both developer terminal workflows (<code class="font-mono text-slate-200">anyam new</code>, <code class="font-mono text-slate-200">sync</code>, <code class="font-mono text-slate-200">publish</code>, <code class="font-mono text-slate-200">doctor</code>) and Antigravity's <code class="font-mono text-slate-200">anyam mcp</code> stdio server.
            </p>
        </article>

        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-rose-400">ODC-Style Per-Env IAM</div>
            <h2 class="text-lg font-semibold text-white">Two User Planes &amp; Isolated Envs</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Separates <code class="font-mono text-slate-200">member</code> (IT/Developers accessing Control Plane + Apps) from <code class="font-mono text-slate-200">end_user</code> (Business users accessing deployed apps only). Group memberships are scoped per environment (<code class="font-mono text-slate-200">dev</code>, <code class="font-mono text-slate-200">staging</code>, <code class="font-mono text-slate-200">prod</code>).
            </p>
        </article>

        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-emerald-400">anyam-tunnel-server</div>
            <h2 class="text-lg font-semibold text-white">Private Gateways &amp; Managed DB</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Auto-provisions <code class="font-mono text-slate-200">&lt;slug&gt;_&lt;env&gt;</code> PostgreSQL databases with least-privilege credentials (or respects admin <code class="font-mono text-slate-200">DB_HOST</code> overrides) and connects on-prem APIs/DBs via encrypted reverse tunnels.
            </p>
        </article>
    </section>

    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-white">Traefik v3 Path-Based Routing &amp; Blue/Green Swaps</h2>
        <p class="text-sm text-slate-300 max-w-3xl">
            Every environment uses a single wildcard/environment host with path prefixes, <code class="font-mono text-emerald-300">StripPrefix</code>, and <code class="font-mono text-emerald-300">X-Forwarded-Prefix</code>—requiring only one DNS record and TLS certificate per environment.
        </p>

        <div class="overflow-x-auto rounded-2xl border border-white/10 bg-white/[0.02]">
            <table class="w-full text-left text-sm">
                <caption class="visually-hidden">Anyam environment URL routing and promotion rules</caption>
                <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th scope="col" class="px-6 py-4">Environment</th>
                        <th scope="col" class="px-6 py-4">Local Mac URL Pattern</th>
                        <th scope="col" class="px-6 py-4">Deployer Node</th>
                        <th scope="col" class="px-6 py-4">AI / MCP Policy</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-slate-300">
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Control Plane</th>
                        <td class="px-6 py-4 font-mono text-xs text-emerald-300">http://anyam.localhost</td>
                        <td class="px-6 py-4">Compose service</td>
                        <td class="px-6 py-4">Read apps/logs, sync manifest, check drift</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Development (<code class="font-mono">dev</code>)</th>
                        <td class="px-6 py-4 font-mono text-xs text-cyan-300">http://dev.anyam.localhost/{slug}</td>
                        <td class="px-6 py-4"><code class="font-mono text-xs">deployer-nonprod</code></td>
                        <td class="px-6 py-4">AI can build, deploy, and run timers</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Staging (<code class="font-mono">staging</code>)</th>
                        <td class="px-6 py-4 font-mono text-xs text-violet-300">http://stg.anyam.localhost/{slug}</td>
                        <td class="px-6 py-4"><code class="font-mono text-xs">deployer-nonprod</code></td>
                        <td class="px-6 py-4">AI can build, deploy, and run timers</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Production (<code class="font-mono">prod</code>)</th>
                        <td class="px-6 py-4 font-mono text-xs text-amber-300">http://prod.anyam.localhost/{slug}</td>
                        <td class="px-6 py-4"><code class="font-mono text-xs">deployer-prod</code></td>
                        <td class="px-6 py-4 text-rose-300">Hard-blocked (HTTP 403). Human LifeTime Promote + Config Drift check required.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="grid gap-8 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">Five Managed DB Production Guardrails</h2>
            <ol class="list-decimal list-inside space-y-2.5 text-sm text-slate-300">
                <li><strong class="text-white">Least-Privilege Bootstrap:</strong> Deployer uses <code class="font-mono text-emerald-300">CREATEDB + CREATEROLE</code> only—never <code class="font-mono">SUPERUSER</code>.</li>
                <li><strong class="text-white">Strictly <code class="font-mono">CREATE IF NOT EXISTS</code>:</strong> Deployer never runs <code class="font-mono">DROP DATABASE</code>.</li>
                <li><strong class="text-white">Config Drift Compatibility:</strong> Managed <code class="font-mono">DB_*</code> keys auto-record encrypted; custom secrets still trigger the Hard Block.</li>
                <li><strong class="text-white">Override Wins:</strong> Setting <code class="font-mono">DB_HOST</code> in Site Properties skips auto-provisioning for dedicated RDS/external DBs.</li>
                <li><strong class="text-white">Additive Migrations:</strong> Expand-and-contract migrations keep 1-click Prod rollbacks schema-compatible.</li>
            </ol>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">Zero-Secret &amp; Human-Gated Guardrails</h2>
            <ul class="space-y-2.5 text-sm text-slate-300">
                <li class="flex gap-2.5">
                    <span class="text-emerald-400 font-bold" aria-hidden="true">✓</span>
                    <span><strong class="text-white">Masked Secrets:</strong> <code class="font-mono">list_site_properties</code> returns <code class="font-mono text-amber-300">[REDACTED]</code> for all secret keys. Only an assigned <code class="font-mono">DeployerNode</code> receives decrypted values at container start.</span>
                </li>
                <li class="flex gap-2.5">
                    <span class="text-emerald-400 font-bold" aria-hidden="true">✓</span>
                    <span><strong class="text-white">Config Drift Hard Block:</strong> <code class="font-mono">Promote → Prod</code> is blocked in both UI and API if any Staging/manifest key is unset in Production.</span>
                </li>
                <li class="flex gap-2.5">
                    <span class="text-emerald-400 font-bold" aria-hidden="true">✓</span>
                    <span><strong class="text-white">Immutable Audit Trail:</strong> Every manifest sync, secret update, role change, and deployment is recorded without logging raw secret values.</span>
                </li>
            </ul>
        </div>
    </section>
</div>
@endsection
