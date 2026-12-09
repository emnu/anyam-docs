<script setup>
defineProps({
    appName: String,
    user: Object,
    banner: String,
});
</script>

<template>
    <div class="min-h-screen bg-slate-950 text-slate-100 p-8">
        <div class="max-w-3xl mx-auto rounded-2xl bg-white/[0.04] border border-white/10 p-6 space-y-4">
            <div class="text-xs font-mono text-emerald-400 uppercase tracking-wider">{{ banner }}</div>
            <h1 class="text-2xl font-bold">{{ appName || 'Anyam Docs' }}</h1>
            <p class="text-sm text-slate-400">
                Authenticated via Anyam SSO as <strong class="text-white">{{ user?.name }}</strong> ({{ user?.email }}).
            </p>
        </div>
    </div>
</template>
