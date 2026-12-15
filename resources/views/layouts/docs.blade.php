<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>{{ $pageTitle }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased selection:bg-emerald-500/30 selection:text-emerald-200 flex flex-col">
    <a href="#main-content" class="visually-hidden fixed top-3 left-3 z-50 rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 shadow-lg">
        Skip to main content
    </a>

    <div id="live-announcer" class="visually-hidden" aria-live="polite" aria-atomic="true"></div>

    <header class="sticky top-0 z-40 border-b border-white/10 bg-[#070b14]/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ $basePath }}/" class="flex items-center gap-2.5 text-white hover:text-emerald-300 transition-colors">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-400 to-cyan-500 text-slate-950 font-bold text-sm shadow-sm shadow-emerald-500/20" aria-hidden="true">
                        A
                    </span>
                    <span class="font-semibold tracking-tight text-base">Anyam</span>
                    <span class="hidden sm:inline-flex items-center rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2 py-0.5 text-[11px] font-mono text-emerald-300">
                        {{ strtoupper($anyamEnv) }}
                    </span>
                </a>

                <nav aria-label="Primary" class="hidden md:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['key' => 'overview', 'label' => 'Overview', 'href' => $basePath.'/'],
                            ['key' => 'documentation', 'label' => 'Documentation', 'href' => $basePath.'/documentation'],
                            ['key' => 'training', 'label' => 'Training', 'href' => $basePath.'/training'],
                            ['key' => 'architecture', 'label' => 'Architecture', 'href' => $basePath.'/architecture'],
                            ['key' => 'setup', 'label' => 'CLI & MCP Setup', 'href' => $basePath.'/setup'],
                            ['key' => 'reference', 'label' => 'SDK & Reference', 'href' => $basePath.'/reference'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           @class([
                               'px-3 py-2 rounded-lg text-sm font-medium transition-colors min-h-[36px] inline-flex items-center',
                               'bg-white/10 text-white' => $activePage === $item['key'],
                               'text-slate-300 hover:text-white hover:bg-white/[0.06]' => $activePage !== $item['key'],
                           ])
                           @if($activePage === $item['key']) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden lg:inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-xs font-mono text-slate-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    {{ $banner }}
                </span>

                @if($anyamUser)
                    <a href="{{ $basePath }}/workspace"
                       @class([
                           'inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 text-xs font-medium transition-colors min-h-[36px]',
                           'border-emerald-400/40 bg-emerald-400/15 text-emerald-200' => $activePage === 'workspace',
                           'border-white/15 bg-white/[0.05] text-slate-200 hover:bg-white/10' => $activePage !== 'workspace',
                       ])>
                        <span class="h-2 w-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                        <span>{{ $anyamUser->name }}</span>
                    </a>
                    <form method="POST" action="{{ $logoutUrl }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-lg border border-white/10 bg-white/[0.03] px-2.5 py-1.5 text-xs text-slate-300 hover:bg-white/10 hover:text-white transition-colors min-h-[36px]">
                            Sign out
                        </button>
                    </form>
                @else
                    <a href="{{ $loginUrl }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors min-h-[36px]">
                        Sign in with Anyam SSO
                    </a>
                @endif

                <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-nav"
                        class="md:hidden inline-flex items-center justify-center rounded-lg border border-white/15 p-2 text-slate-300 hover:bg-white/10 hover:text-white min-h-[40px] min-w-[40px]"
                        aria-label="Toggle navigation menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <nav id="mobile-nav" aria-label="Mobile" hidden class="border-t border-white/10 bg-[#090e1a] px-4 py-3 md:hidden">
            <div class="flex flex-col gap-1">
                @foreach($navItems as $item)
                    <a href="{{ $item['href'] }}"
                       @class([
                           'px-3 py-2.5 rounded-lg text-sm font-medium min-h-[44px] flex items-center',
                           'bg-white/10 text-white' => $activePage === $item['key'],
                           'text-slate-300 hover:bg-white/[0.06] hover:text-white' => $activePage !== $item['key'],
                       ])
                       @if($activePage === $item['key']) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @if($anyamUser)
                    <a href="{{ $basePath }}/workspace" class="px-3 py-2.5 rounded-lg text-sm font-medium text-emerald-300 hover:bg-white/[0.06] min-h-[44px] flex items-center">
                        SSO Workspace ({{ $anyamUser->name }})
                    </a>
                @endif
            </div>
        </nav>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-white/10 bg-[#05080f] py-10 mt-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between text-xs text-slate-400">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-slate-200 font-medium">
                    <span>Anyam Platform</span>
                    <span class="text-slate-600">·</span>
                    <span class="font-mono text-emerald-400">AI writes the code. Anyam runs the enterprise.</span>
                </div>
                <p>Built on the Anyam Platform itself (`slug: docs`, `anyam/laravel-sdk`, `platform.json` v1).</p>
            </div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ $basePath }}/" class="hover:text-white transition-colors">Overview</a>
                <a href="{{ $basePath }}/documentation" class="hover:text-white transition-colors">Documentation</a>
                <a href="{{ $basePath }}/training" class="hover:text-white transition-colors">Training</a>
                <a href="{{ $basePath }}/architecture" class="hover:text-white transition-colors">Architecture</a>
                <a href="{{ $basePath }}/setup" class="hover:text-white transition-colors">Setup</a>
                <a href="{{ $basePath }}/reference" class="hover:text-white transition-colors">Reference</a>
                <a href="mailto:{{ $supportEmail }}" class="text-emerald-400 hover:text-emerald-300 transition-colors">{{ $supportEmail }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
