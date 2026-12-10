@extends('layouts.docs')

@section('content')
@php
    $searchItems = [];
    foreach ($categories as $cat) {
        foreach ($cat['articles'] as $art) {
            $searchItems[] = [
                'category_slug' => $cat['slug'],
                'category_title' => $cat['title'],
                'title' => $art['title'],
                'summary' => $art['summary'],
                'url' => $basePath.'/docs/'.$cat['slug'].'/'.$art['slug'].'?runtime='.$activeRuntime,
            ];
        }
    }
@endphp

<section class="relative overflow-hidden border-b border-white/10">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(16,185,129,0.14),_transparent_60%)]" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 pt-8 pb-16 sm:px-6 lg:px-8 relative">
        <!-- Runtime switcher strip -->
        <div class="flex justify-end mb-8">
            <div class="inline-flex items-center rounded-xl border border-white/10 bg-white/[0.03] p-1 text-xs" role="group" aria-label="Runtime context">
                @foreach(['laravel' => 'Laravel 13', 'go' => 'Go', 'platform' => 'Platform'] as $rtKey => $rtLabel)
                    <a href="{{ $basePath }}/documentation?runtime={{ $rtKey }}"
                       @class([
                           'px-3 py-1.5 rounded-lg font-medium transition-colors min-h-[30px] inline-flex items-center',
                           'bg-emerald-500 text-slate-950 font-semibold' => $activeRuntime === $rtKey,
                           'text-slate-300 hover:text-white' => $activeRuntime !== $rtKey,
                       ])>
                        {{ $rtLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Centered Hero -->
        <div class="mx-auto max-w-3xl text-center space-y-5">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3.5 py-1 text-xs font-mono text-emerald-300">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                AI writes the code. Anyam runs the enterprise.
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-white sm:text-5xl leading-[1.12]">
                Anyam Platform Documentation
            </h1>

            <p class="text-base font-medium text-emerald-300 sm:text-lg">
                Why drag-and-drop when AI codes it faster?
            </p>
            <p class="mx-auto max-w-2xl text-sm text-slate-300 leading-relaxed sm:text-base">
                Code in Antigravity or VS Code. Govern, secure, and deploy like an enterprise platform—with zero lock-in.
            </p>

            <!-- Centered Search Bar + Quick-Jump Pill -->
            <div class="pt-3 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-2.5">
                <div class="relative flex-1 max-w-lg">
                    <label for="docs-search-input" class="visually-hidden">Search documentation</label>
                    <input
                        id="docs-search-input"
                        type="search"
                        placeholder="Search documentation (e.g. SSO, Traefik, timers, shadow table)..."
                        autocomplete="off"
                        class="w-full rounded-xl border border-white/15 bg-[#0b1120] px-4 py-2.5 text-sm text-white placeholder:text-slate-400 focus:border-emerald-400 focus:outline-none min-h-[44px]"
                    >
                </div>
                <a href="{{ $basePath }}/docs/ai-agentic-development/installing-anyam-cli-and-mcp?runtime={{ $activeRuntime }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-2.5 text-xs font-mono font-semibold text-emerald-300 hover:bg-emerald-400/20 transition-colors min-h-[44px] whitespace-nowrap">
                    CLI &amp; MCP Quickstart →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Live Search Results (hidden until user types) -->
<section id="docs-search-results" hidden class="mx-auto max-w-5xl px-4 pt-8 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-white/10 bg-[#0b1120] p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-white">Matching Articles</h2>
            <span id="docs-search-count" class="text-xs font-mono text-emerald-300"></span>
        </div>
        <ul id="docs-search-list" class="space-y-2"></ul>
    </div>
</section>

<!-- 3-Column Topic Card Grid (All 13 Categories) -->
<section aria-labelledby="topics-grid-heading" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-baseline justify-between gap-4">
        <h2 id="topics-grid-heading" class="text-lg font-semibold text-white">Browse by Topic</h2>
        <span class="text-xs font-mono text-slate-400">{{ count($categories) }} categories</span>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($categories as $category)
            @php
                $firstArticle = $category['articles'][0];
                $cardHref = $basePath.'/docs/'.$category['slug'].'/'.$firstArticle['slug'].'?runtime='.$activeRuntime;
            @endphp
            <a href="{{ $cardHref }}"
               data-category-card="{{ $category['slug'] }}"
               class="group flex flex-col justify-between rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition-colors hover:border-emerald-400/40 hover:bg-white/[0.06] min-h-[148px]">
                <div class="space-y-2.5">
                    <h3 class="text-base font-semibold text-white group-hover:text-emerald-300 transition-colors">
                        {{ $category['title'] }}
                    </h3>
                    <p class="text-sm text-slate-400 leading-relaxed line-clamp-3">
                        {{ $category['description'] }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<script id="docs-search-index" type="application/json">{!! json_encode($searchItems, JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
