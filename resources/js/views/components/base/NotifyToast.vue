<script setup>
import { computed } from 'vue'
import { useNotifyStore } from '@/stores/notify'
import UiIcon from '@/views/components/icons/UiIcon.vue'

const notify = useNotifyStore()

// Éxito con el color «hecho» de la línea; error con el rojo común (BRAND.md §3).
const iconClasses = computed(() =>
    notify.type === 'success' ? 'gp-pill--done' : 'gp-btn-danger'
)
</script>

<template>
    <transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 translate-y-2"
        enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 translate-y-2">
        <div v-if="notify.show" class="fixed top-6 right-6 z-[9999]
             w-full max-w-sm gp-card" role="status"
            aria-live="polite">
            <div class="flex items-start gap-3 p-4">
                <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full font-bold" :class="iconClasses" aria-hidden="true">
                    {{ notify.type === 'success' ? '✓' : '!' }}
                </div>

                <p class="flex-1 text-sm text-ink-700 break-words">
                    {{ notify.message }}
                </p>

                <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" aria-label="Cerrar aviso" @click="notify.hide">
                    <UiIcon name="x" />
                </button>
            </div>
        </div>
    </transition>
</template>
