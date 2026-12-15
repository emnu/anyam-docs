@extends('layouts.docs')

@section('content')
<section class="relative overflow-hidden border-b border-white/10">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(16,185,129,0.14),_transparent_60%)]" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 relative">
        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3.5 py-1 text-xs font-mono text-emerald-300">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                Interactive Curriculum · 8 Modules + Capstone
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-white sm:text-5xl leading-[1.1]">
                Anyam Developer &amp; AI Agent Training
            </h1>

            <p class="text-base text-slate-300 leading-relaxed sm:text-lg">
                Independently scaffold, build, secure, debug, and ship production-ready enterprise applications on the Anyam Platform—following all platform guardrails with zero lock-in.
            </p>
        </div>

        <!-- Overall Progress Bar (hydrated from localStorage) -->
        <div class="mt-8 rounded-2xl border border-white/10 bg-[#0b1120] p-5 max-w-2xl" data-training-progress>
            <div class="flex items-center justify-between gap-4 text-xs font-mono">
                <span class="text-slate-300">Your Lab &amp; Capstone Progress</span>
                <span id="training-progress-label" class="text-emerald-300 font-semibold">0 / 0 steps completed</span>
            </div>
            <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="training-progress-bar">
                <div id="training-progress-fill" class="h-full bg-gradient-to-r from-emerald-400 to-cyan-400 transition-all duration-300" style="width: 0%"></div>
            </div>
        </div>
    </div>
</section>

<section aria-labelledby="curriculum-heading" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-baseline justify-between gap-4">
        <h2 id="curriculum-heading" class="text-xl font-bold text-white">Curriculum Modules</h2>
        <a href="{{ $basePath }}/training/{{ $modules[0]['slug'] }}" class="text-xs font-mono text-emerald-300 hover:text-emerald-200 underline underline-offset-4">
            Start Module 1 →
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($modules as $mod)
            <a href="{{ $basePath }}/training/{{ $mod['slug'] }}"
               class="group flex flex-col justify-between rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition-colors hover:border-emerald-400/40 hover:bg-white/[0.06]">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2 text-xs font-mono">
                        <span @class([
                            'rounded-full px-2.5 py-0.5 border',
                            'border-amber-400/30 bg-amber-400/10 text-amber-300' => $mod['slug'] === 'capstone',
                            'border-emerald-400/30 bg-emerald-400/10 text-emerald-300' => $mod['slug'] !== 'capstone',
                        ])>
                            {{ $mod['number'] }}
                        </span>
                        <span class="text-slate-400">{{ $mod['duration'] }}</span>
                    </div>

                    <h3 class="text-base font-semibold text-white group-hover:text-emerald-300 transition-colors">
                        {{ $mod['title'] }}
                    </h3>

                    <p class="text-sm text-slate-400 leading-relaxed line-clamp-3">
                        {{ $mod['summary'] }}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
                    <span>Prereq: {{ $mod['prerequisites'] }}</span>
                    @if(!empty($mod['lab']))
                        <span class="font-mono text-emerald-400" data-module-badge="{{ $mod['slug'] }}">
                            {{ count($mod['lab']['steps']) }} lab steps
                        </span>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</section>
@endsection
