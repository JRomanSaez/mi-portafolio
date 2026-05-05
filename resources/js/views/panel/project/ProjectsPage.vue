<script setup>
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useProjectsStore } from '@/stores/projects'
import { PROJECT_STATUS, VISIBILITY, labelOf, badgeOf } from '@/utils/mapper'
import { useNotifyStore } from '@/stores/notify'
import { useProjectQuotaGate } from '@/utils/projectQuotaGate'
import ProjectQuotaModal from '@/views/panel/project/components/project-editor/ProjectQuotaModal.vue'


const store = useProjectsStore()
const notify = useNotifyStore()
const router = useRouter()
const {
    showQuotaModal,
    quotaLoading,
    quotaInfo,
    quotaPacks,
    ensureCreateProjectAllowed,
} = useProjectQuotaGate()

onMounted(async () => {
    if (!store.projects.length) {
        await store.loadProjects()
    }
})

const projects = computed(() => store.projects)

const confirmDelete = async (project) => {
    const ok = confirm(`¿Seguro que quieres eliminar el proyecto "${project.name}"?`)
    if (!ok) return
    try {
        await store.removeProject(project.slug)
        notify.success('Proyecto eliminado correctamente')
    } catch (e) {
        notify.failed('No se pudo eliminar el proyecto')
    }
}

async function goToCreateProject() {
    const allowed = await ensureCreateProjectAllowed()
    if (allowed) {
        await router.push({ name: 'panel.projects.create' })
    }
}

</script>
<template>
    <div class="min-h-screen bg-slate-50">
        <!-- Top header / hero -->
        <div class="bg-gradient-to-r from-emerald-50 via-white to-indigo-50">
            <div class="mx-auto max-w-6xl px-6 py-10">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-3 py-1 text-xs font-medium text-white">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Proyectos
                        </div>

                        <h1 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                            Ver proyectos
                        </h1>
                        <p class="mt-2 max-w-2xl text-sm text-slate-600">
                            Lista de proyectos disponibles, su estado, visibilidad y progreso.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <router-link :to="{ name: 'panel.dashboard' }"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-900 shadow-sm hover:bg-slate-50">
                            Volver al panel
                        </router-link>

                        <button type="button" @click="goToCreateProject"
                            class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-800">
                            + Nuevo proyecto
                        </button>
                    </div>
                </div>

                <!-- Filters row (estático) -->
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative w-full sm:max-w-md">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            🔎
                        </span>
                        <input type="text" disabled
                            class="w-full rounded-xl border border-slate-200 bg-slate-100 px-9 py-2 text-sm text-slate-700 outline-none disabled:opacity-100"
                            placeholder="Buscar proyectos (próximamente)" />
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-xs font-medium text-slate-500">Filtrar:</span>

                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Todos
                        </button>
                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            {{ labelOf(PROJECT_STATUS, 'building') }}
                        </button>
                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            {{ labelOf(PROJECT_STATUS, 'planned') }}
                        </button>
                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            {{ labelOf(PROJECT_STATUS, 'done') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-600">
                    <span class="font-semibold text-slate-900">{{ projects.length }}</span>
                    proyecto(s)
                </p>

                <div class="hidden items-center gap-2 sm:flex">
                    <span class="text-xs text-slate-500">Orden:</span>
                    <button type="button"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Recientes
                    </button>
                </div>
            </div>

            <!-- Projects grid -->
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <article v-for="p in projects" :key="p.id"
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="h-11 w-11 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                <!-- Si tienes imagen local, úsala; si no, se ve el placeholder -->
                                <img v-if="p.project_image" :src="p.project_image" alt=""
                                    class="h-full w-full object-cover" />
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">
                                    {{ p.name }}
                                </h2>
                                <p class="mt-1 text-sm text-slate-600">
                                    {{ p.tagline }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <!-- Status badge -->
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-medium"
                                        :class="badgeOf(PROJECT_STATUS, p.status)">
                                        <span class="h-2 w-2 rounded-full"
                                            :class="badgeOf(PROJECT_STATUS, p.status)"></span>
                                        {{ labelOf(PROJECT_STATUS, p.status) }}
                                    </span>

                                    <!-- Visibility -->
                                    <span
                                        class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                                        {{ labelOf(VISIBILITY, p.visibility) }}
                                    </span>

                                    <!-- Version -->
                                    <span
                                        class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700">
                                        v{{ p.version }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions (estático) -->
                        <div class="flex items-center gap-2">
                            <router-link :to="{ name: 'projects.show', params: { slug: p.slug } }"
                                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Ver
                            </router-link>
                            <router-link :to="{ name: 'panel.projects.edit', params: { slug: p.slug } }"
                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-medium text-white hover:bg-slate-800">
                                Abrir editor
                            </router-link>
                            <button
                                type="button"
                                @click="confirmDelete(p)"
                                class="group inline-flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-[0] text-rose-500 shadow-sm transition-all duration-200 hover:border-rose-200 hover:bg-rose-100 hover:text-rose-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-rose-300 focus:ring-offset-2"
                                title="Eliminar proyecto"
                                aria-label="Eliminar proyecto"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.681.107 1.02.166m-1.02-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.84 5.79m14.28 0a48.05 48.05 0 00-3.478-.397m-12 .562c.34-.059.679-.114 1.02-.165m0 0a48.11 48.11 0 013.477-.397m7.5 0v-.92a1.125 1.125 0 00-1.125-1.125h-4.5A1.125 1.125 0 007.5 3.75v.92m7.5 0c-2.026-.062-4.052-.062-6.078 0" />
                                </svg>
                            </button>
                        </div>

                    </div>

                    <!-- Description preview -->
                    <p class="mt-4 line-clamp-3 text-sm text-slate-600">
                        {{ p.description }}
                    </p>

                    <!-- Progress -->
                    <div class="mt-5">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-medium text-slate-700">Progreso</p>
                            <p class="text-xs font-semibold text-slate-900">{{ p.progress }}%</p>
                        </div>

                        <div class="mt-2 h-2 w-full rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-slate-900" :style="{ width: `${p.progress}%` }"></div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                            <span>Slug: <span class="font-medium text-slate-700">{{ p.slug }}</span></span>
                            <span class="inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <span class="font-medium text-slate-700">{{ p.views_count ?? 0 }}</span> visitas
                            </span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Empty state (si no hubiese proyectos) -->
            <div v-if="projects.length === 0"
                class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="text-sm font-medium text-slate-900">No hay proyectos todavía</p>
                <p class="mt-2 text-sm text-slate-600">
                    Crea tu primer proyecto para empezar a definir features, milestones y demos.
                </p>
                <div class="mt-5">
                    <button type="button" @click="goToCreateProject"
                        class="mt-3 rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-800">
                        + Nuevo proyecto
                    </button>
                </div>
            </div>
        </div>

        <ProjectQuotaModal
            v-model="showQuotaModal"
            :quota="quotaInfo"
            :packs="quotaPacks"
            :loading="quotaLoading"
        />
    </div>
</template>
