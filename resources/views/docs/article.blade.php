@extends('layouts.docs')

@section('content')
<!-- Sub-header Strip: Breadcrumbs + Runtime Switcher -->
<div class="border-b border-white/10 bg-[#090e1a]">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
            <a href="{{ $basePath }}/documentation?runtime={{ $activeRuntime }}" class="hover:text-white underline underline-offset-4">Docs</a>
            <span aria-hidden="true">/</span>
            <a href="{{ $basePath }}/docs/{{ $currentCategory['slug'] }}/{{ $currentCategory['articles'][0]['slug'] }}?runtime={{ $activeRuntime }}"
               class="hover:text-white underline underline-offset-4">
                {{ $currentCategory['title'] }}
            </a>
            <span aria-hidden="true">/</span>
            <span class="text-slate-200 font-medium" aria-current="page">{{ $currentArticle['title'] }}</span>
        </nav>

        <div class="flex items-center gap-2">
            <button type="button" id="docs-sidebar-drawer-toggle" aria-expanded="false" aria-controls="docs-sidebar"
                    class="md:hidden inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-white/10 min-h-[34px]">
                Topics Menu
            </button>

            <div class="inline-flex items-center rounded-lg border border-white/10 bg-white/[0.03] p-0.5 text-xs" role="group" aria-label="Runtime context">
                @foreach(['laravel' => 'Laravel 13', 'go' => 'Go', 'platform' => 'Platform'] as $rtKey => $rtLabel)
                    <a href="{{ $basePath }}/docs/{{ $currentCategory['slug'] }}/{{ $currentArticle['slug'] }}?runtime={{ $rtKey }}"
                       @class([
                           'px-2.5 py-1 rounded-md font-medium transition-colors',
                           'bg-emerald-500 text-slate-950 font-semibold' => $activeRuntime === $rtKey,
                           'text-slate-300 hover:text-white' => $activeRuntime !== $rtKey,
                       ])>
                        {{ $rtLabel }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- 2-Column Layout (No Right Sidebar / No Rating Widget) -->
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row gap-8 py-8">
        <!-- Left Sidebar: Collapsible Tree of 13 Categories -->
        <aside id="docs-sidebar" aria-label="Documentation Navigation"
               class="hidden md:block w-full md:w-72 lg:w-80 shrink-0 md:border-r md:border-white/10 md:pr-6 md:sticky md:top-20 md:h-[calc(100dvh-130px)] md:overflow-y-auto">
            <nav aria-label="Documentation sections" class="space-y-1.5 pb-8">
                @foreach($categories as $cat)
                    @php
                        $isActiveCategory = $cat['slug'] === $currentCategory['slug'];
                        $listId = 'sidebar-cat-'.$cat['slug'];
                    @endphp
                    <div>
                        <button type="button"
                                data-sidebar-toggle
                                aria-expanded="{{ $isActiveCategory ? 'true' : 'false' }}"
                                aria-controls="{{ $listId }}"
                                @class([
                                    'w-full flex items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm font-semibold transition-colors min-h-[38px]',
                                    'bg-emerald-500/15 text-emerald-300' => $isActiveCategory,
                                    'text-slate-200 hover:bg-white/[0.05] hover:text-white' => !$isActiveCategory,
                                ])>
                            <span>{{ $cat['title'] }}</span>
                            <svg data-chevron @class(['h-4 w-4 shrink-0 transition-transform', 'rotate-90' => $isActiveCategory])
                                 viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <ol id="{{ $listId }}" @if(!$isActiveCategory) hidden @endif
                            class="mt-1 ml-3 border-l border-white/10 pl-3 space-y-1">
                            @foreach($cat['articles'] as $art)
                                @php
                                    $isCurrentArticle = $isActiveCategory && $art['slug'] === $currentArticle['slug'];
                                @endphp
                                <li>
                                    <a href="{{ $basePath }}/docs/{{ $cat['slug'] }}/{{ $art['slug'] }}?runtime={{ $activeRuntime }}"
                                       @class([
                                           'block rounded-md px-2.5 py-1.5 text-xs leading-snug transition-colors',
                                           'bg-white/10 text-white font-medium' => $isCurrentArticle,
                                           'text-slate-400 hover:text-white hover:bg-white/[0.04]' => !$isCurrentArticle,
                                       ])
                                       @if($isCurrentArticle) aria-current="page" @endif>
                                        {{ $art['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </nav>
        </aside>

        <!-- Main Article Column (Full Remaining Width) -->
        <article class="min-w-0 flex-1 space-y-8 pb-12">
            <!-- Meta Row -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-0.5 text-xs font-mono text-emerald-300">
                        {{ $currentCategory['title'] }}
                    </span>
                    <span class="text-xs text-slate-400">
                        Last updated: <time datetime="{{ $currentArticle['updated_at'] }}">{{ $currentArticle['updated_at'] }}</time>
                    </span>
                </div>
                <a href="https://github.com/emnu/anyam-docs" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center rounded-lg border border-white/15 bg-white/[0.03] px-3 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white transition-colors">
                    Edit
                </a>
            </div>

            <!-- Article Header -->
            <header class="space-y-3">
                <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    {{ $currentArticle['title'] }}
                </h1>
                <p class="text-base text-slate-300 leading-relaxed">
                    {{ $currentArticle['summary'] }}
                </p>
            </header>

            <!-- Article Sections -->
            <div class="space-y-8">
                @foreach($currentArticle['sections'] as $idx => $section)
                    <section class="space-y-4">
                        <h2 class="text-xl font-semibold text-white pt-2">{{ $section['heading'] }}</h2>

                        @foreach($section['paragraphs'] ?? [] as $p)
                            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">{{ $p }}</p>
                        @endforeach

                        @if(!empty($section['bullets']))
                            <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-300">
                                @foreach($section['bullets'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if(!empty($section['code']))
                            @php $codeId = 'article-code-'.$idx; @endphp
                            <div class="code-block">
                                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                                    <span class="font-mono">{{ $section['code']['label'] ?? $section['code']['lang'] }}</span>
                                    <button type="button" data-copy-target="{{ $codeId }}"
                                            class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                        <span data-copy-label>Copy</span>
                                    </button>
                                </div>
                                <pre><code id="{{ $codeId }}">{{ $section['code']['content'] }}</code></pre>
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>

            <!-- Bottom Previous / Next Navigation -->
            <nav aria-label="Article pagination" class="mt-12 grid gap-4 border-t border-white/10 pt-8 sm:grid-cols-2">
                @if($prevArticle)
                    <a href="{{ $basePath }}/docs/{{ $prevArticle['category_slug'] }}/{{ $prevArticle['slug'] }}?runtime={{ $activeRuntime }}"
                       class="rounded-xl border border-white/10 bg-white/[0.03] p-4 hover:border-emerald-400/40 hover:bg-white/[0.06] transition-colors">
                        <div class="text-xs font-mono text-slate-400">← Previous</div>
                        <div class="mt-1 text-sm font-semibold text-white">{{ $prevArticle['title'] }}</div>
                    </a>
                @else
                    <div></div>
                @endif

                @if($nextArticle)
                    <a href="{{ $basePath }}/docs/{{ $nextArticle['category_slug'] }}/{{ $nextArticle['slug'] }}?runtime={{ $activeRuntime }}"
                       class="rounded-xl border border-white/10 bg-white/[0.03] p-4 text-right hover:border-emerald-400/40 hover:bg-white/[0.06] transition-colors">
                        <div class="text-xs font-mono text-emerald-400">Next →</div>
                        <div class="mt-1 text-sm font-semibold text-white">{{ $nextArticle['title'] }}</div>
                    </a>
                @endif
            </nav>
        </article>
    </div>
</div>
@endsection
