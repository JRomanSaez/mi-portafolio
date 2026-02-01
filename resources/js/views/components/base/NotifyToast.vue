<script setup>
import { computed } from 'vue'
import { useNotifyStore } from '@/stores/notify'

const notify = useNotifyStore()

const containerClasses = computed(() =>
    notify.type === 'success'
        ? 'border-emerald-200'
        : 'border-red-200'
)

const iconClasses = computed(() =>
    notify.type === 'success'
        ? 'bg-emerald-50 text-emerald-600'
        : 'bg-red-50 text-red-600'
)
</script>

<template>
    <transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 translate-y-2"
        enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 translate-y-2">
        <div v-if="notify.show" class="fixed top-6 right-6 z-[9999]
             w-full max-w-sm rounded-2xl border bg-white shadow-lg" :class="containerClasses" role="status"
            aria-live="polite">
            <div class="flex items-start gap-3 p-4">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl" :class="iconClasses">
                    <span v-if="notify.type === 'success'">✓</span>
                    <span v-else>!</span>
                </div>

                <p class="flex-1 text-sm text-slate-700">
                    {{ notify.message }}
                </p>

                <button @click="notify.hide"
                    class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                    ✕
                </button>
            </div>
        </div>
    </transition>
</template>
