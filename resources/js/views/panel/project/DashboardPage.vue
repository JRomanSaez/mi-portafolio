<template>
    <section class="min-h-screen bg-slate-50">
        <!-- Top header / hero -->
        <div class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="absolute inset-0">
                <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-indigo-200/60 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-emerald-200/60 blur-3xl"></div>
            </div>

            <div class="relative mx-auto max-w-6xl px-6 py-10">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Panel de proyectos
                        </div>

                        <h1 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                            Tu panel
                        </h1>
                        <p class="mt-2 max-w-xl text-sm text-slate-600">
                            Gestiona tus proyectos, features, milestones y demos desde un único sitio.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <RouterLink to="/panel/projects"
                            class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50">
                            Ver proyectos
                        </RouterLink>

                        <RouterLink to="/panel/projects/create"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                            <span class="text-base leading-none">+</span>
                            Nuevo proyecto
                        </RouterLink>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="mx-auto max-w-6xl px-6 py-8">
            <!-- Stats -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <StatCard title="Proyectos" :value="stats.projects" hint="Total" tone="indigo" />
                <StatCard title="En construcción" :value="stats.building" hint="building" tone="amber" />
                <StatCard title="Planificados" :value="stats.planned" hint="planned" tone="sky" />
                <StatCard title="Completados" :value="stats.done" hint="done" tone="emerald" />
            </div>

            <!-- Quick actions -->
            <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
                <RouterLink to="/panel/projects"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md">
                    <div class="absolute -right-10 -top-10 h-24 w-24 rounded-full bg-indigo-100 blur-2xl"></div>

                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Ver mis proyectos</p>
                            <p class="mt-1 text-sm text-slate-600">
                                Lista, estado, progreso y acceso al editor.
                            </p>
                            <div
                                class="mt-4 inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                                Gestión
                            </div>
                        </div>
                        <span
                            class="text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-slate-600">→</span>
                    </div>
                </RouterLink>

                <RouterLink to="/panel/projects/create"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md">
                    <div class="absolute -right-10 -top-10 h-24 w-24 rounded-full bg-emerald-100 blur-2xl"></div>

                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Crear proyecto</p>
                            <p class="mt-1 text-sm text-slate-600">
                                Nombre, slug, visibilidad y versión inicial.
                            </p>
                            <div
                                class="mt-4 inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Nuevo
                            </div>
                        </div>
                        <span
                            class="text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-slate-600">→</span>
                    </div>
                </RouterLink>

                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="absolute -right-10 -top-10 h-24 w-24 rounded-full bg-amber-100 blur-2xl"></div>

                    <div class="relative">
                        <p class="text-sm font-semibold text-slate-900">Siguiente paso</p>
                        <p class="mt-1 text-sm text-slate-600">
                            En breve: actividad reciente, borradores y notificaciones del editor.
                        </p>

                        <div
                            class="mt-4 inline-flex items-center gap-2 rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            Coming soon
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Data -->
            <div class="mt-6">
                <ProfileCard v-model="profile" @save="onSaveProfile" />
            </div>

        </div>
    </section>
</template>

<script setup>
import { computed, ref } from "vue";
import ProfileCard from "@/views/panel/project/ProfileCard.vue";
import { useAuthStore } from "@/stores/auth";
import { updateMyProfile } from "@/services/api";

const auth = useAuthStore();
/** Obtenemos los datos del usuario */
const profile = ref({
    name: auth.user.name,
    lastname: auth.user.lastname,
    email: auth.user.email,
    updated_at: auth.user.updated_at,
});

/**
 * Mock temporal:
 * luego lo sustituimos por store/API del usuario
 */
const projects = [
    { status: "building" },
    { status: "done" },
    { status: "planned" },
    { status: "building" },
];

const stats = computed(() => ({
    projects: projects.length,
    building: projects.filter((p) => p.status === "building").length,
    planned: projects.filter((p) => p.status === "planned").length,
    done: projects.filter((p) => p.status === "done").length,
}));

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

/**
 * Componente local (para no crear archivo aún)
 */
const StatCard = {
    props: {
        title: String,
        value: [String, Number],
        hint: String,
        tone: { type: String, default: "indigo" },
    },
    computed: {
        toneClasses() {
            const map = {
                indigo: "from-indigo-500/10 to-indigo-500/0 text-indigo-700 ring-indigo-200",
                emerald: "from-emerald-500/10 to-emerald-500/0 text-emerald-700 ring-emerald-200",
                amber: "from-amber-500/10 to-amber-500/0 text-amber-700 ring-amber-200",
                sky: "from-sky-500/10 to-sky-500/0 text-sky-700 ring-sky-200",
            };
            return map[this.tone] ?? map.indigo;
        },
        dotClasses() {
            const map = {
                indigo: "bg-indigo-500",
                emerald: "bg-emerald-500",
                amber: "bg-amber-500",
                sky: "bg-sky-500",
            };
            return map[this.tone] ?? map.indigo;
        },
    },
    template: `
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">{{ title }}</p>
        <span
          class="inline-flex items-center gap-2 rounded-full bg-gradient-to-b px-3 py-1 text-xs font-semibold ring-1"
          :class="toneClasses"
        >
          <span class="h-2 w-2 rounded-full" :class="dotClasses"></span>
          {{ hint }}
        </span>
      </div>
      <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ value }}</p>
    </div>
  `,
};
</script>
