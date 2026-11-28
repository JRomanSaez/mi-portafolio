<template>
    <div v-if="open && demo" class="fixed inset-0 z-50 overflow-y-auto bg-ink-900/50 p-4" role="dialog" aria-modal="true"
        :aria-label="demo.title || 'Demo'" @click.self="$emit('close')">
        <div class="gp-card mx-auto my-8 w-full max-w-5xl">
            <div class="flex items-start justify-between gap-3 border-b border-ink-100 p-5">
                <div class="min-w-0">
                    <p class="text-lg font-bold text-ink-900 break-words">{{ demo.title || 'Demo' }}</p>
                    <p v-if="demo.description" class="mt-1 text-sm text-ink-500">{{ demo.description }}</p>
                </div>
                <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary shrink-0" aria-label="Cerrar" @click="$emit('close')">
                    <UiIcon name="x" />
                </button>
            </div>
            <DemoPlayer :demo="demo" />
        </div>
    </div>
</template>

<script setup>
/**
 * Ventana con una demo (vídeo, imagen o enlace). Se cierra con Escape, pulsando fuera o con la X.
 */
import { onBeforeUnmount, onMounted } from "vue";
import DemoPlayer from "./DemoPlayer.vue";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const props = defineProps({
    open: { type: Boolean, default: false },
    demo: { type: Object, default: null },
});
const emit = defineEmits(["close"]);

const onKey = (e) => props.open && e.key === "Escape" && emit("close");
onMounted(() => window.addEventListener("keydown", onKey));
onBeforeUnmount(() => window.removeEventListener("keydown", onKey));
</script>
