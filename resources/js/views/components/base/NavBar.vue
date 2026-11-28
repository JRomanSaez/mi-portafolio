<template>
    <header class="gp-topbar sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <!-- Logo -->
                <RouterLink to="/" class="flex items-center gap-2">
                    <BrandLogo />
                </RouterLink>

                <!-- Navegación derecha -->
                <nav class="flex items-center gap-4">
                    <!-- NO logueado -->
                    <template v-if="!loading && !user">
                        <RouterLink to="/login" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                            Iniciar sesión
                        </RouterLink>

                        <RouterLink to="/register"
                            class="gp-btn-primary inline-flex items-center rounded-full px-4 py-2 text-sm font-medium">
                            Registrarse
                        </RouterLink>
                    </template>

                    <!-- Logueado -->
                    <template v-else-if="user">
                        <a :href="`/u/${user.username}`">
                            <p class="text-sm font-medium text-gray-700">Perfil Público</p>
                        </a>

                        <RouterLink to="/panel" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                            Mi Panel
                        </RouterLink>
                        <RouterLink to="/panel/projects" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                            Mis Proyectos
                        </RouterLink>
                        <RouterLink to="/panel/instrucciones" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                            Instrucciones
                        </RouterLink>

                        <button @click="logout" class="text-sm font-medium text-red-600 hover:underline cursor-pointer">
                            Salir
                        </button>
                    </template>
                </nav>
            </div>
        </div>
    </header>
</template>

<script setup>
import { useAuthStore } from "@/stores/auth";
import BrandLogo from "@/views/components/brand/BrandLogo.vue";
import { onMounted, computed } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const auth = useAuthStore();

const user = computed(() => auth.user);
const loading = computed(() => auth.loading);


onMounted(() => {
    if (!auth.initialized) auth.fetchUser();
});

async function logout() {
    await auth.logout();
    router.push("/");
}
</script>
