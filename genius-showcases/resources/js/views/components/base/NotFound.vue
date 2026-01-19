<template>
    <div class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
        <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="text-6xl font-extrabold text-slate-900">404</div>
            <h1 class="mt-2 text-xl font-semibold text-slate-900">Página no encontrada</h1>
            <p class="mt-2 text-slate-600">
                {{ message }}
            </p>

            <div class="mt-6 flex flex-wrap gap-2">
                <button type="button"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-900 hover:bg-slate-50"
                    @click="router.back()">
                    Volver
                </button>

                <router-link to="/projects"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    Ir a proyectos
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useRouter } from "vue-router";

const router = useRouter();

defineProps({
    message: {
        type: String,
        default: "La ruta que buscas no existe.",
    },
});
</script>
