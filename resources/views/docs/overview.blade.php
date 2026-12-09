@extends('layouts.docs')

@section('content')
<section class="relative overflow-hidden border-b border-white/10">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(16,185,129,0.14),_transparent_60%)]" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8 relative">
        <div class="max-w-4xl space-y-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3.5 py-1 text-xs font-mono text-emerald-300">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                AI writes the code. Anyam runs the enterprise.
            </div>

            <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl leading-[1.08]">
                Why drag-and-drop when AI codes it faster?
            </h1>

            <p class="max-w-2xl text-lg text-slate-300 leading-relaxed sm:text-xl">
                Code in Antigravity or VS Code. Govern, secure, and deploy like an enterprise platform—with zero lock-in.
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="{{ $basePath }}/setup" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/20 hover:bg-emerald-400 transition-colors min-h-[44px]">
                    Get Started (CLI &amp; MCP)
                </a>
                <a href="{{ $basePath }}/architecture" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/[0.04] px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 transition-colors min-h-[44px]">
                    Explore Architecture
                </a>
                <a href="{{ $basePath }}/reference" class="inline-flex items-center justify-center rounded-xl border border-transparent px-4 py-3 text-sm font-medium text-emerald-300 hover:text-emerald-200 hover:bg-emerald-400/10 transition-colors min-h-[44px]">
                    SDK &amp; Manifest Reference →
                </a>
            </div>
        </div>

        <div class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <div class="text-xs font-mono uppercase tracking-wider text-emerald-400">Identity</div>
                <div class="mt-2 text-lg font-semibold text-white">OAuth2 PKCE + 2FA</div>
                <p class="mt-1 text-sm text-slate-400">Central SSO, Email TAC, TOTP, Entra ID, and per-environment RBAC.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <div class="text-xs font-mono uppercase tracking-wider text-cyan-400">Deployment</div>
                <div class="mt-2 text-lg font-semibold text-white">Blue / Green + Release Pipeline</div>
                <p class="mt-1 text-sm text-slate-400">Pull-based Go deployer, Traefik v3 routing, Config Drift block, 1-click rollback.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <div class="text-xs font-mono uppercase tracking-wider text-violet-400">AI Native</div>
                <div class="mt-2 text-lg font-semibold text-white">Unified CLI &amp; MCP</div>
                <p class="mt-1 text-sm text-slate-400">Single Go binary (`anyam mcp`) with zero-secret &amp; staging-only guardrails.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <div class="text-xs font-mono uppercase tracking-wider text-amber-400">Data &amp; Tunnels</div>
                <div class="mt-2 text-lg font-semibold text-white">Managed DB + Gateways</div>
                <p class="mt-1 text-sm text-slate-400">Auto-provisioned Postgres, `anyam_users` shadow table, and private VPC tunnels.</p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
            Enterprise-grade governance, open-source code
        </h2>
        <p class="mt-3 text-slate-400">
            Every Anyam app is standard Laravel 13, Go, or Node code living in its own Git repository—augmented with a declarative <code class="font-mono text-emerald-300">platform.json</code> contract.
        </p>
    </div>

    <div class="mt-10 overflow-x-auto rounded-2xl border border-white/10 bg-white/[0.02]">
        <table class="w-full text-left text-sm">
            <caption class="visually-hidden">Comparison between Traditional Low-Code, Raw Frameworks, and the Anyam Platform</caption>
            <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-300">
                <tr>
                    <th scope="col" class="px-6 py-4 font-semibold">Capability</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Traditional Low-Code</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Raw DIY Frameworks</th>
                    <th scope="col" class="px-6 py-4 font-semibold text-emerald-300">Anyam Platform</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10 text-slate-300">
                <tr>
                    <th scope="row" class="px-6 py-4 font-medium text-white">Authoring Speed</th>
                    <td class="px-6 py-4 text-slate-400">Drag-and-drop bottlenecks</td>
                    <td class="px-6 py-4 text-slate-400">Fast with AI, slow infra boilerplate</td>
                    <td class="px-6 py-4 text-emerald-200">AI-native (`scaffold_app` + `AGENTS.md` + `SKILL.md`)</td>
                </tr>
                <tr>
                    <th scope="row" class="px-6 py-4 font-medium text-white">Vendor Lock-In</th>
                    <td class="px-6 py-4 text-slate-400">Proprietary runtime &amp; licensing</td>
                    <td class="px-6 py-4 text-slate-400">None</td>
                    <td class="px-6 py-4 text-emerald-200">Zero lock-in — standard Git repos, Docker, Laravel/Go</td>
                </tr>
                <tr>
                    <th scope="row" class="px-6 py-4 font-medium text-white">Central SSO, 2FA &amp; RBAC</th>
                    <td class="px-6 py-4 text-slate-400">Built-in (proprietary)</td>
                    <td class="px-6 py-4 text-slate-400">Rebuilt per app</td>
                    <td class="px-6 py-4 text-emerald-200">Central OAuth2 PKCE, Entra ID, Email TAC/TOTP, per-env RBAC</td>
                </tr>
                <tr>
                    <th scope="row" class="px-6 py-4 font-medium text-white">Dev → Staging → Prod</th>
                    <td class="px-6 py-4 text-slate-400">Visual environment promotion</td>
                    <td class="px-6 py-4 text-slate-400">Custom CI/CD scripts</td>
                    <td class="px-6 py-4 text-emerald-200">Release Promote Board, Config Drift Hard-Block, 1-Click Rollback</td>
                </tr>
                <tr>
                    <th scope="row" class="px-6 py-4 font-medium text-white">AI Safety Guardrails</th>
                    <td class="px-6 py-4 text-slate-400">Limited</td>
                    <td class="px-6 py-4 text-slate-400">Manual discipline</td>
                    <td class="px-6 py-4 text-emerald-200">MCP blocks Prod deploys/timers &amp; redacts all secrets</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-white/10 bg-gradient-to-r from-white/[0.04] to-emerald-500/[0.06] p-8 sm:p-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl space-y-2">
            <h2 class="text-xl font-bold text-white sm:text-2xl">Scaffold, sync, and ship to Staging in minutes</h2>
            <p class="text-sm text-slate-300">
                Use <code class="font-mono text-emerald-300">anyam new &lt;slug&gt;</code> or the <code class="font-mono text-emerald-300">scaffold_app</code> MCP tool in Antigravity to register an app, wire OAuth2 PKCE, and deploy via <code class="font-mono text-emerald-300">publish_staging</code>.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ $basePath }}/setup" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-slate-200 transition-colors min-h-[44px]">
                Read Setup Guide
            </a>
            <a href="{{ $basePath }}/reference" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/[0.05] px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 transition-colors min-h-[44px]">
                View SDK Reference
            </a>
        </div>
    </div>
</section>
@endsection
