<template>
    <div v-if="modelValue" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/55 backdrop-blur-sm" @click="$emit('update:modelValue', false)"></div>

        <div
            class="relative w-full max-w-5xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl">
            <div class="border-b border-slate-200 bg-gradient-to-r from-rose-50 via-white to-amber-50 px-6 py-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-3 py-1 text-xs font-medium text-white">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            Límite alcanzado
                        </div>

                        <h3 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">
                            Has llegado al máximo de proyectos
                        </h3>

                        <p class="mt-2 max-w-2xl text-sm text-slate-600">
                            Tu plan actual ya no admite más proyectos. Elige uno de los packs disponibles para ampliar
                            tu capacidad cuando activemos la compra simulada.
                        </p>
                    </div>

                    <div v-if="quota" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tu cuota</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">
                            {{ quota.used }} / {{ quota.limit ?? '∞' }} proyectos
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ quota.remaining ?? 0 }} disponibles ahora mismo
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-6">
                <div v-if="loading" class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <p class="text-sm font-medium text-slate-900">Cargando packs disponibles...</p>
                    <p class="mt-1 text-sm text-slate-600">Estamos preparando las opciones de ampliación.</p>
                </div>

                <div v-else-if="packs.length" class="grid gap-4 lg:grid-cols-3">
                    <article v-for="(pack, index) in packs" :key="pack.code || index"
                        class="relative overflow-hidden rounded-2xl border p-5 shadow-sm transition"
                        :class="index === 1
                            ? 'border-slate-900 bg-slate-900 text-white shadow-lg'
                            : 'border-slate-200 bg-white text-slate-900'">
                        <div v-if="index === 1"
                            class="absolute right-4 top-4 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">
                            Recomendado
                        </div>

                        <p class="text-sm font-semibold" :class="index === 1 ? 'text-white/80' : 'text-slate-500'">
                            {{ pack.name }}
                        </p>

                        <div class="mt-4 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-4xl font-semibold tracking-tight">
                                    +{{ pack.project_slots }}
                                </p>
                                <p class="mt-1 text-sm" :class="index === 1 ? 'text-white/70' : 'text-slate-500'">
                                    proyectos extra
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xs font-semibold uppercase tracking-wide"
                                    :class="index === 1 ? 'text-white/60' : 'text-slate-500'">
                                    Precio
                                </p>
                                <p class="mt-1 text-2xl font-semibold tracking-tight">
                                    {{ formatPrice(pack.amount_cents) }}
                                </p>
                            </div>
                        </div>

                        <p class="mt-5 text-sm leading-6" :class="index === 1 ? 'text-white/75' : 'text-slate-600'">
                            Este pack aumentará tu límite de proyectos cuando conectemos la compra simulada.
                        </p>

                        <button type="button" disabled
                            class="mt-6 w-full rounded-xl border px-4 py-2 text-sm font-semibold transition disabled:cursor-not-allowed"
                            :class="index === 1
                                ? 'border-white/15 bg-white/10 text-white/80'
                                : 'border-slate-200 bg-slate-50 text-slate-500'">
                            Próximamente
                        </button>
                    </article>
                </div>

                <div v-else class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <p class="text-sm font-medium text-slate-900">No hemos podido cargar los packs ahora mismo.</p>
                    <p class="mt-1 text-sm text-slate-600">La simulación de compra se conectará en la siguiente iteración.</p>
                </div>

                <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-slate-600">
                        La simulación de compra quedará conectada en la siguiente iteración.
                    </p>

                    <button type="button" @click="$emit('update:modelValue', false)"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: Boolean,
    quota: {
        type: Object,
        default: null,
    },
    packs: {
        type: Array,
        default: () => [],
    },
    loading: Boolean,
});

defineEmits(["update:modelValue"]);

function formatPrice(amountCents) {
    const euros = (Number(amountCents) || 0) / 100;

    return new Intl.NumberFormat("es-ES", {
        style: "currency",
        currency: "EUR",
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(euros);
}
</script>
