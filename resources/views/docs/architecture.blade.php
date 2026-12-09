@extends('layouts.docs')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 space-y-16">
    <header class="max-w-3xl space-y-4">
        <p class="text-xs font-mono uppercase tracking-wider text-emerald-400">Platform Architecture</p>
        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
            How Anyam Connects AI Coding to Enterprise Runtime
        </h1>
        <p class="text-base text-slate-300 leading-relaxed">
            The Anyam Platform monorepo (<code class="font-mono text-emerald-300">anyam</code>) unites the Control Plane, reusable SDKs, pull-based Go Deployer, unified CLI/MCP server, and Private Gateway tunnels—while business apps stay in independent Git repositories.
        </p>
    </header>

    <section aria-labelledby="arch-diagram-heading" class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 id="arch-diagram-heading" class="text-2xl font-bold text-white">End-to-End Platform Topology</h2>
            <span class="hidden sm:inline-flex items-center rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 py-1 text-xs font-mono text-emerald-300">
                Zero-Secret AI · Pull-Based Deploy · Path-Prefix Routing
            </span>
        </div>

        <figure class="rounded-2xl border border-white/10 bg-[#0b1120] p-4 sm:p-6 overflow-x-auto">
            <svg viewBox="0 0 1120 560" class="w-full min-w-[760px] h-auto" role="img" aria-labelledby="arch-svg-title arch-svg-desc">
                <title id="arch-svg-title">Anyam Platform Architecture Diagram</title>
                <desc id="arch-svg-desc">
                    Shows AI IDEs (Antigravity and VS Code) connecting via the unified anyam CLI and MCP server to the Anyam Control Plane, which governs OAuth2 PKCE SSO, per-environment RBAC, encrypted config, and timers. Pull-based Deployer nodes (non-prod and prod) build and swap containers behind Traefik v3 path-prefix routing, backed by Managed PostgreSQL and Private Gateway tunnels to on-prem systems.
                </desc>
                <defs>
                    <marker id="arrow-emerald" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#34d399"/>
                    </marker>
                    <marker id="arrow-cyan" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#22d3ee"/>
                    </marker>
                    <marker id="arrow-violet" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#a78bfa"/>
                    </marker>
                    <marker id="arrow-amber" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#fbbf24"/>
                    </marker>
                </defs>

                <!-- Background Zone Labels -->
                <rect x="16" y="16" width="260" height="528" rx="16" fill="#0f172a" fill-opacity="0.7" stroke="#334155" stroke-width="1"/>
                <text x="34" y="44" fill="#94a3b8" font-family="ui-monospace, monospace" font-size="11" font-weight="600">1. DEVELOPER &amp; AI WORKFLOW</text>

                <rect x="304" y="16" width="350" height="528" rx="16" fill="#0f172a" fill-opacity="0.7" stroke="#10b981" stroke-opacity="0.35" stroke-width="1.2"/>
                <text x="322" y="44" fill="#34d399" font-family="ui-monospace, monospace" font-size="11" font-weight="600">2. ANYAM CONTROL PLANE</text>

                <rect x="682" y="16" width="422" height="528" rx="16" fill="#0f172a" fill-opacity="0.7" stroke="#22d3ee" stroke-opacity="0.35" stroke-width="1.2"/>
                <text x="700" y="44" fill="#22d3ee" font-family="ui-monospace, monospace" font-size="11" font-weight="600">3. ENTERPRISE RUNTIME &amp; DELIVERY</text>

                <!-- Column 1: Developer & AI -->
                <rect x="34" y="70" width="224" height="104" rx="12" fill="#111827" stroke="#475569"/>
                <text x="50" y="96" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="14" font-weight="700">Antigravity / VS Code</text>
                <text x="50" y="118" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="12">AI writes Laravel 13 / Go / Node</text>
                <text x="50" y="138" fill="#34d399" font-family="ui-monospace, monospace" font-size="11">AGENTS.md + anyam-app-builder</text>
                <text x="50" y="158" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">platform.json (declarative)</text>

                <rect x="34" y="218" width="224" height="122" rx="12" fill="#111827" stroke="#34d399" stroke-opacity="0.6"/>
                <text x="50" y="244" fill="#34d399" font-family="ui-monospace, monospace" font-size="13" font-weight="700">anyam CLI &amp; MCP</text>
                <text x="50" y="264" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="12">Single Go binary (Mac/Linux/Win)</text>
                <text x="50" y="286" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">• scaffold_app / sync_manifest</text>
                <text x="50" y="304" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">• publish_staging (dev/stg only)</text>
                <text x="50" y="322" fill="#fbbf24" font-family="ui-monospace, monospace" font-size="11">• Secrets [REDACTED] · No Prod</text>

                <rect x="34" y="384" width="224" height="136" rx="12" fill="#111827" stroke="#475569"/>
                <text x="50" y="410" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="14" font-weight="700">Independent Git Repos</text>
                <text x="50" y="432" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="12">Zero vendor lock-in</text>
                <text x="50" y="456" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">branch: develop → dev</text>
                <text x="50" y="474" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">branch: staging → staging</text>
                <text x="50" y="492" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">branch: main    → prod</text>

                <!-- Column 2: Control Plane -->
                <rect x="322" y="70" width="314" height="148" rx="12" fill="#0d1b2a" stroke="#10b981" stroke-opacity="0.7"/>
                <text x="340" y="96" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="15" font-weight="700">Control Plane (anyam.localhost)</text>
                <text x="340" y="116" fill="#34d399" font-family="ui-monospace, monospace" font-size="11">anyam/control-plane:latest</text>
                <text x="340" y="140" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• OAuth2 PKCE SSO + Email TAC / TOTP / Entra ID</text>
                <text x="340" y="160" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• Per-Env IAM (member vs end_user)</text>
                <text x="340" y="180" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• Encrypted Config &amp; Secrets + Audit Logs</text>
                <text x="340" y="200" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• Release Promote Board + Drift Hard-Block</text>

                <rect x="322" y="242" width="314" height="92" rx="12" fill="#111827" stroke="#a78bfa" stroke-opacity="0.6"/>
                <text x="340" y="268" fill="#a78bfa" font-family="system-ui, sans-serif" font-size="13" font-weight="700">Centralized Timer Scheduler</text>
                <text x="340" y="290" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">php artisan schedule:work / cron</text>
                <text x="340" y="310" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="12">HMAC-signed POST /_anyam/timers/{key}/run</text>

                <rect x="322" y="358" width="314" height="162" rx="12" fill="#111827" stroke="#fbbf24" stroke-opacity="0.5"/>
                <text x="340" y="384" fill="#fbbf24" font-family="system-ui, sans-serif" font-size="13" font-weight="700">Pull-Based Go Deployers</text>
                <text x="340" y="404" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="12">No inbound SSH · Polls via ANYAM_NODE_TOKEN</text>
                <rect x="338" y="418" width="134" height="84" rx="8" fill="#0f172a" stroke="#22d3ee" stroke-opacity="0.5"/>
                <text x="348" y="440" fill="#22d3ee" font-family="ui-monospace, monospace" font-size="11" font-weight="700">deployer-nonprod</text>
                <text x="348" y="458" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="11">dev + staging</text>
                <text x="348" y="476" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="10">AI publish allowed</text>
                <text x="348" y="492" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="10">Managed &lt;slug&gt;_dev/stg</text>

                <rect x="486" y="418" width="134" height="84" rx="8" fill="#0f172a" stroke="#fbbf24" stroke-opacity="0.6"/>
                <text x="496" y="440" fill="#fbbf24" font-family="ui-monospace, monospace" font-size="11" font-weight="700">deployer-prod</text>
                <text x="496" y="458" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="11">prod only</text>
                <text x="496" y="476" fill="#fca5a5" font-family="system-ui, sans-serif" font-size="10">Human Promote only</text>
                <text x="496" y="492" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="10">1-Click Rollback</text>

                <!-- Column 3: Runtime & Delivery -->
                <rect x="700" y="70" width="386" height="86" rx="12" fill="#111827" stroke="#22d3ee" stroke-opacity="0.7"/>
                <text x="718" y="96" fill="#22d3ee" font-family="ui-monospace, monospace" font-size="14" font-weight="700">Traefik v3 Reverse Proxy</text>
                <text x="718" y="118" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">dev|stg|prod.anyam.localhost/{slug}  (StripPrefix)</text>
                <text x="718" y="138" fill="#94a3b8" font-family="ui-monospace, monospace" font-size="11">/_auth/* → control-plane (seamless same-domain SSO)</text>

                <rect x="700" y="180" width="386" height="140" rx="12" fill="#111827" stroke="#34d399" stroke-opacity="0.6"/>
                <text x="718" y="206" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="14" font-weight="700">App Containers (Blue / Green)</text>
                <text x="718" y="226" fill="#34d399" font-family="ui-monospace, monospace" font-size="11">anyam/laravel-base:8.5 + anyam/laravel-sdk</text>
                <text x="718" y="250" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• Probes /_anyam/health before traffic swap</text>
                <text x="718" y="270" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• anyam.auth &amp; anyam.permission:* RBAC</text>
                <text x="718" y="290" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• Read-only anyam_users shadow table (SQL JOINs)</text>
                <text x="718" y="310" fill="#cbd5e1" font-family="system-ui, sans-serif" font-size="12">• Signed /_anyam/logs &amp; /_anyam/timers/{key}/run</text>

                <rect x="700" y="344" width="186" height="92" rx="12" fill="#111827" stroke="#475569"/>
                <text x="716" y="370" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="13" font-weight="700">Managed Postgres 18</text>
                <text x="716" y="392" fill="#cbd5e1" font-family="ui-monospace, monospace" font-size="11">&lt;slug&gt;_dev / stg / prod</text>
                <text x="716" y="412" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="11">Or DB_HOST override</text>

                <rect x="900" y="344" width="186" height="92" rx="12" fill="#111827" stroke="#475569"/>
                <text x="916" y="370" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="13" font-weight="700">Private Gateways</text>
                <text x="916" y="392" fill="#22d3ee" font-family="ui-monospace, monospace" font-size="11">anyam/tunnel-server</text>
                <text x="916" y="412" fill="#94a3b8" font-family="system-ui, sans-serif" font-size="11">Encrypted tunnel to VPC</text>

                <rect x="700" y="456" width="386" height="64" rx="12" fill="#090d16" stroke="#334155"/>
                <text x="718" y="482" fill="#f8fafc" font-family="system-ui, sans-serif" font-size="12" font-weight="600">On-Prem / Private VPC Systems</text>
                <text x="718" y="502" fill="#94a3b8" font-family="ui-monospace, monospace" font-size="11">anyam-connector-agent → MSSQL / Oracle / Internal ERP APIs</text>

                <!-- Connectors -->
                <line x1="146" y1="174" x2="146" y2="212" stroke="#34d399" stroke-width="2" marker-end="url(#arrow-emerald)"/>
                <line x1="258" y1="278" x2="316" y2="170" stroke="#34d399" stroke-width="2" marker-end="url(#arrow-emerald)"/>
                <line x1="258" y1="452" x2="332" y2="452" stroke="#fbbf24" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#arrow-amber)"/>
                <line x1="479" y1="218" x2="479" y2="236" stroke="#a78bfa" stroke-width="2" marker-end="url(#arrow-violet)"/>
                <line x1="479" y1="334" x2="479" y2="352" stroke="#fbbf24" stroke-width="2" marker-end="url(#arrow-amber)"/>

                <!-- Control Plane / Deployer to Runtime -->
                <line x1="636" y1="115" x2="694" y2="115" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrow-cyan)"/>
                <line x1="636" y1="288" x2="694" y2="288" stroke="#a78bfa" stroke-width="2" marker-end="url(#arrow-violet)"/>
                <line x1="636" y1="440" x2="694" y2="245" stroke="#fbbf24" stroke-width="2" marker-end="url(#arrow-amber)"/>

                <!-- Traefik & App connections -->
                <line x1="893" y1="156" x2="893" y2="174" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrow-cyan)"/>
                <line x1="793" y1="320" x2="793" y2="338" stroke="#34d399" stroke-width="2" marker-end="url(#arrow-emerald)"/>
                <line x1="993" y1="320" x2="993" y2="338" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrow-cyan)"/>
                <line x1="993" y1="436" x2="993" y2="450" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrow-cyan)"/>
            </svg>
            <figcaption class="mt-4 text-xs text-slate-400">
                Figure 1: Anyam Platform end-to-end flow—from AI coding in Antigravity/VS Code and <code class="font-mono text-emerald-300">anyam mcp</code> to Control Plane governance, pull-based blue/green deployments behind Traefik v3, Managed PostgreSQL, and Private Gateway tunnels.
            </figcaption>
        </figure>
    </section>

    <section class="space-y-6">
        <div class="max-w-3xl space-y-2">
            <h2 class="text-2xl font-bold text-white">Platform Images &amp; Container Architecture</h2>
            <p class="text-sm text-slate-300">
                The full Anyam Platform runs on <strong>4 core platform images + 1 shared app base image</strong> (plus PostgreSQL 18 and Redis 7).
            </p>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-white/10 bg-white/[0.02]">
            <table class="w-full text-left text-sm">
                <caption class="visually-hidden">Anyam Platform Docker images and roles</caption>
                <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th scope="col" class="px-6 py-4">Service / Image</th>
                        <th scope="col" class="px-6 py-4">Role</th>
                        <th scope="col" class="px-6 py-4">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-slate-300">
                    <tr>
                        <th scope="row" class="px-6 py-4 font-mono text-emerald-300">traefik:v3</th>
                        <td class="px-6 py-4">Reverse proxy, TLS, path-prefix routing (<code class="font-mono">/{slug}</code>)</td>
                        <td class="px-6 py-4 text-slate-400">Routes <code class="font-mono">/_auth/*</code> on <code class="font-mono">dev</code>/<code class="font-mono">stg</code>/<code class="font-mono">prod</code> hosts to <code class="font-mono">control-plane</code> (Priority 200, <code class="font-mono">StripPrefix=/_auth</code>, <code class="font-mono">X-Forwarded-Prefix=/_auth</code>) so end-users stay on the app domain.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-mono text-emerald-300">anyam/control-plane:latest</th>
                        <td class="px-6 py-4">Central Control Plane (<code class="font-mono">./control-plane</code>)</td>
                        <td class="px-6 py-4 text-slate-400">OAuth2 PKCE SSO, Per-Env IAM, Environment Config &amp; Secrets, Audit Logs, Release/Promote UI, and Timer orchestration.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-mono text-emerald-300">anyam/deployer:latest</th>
                        <td class="px-6 py-4">Pull-based Go Deployer (<code class="font-mono">./services/deployer</code>)</td>
                        <td class="px-6 py-4 text-slate-400">Polls Control Plane via <code class="font-mono">ANYAM_NODE_TOKEN</code>, builds app images (repo <code class="font-mono">Dockerfile</code> or managed templates), provisions <code class="font-mono">&lt;slug&gt;_&lt;env&gt;</code> DBs, and runs blue/green swaps.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-mono text-emerald-300">anyam/tunnel-server:latest</th>
                        <td class="px-6 py-4">Private Gateway broker (<code class="font-mono">./services/tunnel-server</code>)</td>
                        <td class="px-6 py-4 text-slate-400">WebSocket/HTTP tunnel (<code class="font-mono">:8090</code>) for <code class="font-mono">anyam-connector-agent</code> to reach private/on-prem DBs &amp; APIs.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-mono text-cyan-300">anyam/laravel-base:8.5</th>
                        <td class="px-6 py-4">Shared PHP 8.5 + extensions + Composer base image</td>
                        <td class="px-6 py-4 text-slate-400">Base runtime image used by deployed Laravel apps (<code class="font-mono">amd64</code> / <code class="font-mono">arm64</code>).</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-mono text-slate-200">postgres:18-alpine &amp; redis:7-alpine</th>
                        <td class="px-6 py-4">Database &amp; Cache/Queue</td>
                        <td class="px-6 py-4 text-slate-400">On macOS (<code class="font-mono">docker-compose.mac.yml</code>), provided by host Homebrew (<code class="font-mono">host.docker.internal</code>). On Linux (<code class="font-mono">docker-compose.prod.yml</code>), containerized or managed.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-emerald-400">Deployer Node Split</div>
            <h2 class="text-lg font-semibold text-white"><code class="font-mono">deployer-nonprod</code> vs <code class="font-mono">deployer-prod</code></h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                <code class="font-mono text-slate-200">anyam-deployer-nonprod</code> (<code class="font-mono">ANYAM_NONPROD_NODE_TOKEN</code>) is scoped to <code class="font-mono">["dev", "staging"]</code>. <code class="font-mono text-slate-200">anyam-deployer-prod</code> (<code class="font-mono">ANYAM_PROD_NODE_TOKEN</code>) is scoped to <code class="font-mono">["prod"]</code> and only executes human-approved <strong>Promote → Prod</strong> jobs.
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
            <div class="text-xs font-mono text-violet-400">Centralized Cron</div>
            <h2 class="text-lg font-semibold text-white">Centralized Scheduled Timers</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Apps do not run <code class="font-mono">cron</code> inside their containers. Control Plane runs <code class="font-mono">php artisan schedule:work</code> (or 1-minute host cron) and dispatches HMAC-signed <code class="font-mono">POST /_anyam/timers/{key}/run</code> requests.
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
            <div class="text-xs font-mono text-rose-400">Per-Environment IAM</div>
            <h2 class="text-lg font-semibold text-white">Two User Planes &amp; Isolated Envs</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Separates <code class="font-mono text-slate-200">member</code> (IT/Developers accessing Control Plane + Apps) from <code class="font-mono text-slate-200">end_user</code> (Business users accessing deployed apps only). Group memberships are scoped per environment (<code class="font-mono text-slate-200">dev</code>, <code class="font-mono text-slate-200">staging</code>, <code class="font-mono text-slate-200">prod</code>).
            </p>
        </article>

        <article class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-3">
            <div class="text-xs font-mono text-emerald-400">Managed DB + Gateways</div>
            <h2 class="text-lg font-semibold text-white">Auto-Provisioned DB &amp; Tunnels</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Auto-provisions <code class="font-mono text-slate-200">&lt;slug&gt;_&lt;env&gt;</code> PostgreSQL databases with least-privilege credentials (or respects admin <code class="font-mono text-slate-200">DB_HOST</code> overrides) and connects on-prem APIs/DBs via encrypted reverse tunnels.
            </p>
        </article>
    </section>

    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-white">Environment Topology (<code class="font-mono text-emerald-300">dev</code>, <code class="font-mono text-cyan-300">staging</code>, <code class="font-mono text-amber-300">prod</code>)</h2>
        <p class="text-sm text-slate-300 max-w-3xl">
            Every environment uses a single host with path prefixes, <code class="font-mono text-emerald-300">StripPrefix</code>, and <code class="font-mono text-emerald-300">X-Forwarded-Prefix</code>—requiring only one DNS record and TLS certificate per environment.
        </p>

        <div class="overflow-x-auto rounded-2xl border border-white/10 bg-white/[0.02]">
            <table class="w-full text-left text-sm">
                <caption class="visually-hidden">Anyam environment URL routing, git branches, deployers, and promotion guardrails</caption>
                <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th scope="col" class="px-6 py-4">Environment</th>
                        <th scope="col" class="px-6 py-4">Host / URL Pattern</th>
                        <th scope="col" class="px-6 py-4">Default Git Branch</th>
                        <th scope="col" class="px-6 py-4">Deployer</th>
                        <th scope="col" class="px-6 py-4">Promotion / Guardrails</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-slate-300">
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Control Plane</th>
                        <td class="px-6 py-4 font-mono text-xs text-emerald-300">http://anyam.localhost</td>
                        <td class="px-6 py-4 text-slate-500">—</td>
                        <td class="px-6 py-4 text-slate-500">—</td>
                        <td class="px-6 py-4">Accessible only to <code class="font-mono">member</code> (IT) users.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Dev (<code class="font-mono">dev</code>)</th>
                        <td class="px-6 py-4 font-mono text-xs text-cyan-300">http://dev.anyam.localhost/{slug}</td>
                        <td class="px-6 py-4 font-mono text-xs">develop</td>
                        <td class="px-6 py-4 font-mono text-xs">deployer-nonprod</td>
                        <td class="px-6 py-4">Auto-provisions <code class="font-mono">&lt;slug&gt;_dev</code> DB; AI/CLI publish allowed.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Staging (<code class="font-mono">staging</code>)</th>
                        <td class="px-6 py-4 font-mono text-xs text-violet-300">http://stg.anyam.localhost/{slug}</td>
                        <td class="px-6 py-4 font-mono text-xs">staging</td>
                        <td class="px-6 py-4 font-mono text-xs">deployer-nonprod</td>
                        <td class="px-6 py-4">Auto-provisions <code class="font-mono">&lt;slug&gt;_staging</code> DB; <code class="font-mono">publish_staging</code> + <code class="font-mono">run_staging_timer</code> allowed.</td>
                    </tr>
                    <tr>
                        <th scope="row" class="px-6 py-4 font-semibold text-white">Production (<code class="font-mono">prod</code>)</th>
                        <td class="px-6 py-4 font-mono text-xs text-amber-300">http://prod.anyam.localhost/{slug}</td>
                        <td class="px-6 py-4 font-mono text-xs">main</td>
                        <td class="px-6 py-4 font-mono text-xs">deployer-prod</td>
                        <td class="px-6 py-4 text-rose-300">Human-gated Promote only (hard 403 for AI/CLI). Enforces <strong>Config Drift Hard Block</strong>.</td>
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
