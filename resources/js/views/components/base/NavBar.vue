<template>
    <header class="gp-topbar sticky top-0 z-40">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <RouterLink to="/" class="flex shrink-0 items-center gap-2" aria-label="Inicio">
                    <BrandLogo />
                </RouterLink>

                <!-- Escritorio -->
                <nav v-if="!loading" class="hidden items-center gap-5 md:flex" aria-label="Principal">
                    <RouterLink v-for="l in links" :key="l.to" :to="l.to" class="gp-navlink">{{ l.label }}</RouterLink>
                    <button v-if="user" type="button" class="gp-btn gp-btn--sm gp-btn-secondary" @click="logout">
                        <UiIcon name="logout" /> Salir
                    </button>
                    <RouterLink v-else to="/register" class="gp-btn gp-btn--sm gp-btn--pill gp-btn-primary">Registrarse</RouterLink>
                </nav>

                <!-- Móvil -->
                <button v-if="!loading" type="button" class="gp-btn gp-btn--sm gp-btn-secondary md:hidden"
                    :aria-expanded="open" aria-controls="menu-movil" :aria-label="open ? 'Cerrar menú' : 'Abrir menú'"
                    @click="open = !open">
                    <UiIcon :name="open ? 'x' : 'menu'" />
                </button>
            </div>
        </div>

        <nav v-if="open" id="menu-movil" class="border-t border-ink-100 bg-white px-4 pb-4 pt-2 md:hidden" aria-label="Principal">
            <RouterLink v-for="l in links" :key="l.to" :to="l.to" class="gp-navlink gp-navlink--block">{{ l.label }}</RouterLink>
            <button v-if="user" type="button" class="gp-btn gp-btn-secondary mt-3 w-full" @click="logout">
                <UiIcon name="logout" /> Salir
            </button>
            <RouterLink v-else to="/register" class="gp-btn gp-btn--pill gp-btn-primary mt-3 w-full">Registrarse</RouterLink>
        </nav>
    </header>
</template>

<script setup>
/**
 * Barra superior: logotipo y enlaces según haya sesión o no. En móvil, los mismos enlaces en un panel
 * desplegable que se cierra al navegar o con Escape.
 */
import { computed, onBeforeUnmount, onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import BrandLogo from "@/views/components/brand/BrandLogo.vue";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const router = useRouter();
const route = useRoute();
const auth = useAuthStore();

const user = computed(() => auth.user);
const loading = computed(() => auth.loading);
const open = ref(false);

const links = computed(() =>
    user.value
        ? [
              { to: "/panel", label: "Mi panel" },
              { to: "/panel/projects", label: "Mis proyectos" },
              { to: `/u/${user.value.username}`, label: "Perfil público" },
              { to: "/panel/instrucciones", label: "Instrucciones" },
          ]
        : [{ to: "/login", label: "Iniciar sesión" }]
);

watch(() => route.fullPath, () => (open.value = false));

const closeOnEscape = (e) => e.key === "Escape" && (open.value = false);

onMounted(() => {
    if (!auth.initialized) auth.fetchUser();
    window.addEventListener("keydown", closeOnEscape);
});
onBeforeUnmount(() => window.removeEventListener("keydown", closeOnEscape));

async function logout() {
    open.value = false;
    await auth.logout();
    router.push("/");
}
</script>
