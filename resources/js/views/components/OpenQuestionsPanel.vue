<template>
    <aside class="rounded-2xl border bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-900">Preguntas abiertas</h3>
            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                {{ questions.length }}
            </span>
        </div>

        <div class="mt-4 space-y-3">
            <div v-for="q in questions" :key="q.id" class="rounded-xl border bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-900">{{ q.question }}</p>
                <p class="mt-2 text-xs text-slate-600 whitespace-pre-line">{{ q.context }}</p>
            </div>
        </div>
    </aside>
</template>

<script setup>
defineProps({ questions: { type: Array, required: true } })
</script>
