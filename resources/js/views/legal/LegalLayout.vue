<template>
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-3xl px-4 py-10">
            <router-link to="/"
                class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-900">
                ← Volver al inicio
            </router-link>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h1 class="text-2xl font-semibold text-slate-900">
                    {{ title }}
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Última actualización: {{ lastUpdated }}
                </p>
                <div class="prose prose-slate mt-6 max-w-none text-sm text-slate-700">
                    <slot />
                </div>
            </article>
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: { type: String, required: true },
    lastUpdated: { type: String, default: () => new Date().toLocaleDateString("es-ES", { year: "numeric", month: "long", day: "numeric" }) },
});
</script>
