@extends('layouts.docs')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 space-y-10">
    <header class="space-y-3">
        <p class="text-xs font-mono uppercase tracking-wider text-emerald-400">Authenticated Anyam SSO Session</p>
        <h1 class="text-3xl font-bold tracking-tight text-white">SSO Workspace</h1>
        <p class="text-sm text-slate-300">
            This route is protected by <code class="font-mono text-emerald-300">['anyam.auth', 'anyam.permission:docs.view']</code> and demonstrates live OAuth2 PKCE + ODC per-environment RBAC.
        </p>
    </header>

    <div class="grid gap-6 md:grid-cols-2">
        <section class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-lg font-semibold text-white">Authenticated Identity</h2>
            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between gap-4 border-b border-white/10 pb-2">
                    <dt class="text-slate-400">Name</dt>
                    <dd class="font-medium text-white">{{ $anyamUser->name }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-white/10 pb-2">
                    <dt class="text-slate-400">Email</dt>
                    <dd class="font-mono text-xs text-emerald-300">{{ $anyamUser->email }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-white/10 pb-2">
                    <dt class="text-slate-400">Environment</dt>
                    <dd class="font-mono text-xs text-cyan-300">{{ $anyamEnv }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-400">Control Plane</dt>
                    <dd class="font-mono text-xs text-slate-300">{{ $controlPlaneUrl }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-lg font-semibold text-white">Effective Permissions ({{ strtoupper($anyamEnv) }})</h2>
            @if(count($anyamUser->permissions ?? []) > 0)
                <ul class="flex flex-wrap gap-2">
                    @foreach($anyamUser->permissions as $perm)
                        <li class="rounded-lg border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-mono text-emerald-200">
                            {{ $perm }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-slate-400">No permissions granted in this environment.</p>
            @endif

            <div class="pt-3 border-t border-white/10 space-y-1 text-xs text-slate-400">
                <div><strong class="text-slate-200">APP_DISPLAY_BANNER:</strong> <span class="font-mono">{{ $banner }}</span></div>
                <div><strong class="text-slate-200">DOCS_SUPPORT_EMAIL:</strong> <span class="font-mono">{{ $supportEmail }}</span></div>
            </div>
        </section>
    </div>
</div>
@endsection
