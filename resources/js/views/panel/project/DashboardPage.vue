<template>
    <section class="mx-auto max-w-6xl px-6 py-10">
        <!-- Cabecera -->
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-ink-900">Tu panel</h1>
                <p class="mt-2 max-w-xl text-ink-500">
                    Gestiona tus proyectos, sus funcionalidades, hitos y demos desde un único sitio.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <RouterLink to="/panel/instrucciones" class="gp-btn gp-btn-secondary">Instrucciones</RouterLink>
                <RouterLink to="/panel/projects" class="gp-btn gp-btn-secondary">Mis proyectos</RouterLink>
                <RouterLink to="/panel/projects/create" class="gp-btn gp-btn-primary">
                    <UiIcon name="plus" /> Nuevo proyecto
                </RouterLink>
            </div>
        </header>

        <div class="mt-8">
            <!-- Indicadores -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <StatCard title="Proyectos" :value="stats.total" />
                <StatCard v-for="(cfg, key) in PROJECT_STATUS" :key="key" :title="cfg.label" :value="stats[key] ?? 0"
                    :pill="cfg.badge || 'gp-pill--closed'" />
            </div>

            <!-- Accesos rápidos -->
            <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
                <RouterLink v-for="a in quickActions" :key="a.to" :to="a.to"
                    class="gp-card group flex items-start justify-between gap-3 p-5 hover:border-brand-200">
                    <div>
                        <p class="font-semibold text-ink-900">{{ a.title }}</p>
                        <p class="mt-1 text-sm text-ink-500">{{ a.text }}</p>
                    </div>
                    <span class="text-ink-500 transition group-hover:translate-x-0.5 group-hover:text-brand-700" aria-hidden="true">→</span>
                </RouterLink>
            </div>

            <!-- Profile Data -->
            <div class="mt-6">
                <ProfileCard v-model="profile" @save="onSaveProfile" />
            </div>

            <!-- Cambiar contraseña -->
            <div class="mt-6">
                <div class="gp-card p-5">
                    <h2 class="text-base font-semibold text-slate-900">Cambiar contraseña</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Introduce tu contraseña actual y la nueva. Debe tener al menos 8 caracteres.
                    </p>
                    <form class="mt-5 space-y-4" @submit.prevent="onChangePassword">
                        <div>
                            <label class="text-sm font-medium text-slate-900">Contraseña actual</label>
                            <input v-model="passwordForm.current_password" type="password" required
                                class="gp-input mt-1"
                                placeholder="••••••••" />
                            <p v-if="passwordError" class="mt-1 text-sm text-red-600">{{ passwordError }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-900">Nueva contraseña</label>
                            <input v-model="passwordForm.password" type="password" required
                                class="gp-input mt-1"
                                placeholder="••••••••" />
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-900">Confirmar nueva contraseña</label>
                            <input v-model="passwordForm.password_confirmation" type="password" required
                                class="gp-input mt-1"
                                placeholder="••••••••" />
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="submit"
                                class="gp-btn gp-btn-primary"
                                :disabled="passwordSaving">
                                {{ passwordSaving ? "Guardando..." : "Actualizar contraseña" }}
                            </button>
                            <span v-if="passwordSuccess" class="text-sm text-brand-700">Contraseña actualizada.</span>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Borrar cuenta -->
            <div class="mt-6">
                <div class="gp-card p-5">
                    <h2 class="text-base font-semibold text-ink-900">Borrar cuenta</h2>
                    <p class="mt-1 text-sm text-ink-700">
                        Esta acción es irreversible. Se eliminarán tu cuenta, todos tus proyectos y sus datos (funcionalidades, hitos, demos…).
                    </p>
                    <form class="mt-5 space-y-4" @submit.prevent="onDeleteAccount">
                        <div>
                            <label class="text-sm font-medium text-slate-900">Tu contraseña</label>
                            <input v-model="deleteForm.password" type="password" required
                                class="gp-input mt-1"
                                placeholder="••••••••" />
                            <p v-if="deleteError" class="mt-1 text-sm text-red-600">{{ deleteError }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-900">Escribe <strong>ELIMINAR MI CUENTA</strong> para confirmar</label>
                            <input v-model="deleteForm.confirmation" type="text" required
                                class="gp-input mt-1"
                                placeholder="ELIMINAR MI CUENTA" />
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="submit"
                                class="gp-btn gp-btn-danger"
                                :disabled="deleteSaving">
                                {{ deleteSaving ? "Eliminando..." : "Eliminar mi cuenta" }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, ref, reactive } from "vue";
import { useRouter } from "vue-router";
import ProfileCard from "@/views/panel/project/ProfileCard.vue";
import StatCard from "@/views/panel/project/StatCard.vue";
import UiIcon from "@/views/components/icons/UiIcon.vue";
import { useProjectsStore } from "@/stores/projects";
import { PROJECT_STATUS } from "@/utils/mapper";
import { useAuthStore } from "@/stores/auth";
import { updateMyProfile, changeMyPassword, deleteMyAccount } from "@/services/api";

const router = useRouter();

const auth = useAuthStore();
/** Obtenemos los datos del usuario */
const profile = ref({
    name: auth.user.name,
    lastname: auth.user.lastname,
    email: auth.user.email,
    updated_at: auth.user.updated_at,
});

/** Cambio de contraseña */
const passwordForm = reactive({
    current_password: "",
    password: "",
    password_confirmation: "",
});
const passwordSaving = ref(false);
const passwordError = ref("");
const passwordSuccess = ref(false);

/** Borrar cuenta */
const deleteForm = reactive({
    password: "",
    confirmation: "",
});
const deleteSaving = ref(false);
const deleteError = ref("");

async function onChangePassword() {
    passwordError.value = "";
    passwordSuccess.value = false;
    if (passwordForm.password !== passwordForm.password_confirmation) {
        passwordError.value = "La nueva contraseña y su confirmación no coinciden.";
        return;
    }
    passwordSaving.value = true;
    try {
        await changeMyPassword({
            current_password: passwordForm.current_password,
            password: passwordForm.password,
            password_confirmation: passwordForm.password_confirmation,
        });
        passwordSuccess.value = true;
        passwordForm.current_password = "";
        passwordForm.password = "";
        passwordForm.password_confirmation = "";
    } catch (e) {
        const msg = e.response?.data?.errors
            ? Object.values(e.response.data.errors).flat().join(" ")
            : e.response?.data?.message || "Error al cambiar la contraseña.";
        passwordError.value = msg;
    } finally {
        passwordSaving.value = false;
    }
}

async function onDeleteAccount() {
    if (deleteForm.confirmation !== "ELIMINAR MI CUENTA") {
        deleteError.value = 'Debes escribir exactamente "ELIMINAR MI CUENTA" para confirmar.';
        return;
    }
    deleteError.value = "";
    deleteSaving.value = true;
    try {
        await deleteMyAccount({
            password: deleteForm.password,
            confirmation: deleteForm.confirmation,
        });
        await auth.logout();
        await router.replace({ name: "project" });
    } catch (e) {
        const msg = e.response?.data?.errors
            ? Object.values(e.response.data.errors).flat().join(" ")
            : e.response?.data?.message || "Error al eliminar la cuenta.";
        deleteError.value = msg;
    } finally {
        deleteSaving.value = false;
    }
}

/**
 * Mock temporal:
 * luego lo sustituimos por store/API del usuario
 */
const projectsStore = useProjectsStore();
onMounted(() => {
    if (!projectsStore.projects.length) projectsStore.loadProjects();
});

/** Recuento real de tus proyectos por estado. */
const stats = computed(() => {
    const counts = { total: projectsStore.projects.length };
    for (const p of projectsStore.projects) counts[p.status] = (counts[p.status] ?? 0) + 1;
    return counts;
});

const quickActions = [
    { to: "/panel/projects", title: "Ver mis proyectos", text: "Lista, estado, progreso y acceso al editor." },
    { to: "/panel/projects/create", title: "Crear proyecto", text: "Nombre, dirección, visibilidad y versión inicial." },
    { to: "/panel/instrucciones", title: "Instrucciones de uso", text: "Qué significa cada parte del panel y del editor." },
];

async function onSaveProfile(data) {
    try {
        // solo mandamos lo que se puede editar
        const payload = {
            name: data.name,
            lastname: data.lastname,
        };

        const res = await updateMyProfile(payload);

        // si tu backend devuelve { user: ... }
        const user = res.user ?? res;

        // actualiza v-model local
        profile.value = {
            ...profile.value,
            name: user.name,
            lastname: user.lastname,
            email: user.email,
            updated_at: user.updated_at,
        };

        // actualiza store auth (si lo usas globalmente)
        auth.user = user;

    } catch (e) {
        console.error("Error updating profile", e);
        // aquí puedes mostrar toast/notificación
    }
}
</script>
