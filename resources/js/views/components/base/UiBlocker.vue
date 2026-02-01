<template>
    <transition enter-active-class="transition ease-out duration-150" enter-from-class="opacity-0"
        enter-to-class="opacity-100" leave-active-class="transition ease-in duration-150" leave-from-class="opacity-100"
        leave-to-class="opacity-0">
        <div v-if="show" class="fixed inset-0 flex items-center justify-center" :style="{ zIndex: zIndex }"
            role="status" aria-live="polite" aria-busy="true">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black" :style="{ opacity: backdropOpacity }"></div>

            <!-- Card -->
            <div class="relative mx-4 w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start gap-4">
                    <!-- Spinner -->
                    <div class="mt-1 h-6 w-6 shrink-0 animate-spin rounded-full border-2 border-slate-200 border-t-slate-700"
                        aria-hidden="true"></div>

                    <div class="min-w-0">
                        <p v-if="title" class="text-base font-semibold text-slate-900">
                            {{ title }}
                        </p>

                        <p class="mt-1 text-sm text-slate-700">
                            {{ currentMessage }}
                        </p>

                        <p v-if="hint" class="mt-2 text-xs text-slate-500">
                            {{ hint }}
                        </p>
                    </div>
                </div>

                <!-- Optional: little progress bar shimmer -->
                <div v-if="showProgress" class="mt-5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full w-1/2 animate-pulse rounded-full bg-slate-300"></div>
                </div>
            </div>
        </div>
    </transition>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from "vue";

const props = defineProps({
    show: { type: Boolean, default: false },

    // Si NO pasas messages[], usa este texto
    message: { type: String, default: "" },

    // Si pasas array, rota automáticamente
    messages: { type: Array, default: () => [] },

    // ms para rotación (si messages.length > 1)
    rotateEvery: { type: Number, default: 2200 },

    // Textos opcionales
    title: { type: String, default: "" },
    hint: { type: String, default: "" },

    // UI
    backdropOpacity: { type: Number, default: 0.55 },
    zIndex: { type: [String, Number], default: 9999 },
    showProgress: { type: Boolean, default: false },
});

const idx = ref(0);
let timer = null;

const normalizedMessages = computed(() => {
    const arr = Array.isArray(props.messages) ? props.messages.filter(Boolean) : [];
    if (arr.length) return arr;
    if (props.message?.trim()) return [props.message.trim()];
    return ["Cargando..."];
});

const currentMessage = computed(() => {
    return normalizedMessages.value[idx.value] ?? normalizedMessages.value[0];
});

function stopRotation() {
    if (timer) {
        clearInterval(timer);
        timer = null;
    }
}

function startRotation() {
    stopRotation();
    if (!props.show) return;

    idx.value = 0;
    const msgs = normalizedMessages.value;
    if (msgs.length <= 1) return;

    timer = setInterval(() => {
        idx.value = (idx.value + 1) % msgs.length;
    }, Math.max(400, props.rotateEvery));
}

watch(
    () => [props.show, props.rotateEvery, normalizedMessages.value.length],
    () => startRotation(),
    { immediate: true }
);

onBeforeUnmount(() => stopRotation());
</script>
