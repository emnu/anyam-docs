@extends('layouts.docs')

@section('content')
<!-- Sub-header Strip -->
<div class="border-b border-white/10 bg-[#090e1a]">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
            <a href="{{ $basePath }}/training" class="hover:text-white underline underline-offset-4">Training</a>
            <span aria-hidden="true">/</span>
            <span class="text-slate-200 font-medium" aria-current="page">{{ $currentModule['number'] }}: {{ $currentModule['title'] }}</span>
        </nav>

        <button type="button" id="docs-sidebar-drawer-toggle" aria-expanded="false" aria-controls="docs-sidebar"
                class="md:hidden inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-white/10 min-h-[34px]">
            Syllabus Menu
        </button>
    </div>
</div>

<!-- 2-Column Interactive Module Reader -->
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row gap-8 py-8">
        <!-- Left Sidebar: Training Syllabus -->
        <aside id="docs-sidebar" aria-label="Training Syllabus"
               class="hidden md:block w-full md:w-72 lg:w-80 shrink-0 md:border-r md:border-white/10 md:pr-6 md:sticky md:top-20 md:h-[calc(100dvh-130px)] md:overflow-y-auto">
            <nav aria-label="Training modules" class="space-y-1.5 pb-8">
                @foreach($modules as $mod)
                    @php $isCurrent = $mod['slug'] === $currentModule['slug']; @endphp
                    <a href="{{ $basePath }}/training/{{ $mod['slug'] }}"
                       @class([
                           'flex flex-col gap-0.5 rounded-xl px-3.5 py-2.5 transition-colors border',
                           'border-emerald-400/40 bg-emerald-500/15 text-white' => $isCurrent,
                           'border-transparent text-slate-300 hover:bg-white/[0.05] hover:text-white' => !$isCurrent,
                       ])
                       @if($isCurrent) aria-current="page" @endif>
                        <div class="flex items-center justify-between text-[11px] font-mono">
                            <span @class(['text-emerald-300' => $isCurrent, 'text-slate-400' => !$isCurrent])>{{ $mod['number'] }}</span>
                            <span class="text-slate-500">{{ $mod['duration'] }}</span>
                        </div>
                        <span class="text-xs font-semibold leading-snug">{{ $mod['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <!-- Main Module Column -->
        <article class="min-w-0 flex-1 space-y-10 pb-12">
            <header class="space-y-4 border-b border-white/10 pb-6">
                <div class="flex flex-wrap items-center gap-3 text-xs font-mono">
                    <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-0.5 text-emerald-300">
                        {{ $currentModule['number'] }}
                    </span>
                    <span class="text-slate-400">{{ $currentModule['duration'] }}</span>
                    <span class="text-slate-600">·</span>
                    <span class="text-slate-400">Prerequisites: {{ $currentModule['prerequisites'] }}</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-white sm:text-4xl">
                    {{ $currentModule['title'] }}
                </h1>

                <p class="text-base text-slate-300 leading-relaxed">
                    {{ $currentModule['summary'] }}
                </p>

                @if(!empty($currentModule['objectives']))
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 space-y-2.5">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-emerald-300 font-mono">Learning Objectives</h2>
                        <ul class="list-disc list-inside space-y-1.5 text-sm text-slate-300">
                            @foreach($currentModule['objectives'] as $obj)
                                <li>{{ $obj }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </header>

            <!-- Relevant Screenshot (with click-to-zoom lightbox) -->
            @if(!empty($currentModule['screenshot']) && file_exists(public_path($currentModule['screenshot']['src'])))
                <figure class="rounded-2xl border border-white/10 bg-[#0b1120] p-4 space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-mono text-emerald-300">{{ $currentModule['screenshot']['title'] }}</span>
                        <button type="button"
                                data-lightbox-src="{{ $basePath }}/{{ $currentModule['screenshot']['src'] }}"
                                data-lightbox-title="{{ $currentModule['screenshot']['title'] }}"
                                class="rounded-lg border border-white/15 bg-white/[0.04] px-2.5 py-1 text-xs text-slate-200 hover:bg-white/10">
                            Zoom Screenshot
                        </button>
                    </div>
                    <img src="{{ $basePath }}/{{ $currentModule['screenshot']['src'] }}"
                         alt="{{ $currentModule['screenshot']['title'] }}"
                         class="w-full rounded-xl border border-white/10 object-cover cursor-zoom-in"
                         data-lightbox-src="{{ $basePath }}/{{ $currentModule['screenshot']['src'] }}"
                         data-lightbox-title="{{ $currentModule['screenshot']['title'] }}">
                    <figcaption class="text-xs text-slate-400">
                        {{ $currentModule['screenshot']['caption'] }}
                    </figcaption>
                </figure>
            @endif

            <!-- Lesson Sections -->
            <div class="space-y-8">
                @foreach($currentModule['sections'] as $idx => $section)
                    <section class="space-y-4">
                        <h2 class="text-xl font-semibold text-white">{{ $section['heading'] }}</h2>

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

                        @if(!empty($section['table']))
                            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-white/[0.02]">
                                <table class="w-full text-left text-sm">
                                    <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-300">
                                        <tr>
                                            @foreach($section['table']['headers'] as $th)
                                                <th scope="col" class="px-5 py-3">{{ $th }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10 text-slate-300">
                                        @foreach($section['table']['rows'] as $row)
                                            <tr>
                                                @foreach($row as $cellIdx => $cell)
                                                    @if($cellIdx === 0)
                                                        <th scope="row" class="px-5 py-3 font-semibold text-white">{{ $cell }}</th>
                                                    @else
                                                        <td class="px-5 py-3 text-slate-300">{{ $cell }}</td>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(!empty($section['code']))
                            @php $codeId = 'training-code-'.$idx; @endphp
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

            <!-- Interactive Lab / Capstone Checklist -->
            @if(!empty($currentModule['lab']))
                <section class="rounded-2xl border border-emerald-400/30 bg-emerald-500/[0.06] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-white">{{ $currentModule['lab']['title'] }}</h2>
                        <span class="text-xs font-mono text-emerald-300" data-lab-counter="{{ $currentModule['slug'] }}">
                            0 / {{ count($currentModule['lab']['steps']) }} done
                        </span>
                    </div>
                    <div class="space-y-2.5">
                        @foreach($currentModule['lab']['steps'] as $stepIdx => $stepText)
                            @php $checkId = $currentModule['slug'].'-step-'.$stepIdx; @endphp
                            <label for="{{ $checkId }}" class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#0b1120]/80 p-3.5 cursor-pointer hover:border-emerald-400/40 transition-colors">
                                <input type="checkbox"
                                       id="{{ $checkId }}"
                                       data-lab-check="{{ $currentModule['slug'] }}"
                                       data-step-index="{{ $stepIdx }}"
                                       class="mt-0.5 h-4 w-4 rounded border-white/25 accent-emerald-400">
                                <span class="text-sm text-slate-200 leading-relaxed">{{ $stepText }}</span>
                            </label>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Interactive Knowledge Check -->
            @if(!empty($currentModule['quiz']))
                <section class="space-y-4">
                    <h2 class="text-xl font-semibold text-white">Interactive Knowledge Check</h2>
                    <div class="space-y-3">
                        @foreach($currentModule['quiz'] as $qIdx => $qa)
                            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 space-y-3">
                                <p class="text-sm font-medium text-white">{{ $qIdx + 1 }}. {{ $qa['q'] }}</p>
                                <button type="button"
                                        data-quiz-toggle="quiz-ans-{{ $qIdx }}"
                                        aria-expanded="false"
                                        class="inline-flex items-center rounded-lg border border-emerald-400/30 bg-emerald-400/10 px-3 py-1.5 text-xs font-mono text-emerald-300 hover:bg-emerald-400/20 transition-colors">
                                    Reveal Answer
                                </button>
                                <p id="quiz-ans-{{ $qIdx }}" hidden class="text-sm text-emerald-200 border-t border-white/10 pt-3">
                                    {{ $qa['a'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Previous / Next Module Pagination -->
            <nav aria-label="Module pagination" class="mt-12 grid gap-4 border-t border-white/10 pt-8 sm:grid-cols-2">
                @if($prevModule)
                    <a href="{{ $basePath }}/training/{{ $prevModule['slug'] }}"
                       class="rounded-xl border border-white/10 bg-white/[0.03] p-4 hover:border-emerald-400/40 hover:bg-white/[0.06] transition-colors">
                        <div class="text-xs font-mono text-slate-400">← Previous ({{ $prevModule['number'] }})</div>
                        <div class="mt-1 text-sm font-semibold text-white">{{ $prevModule['title'] }}</div>
                    </a>
                @else
                    <div></div>
                @endif

                @if($nextModule)
                    <a href="{{ $basePath }}/training/{{ $nextModule['slug'] }}"
                       class="rounded-xl border border-white/10 bg-white/[0.03] p-4 text-right hover:border-emerald-400/40 hover:bg-white/[0.06] transition-colors">
                        <div class="text-xs font-mono text-emerald-400">Next ({{ $nextModule['number'] }}) →</div>
                        <div class="mt-1 text-sm font-semibold text-white">{{ $nextModule['title'] }}</div>
                    </a>
                @endif
            </nav>
        </article>
    </div>
</div>

<!-- Native Screenshot Lightbox Dialog -->
<dialog id="screenshot-lightbox" class="m-auto max-w-5xl w-[94vw] rounded-2xl border border-white/15 bg-[#070b14] p-4 text-white backdrop:bg-black/80">
    <div class="flex items-center justify-between gap-4 pb-3 border-b border-white/10">
        <span id="lightbox-title" class="text-sm font-mono text-emerald-300"></span>
        <button type="button" id="lightbox-close" class="rounded-lg border border-white/15 px-3 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white">
            Close (Esc)
        </button>
    </div>
    <img id="lightbox-img" src="" alt="" class="mt-3 w-full rounded-xl border border-white/10">
</dialog>
@endsection
