<template>
    <!-- Subscribed state -->
    <div v-if="state === 'subscribed'" class="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-3-3a1 1 0 011.414-1.414L9 11.586l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
        Siguiendo el proyecto
    </div>

    <!-- Pending confirmation: el correo con el enlace va de camino -->
    <p v-else-if="state === 'pending'" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600">
        Te hemos enviado un correo a <strong class="break-all">{{ email }}</strong>. Pulsa el enlace para empezar a seguir el proyecto.
    </p>

    <!-- Idle / form state -->
    <div v-else class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <!-- Initial button -->
        <button
            v-if="state === 'idle'"
            type="button"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
            @click="state = 'form'"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            Seguir proyecto
        </button>

        <!-- Email form -->
        <form
            v-else-if="state === 'form' || state === 'loading'"
            class="flex flex-col gap-2 sm:flex-row sm:items-center"
            @submit.prevent="submit"
        >
            <input
                v-model="email"
                ref="emailInput"
                type="email"
                placeholder="tu@email.com"
                required
                :disabled="state === 'loading'"
                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-300 disabled:opacity-60"
            />
            <div class="flex gap-2">
                <button
                    type="submit"
                    :disabled="state === 'loading'"
                    class="inline-flex items-center justify-center rounded-xl gp-btn-primary px-4 py-2 text-sm font-medium text-white disabled:opacity-60 transition"
                >
                    <svg v-if="state === 'loading'" class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    {{ state === 'loading' ? 'Enviando…' : 'Confirmar' }}
                </button>
                <button
                    type="button"
                    :disabled="state === 'loading'"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 disabled:opacity-60 transition"
                    @click="cancel"
                >
                    Cancelar
                </button>
            </div>
        </form>

        <!-- Error message -->
        <p v-if="errorMessage" class="mt-1 text-xs text-red-600">{{ errorMessage }}</p>
    </div>
</template>

<script setup>
import { ref, nextTick, onMounted, watch } from 'vue';
import { subscribeToProject } from '@/services/api';

const props = defineProps({
    slug: { type: String, required: true },
});

const state = ref('idle'); // 'idle' | 'form' | 'loading' | 'pending' | 'subscribed'
const email = ref('');
const errorMessage = ref('');
const emailInput = ref(null);

async function submit() {
    if (!email.value) return;
    state.value = 'loading';
    errorMessage.value = '';
    try {
        await subscribeToProject(props.slug, email.value);
        // Se marca como «siguiendo» al volver del enlace de confirmación (ProjectPage, ?subscribed=1).
        state.value = 'pending';
    } catch (err) {
        state.value = 'form';
        const data = err?.response?.data;
        errorMessage.value = data?.errors?.email?.[0] ?? data?.message ?? 'No se pudo suscribir. Inténtalo de nuevo.';
    }
}

function cancel() {
    state.value = 'idle';
    email.value = '';
    errorMessage.value = '';
}

// Auto-focus the email input when form is shown
watch(
    () => state.value,
    async (val) => {
        if (val === 'form') {
            await nextTick();
            emailInput.value?.focus();
        }
    }
);

// On mount, restore subscription state from localStorage (per-browser, per-project)
onMounted(() => {
    try {
        const stored = localStorage.getItem(`ps_subscribed_${props.slug}`);
        if (stored === '1') {
            state.value = 'subscribed';
        }
    } catch {
        // ignore storage errors
    }
});
</script>
