<script setup>
import { computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const props = defineProps({
    message: {
        type: String,
        default: "No existe esa página.",
    },
    from: {
        type: String,
        default: null,
    },
});

const router = useRouter();
const auth = useAuthStore();

const safeRoute = computed(() =>
    auth.isAuthenticated ? { name: "panel.dashboard" } : { name: "project" }
);

onMounted(async () => {
    // asegura estado auth para decidir bien el destino
    if (!auth.initialized) {
        await auth.fetchUser();
    }
});

function goBack() {
    // evita router.back() ciego que puede llevar a login
    if (window.history.length > 1) {
        router.back();
    } else {
        router.push(safeRoute.value);
    }
}

function goSafe() {
    router.push(safeRoute.value);
}
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
        <div class="w-full max-w-xl">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
                <div class="flex items-start gap-6">
                    <div class="text-6xl font-extrabold text-gray-900">404</div>

                    <div>
                        <h1 class="text-xl font-semibold text-gray-900">
                            Página no encontrada
                        </h1>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ message }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <button @click="goBack"
                                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                                Volver
                            </button>

                            <button @click="goSafe"
                                class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                                {{ auth.isAuthenticated ? "Ir al panel" : "Ir al inicio" }}
                            </button>
                        </div>
                    </div>
                </div>

                <p v-if="from" class="mt-6 text-xs text-gray-500 break-all">
                    URL solicitada:
                    <span class="font-mono">{{ from }}</span>
                </p>
            </div>

            <p class="text-xs text-gray-500 mt-4 text-center">
                Si el problema persiste, revisa la URL o vuelve a una sección válida.
            </p>
        </div>
    </div>
</template>
