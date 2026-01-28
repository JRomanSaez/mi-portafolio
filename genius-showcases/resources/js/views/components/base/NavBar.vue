<template>
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <!-- Logo -->
                <RouterLink to="/" class="flex items-center gap-2">
                    <!-- Puedes sustituir esto por un SVG o imagen -->
                    <span class="text-lg font-semibold text-gray-900">MiPortfolio</span>
                </RouterLink>

                <!-- Navegación derecha -->
                <nav class="flex items-center gap-4">
                    <!-- NO logueado -->
                    <template v-if="!loading && !user">
                        <RouterLink to="/login" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                            Iniciar sesión
                        </RouterLink>

                        <RouterLink to="/register"
                            class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                            Registrarse
                        </RouterLink>
                    </template>

                    <!-- Logueado -->
                    <template v-else-if="user">
                        <RouterLink to="/panel/projects" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                            Mis proyectos
                        </RouterLink>

                        <button @click="logout" class="text-sm font-medium text-red-600 hover:underline">
                            Salir
                        </button>
                    </template>
                </nav>
            </div>
        </div>
    </header>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const user = ref(null);
const loading = ref(true);

async function fetchUser() {
    try {
        const { data } = await axios.get("/api/user");
        user.value = data;
    } catch {
        user.value = null;
    } finally {
        loading.value = false;
    }
}

async function logout() {
    try {
        await axios.post("/logout");
    } finally {
        user.value = null;
        router.push("/");
    }
}

onMounted(fetchUser);
</script>
