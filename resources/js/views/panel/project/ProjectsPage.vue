<script setup>
import { computed, onMounted, ref } from 'vue'
import { useProjectsStore } from '@/stores/projects'
import { useNotifyStore } from '@/stores/notify'
import { PROJECT_STATUS, VISIBILITY, labelOf, badgeOf, versionLabel, initialsOf } from '@/utils/mapper'
import UiIcon from '@/views/components/icons/UiIcon.vue'

const store = useProjectsStore()
const notify = useNotifyStore()

const search = ref('')
const statusFilter = ref('all')
const statusOptions = [{ value: 'all', label: 'Todos' }, ...Object.entries(PROJECT_STATUS).map(([value, cfg]) => ({ value, label: cfg.label }))]

onMounted(async () => {
    if (!store.projects.length) {
        await store.loadProjects()
    }
})

const projects = computed(() => store.projects)

const visibleProjects = computed(() => {
    const q = search.value.trim().toLowerCase()
    return projects.value.filter((p) =>
        (statusFilter.value === 'all' || p.status === statusFilter.value)
        && (!q || `${p.name} ${p.tagline ?? ''} ${p.slug}`.toLowerCase().includes(q))
    )
})

const confirmDelete = async (project) => {
    if (!confirm(`¿Seguro que quieres eliminar el proyecto «${project.name}»? No se puede deshacer.`)) return
    try {
        await store.removeProject(project.slug)
        notify.success('Proyecto eliminado correctamente')
    } catch {
        notify.failed('No se pudo eliminar el proyecto')
    }
}
</script>

<template>
    <div class="mx-auto max-w-6xl px-6 py-10">
        <!-- Cabecera -->
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-ink-900">Mis proyectos</h1>
                <p class="mt-2 text-ink-500">Tus proyectos con su estado, visibilidad y progreso.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <router-link :to="{ name: 'panel.dashboard' }" class="gp-btn gp-btn-secondary">
                    <UiIcon name="back" /> Volver al panel
                </router-link>
                <router-link :to="{ name: 'panel.projects.create' }" class="gp-btn gp-btn-primary">
                    <UiIcon name="plus" /> Nuevo proyecto
                </router-link>
            </div>
        </header>

        <!-- Buscar y filtrar -->
        <div v-if="projects.length" class="mt-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <label class="relative w-full md:max-w-sm">
                <span class="sr-only">Buscar proyectos</span>
                <UiIcon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" />
                <input v-model="search" type="search" class="gp-input pl-9" placeholder="Buscar por nombre o descripción" />
            </label>
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar por estado">
                <button v-for="opt in statusOptions" :key="opt.value" type="button"
                    class="gp-btn gp-btn--sm gp-btn-secondary" :aria-pressed="statusFilter === opt.value"
                    @click="statusFilter = opt.value">
                    {{ opt.label }}
                </button>
            </div>
        </div>

        <p v-if="projects.length" class="mt-6 text-sm text-ink-500">
            <span class="font-semibold text-ink-900">{{ visibleProjects.length }}</span>
            de {{ projects.length }} {{ projects.length === 1 ? 'proyecto' : 'proyectos' }}
        </p>

        <!-- Proyectos -->
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <article v-for="p in visibleProjects" :key="p.id" class="gp-card flex flex-col p-5">
                <div class="flex items-start gap-3">
                    <div class="gp-avatar">
                        <img v-if="p.project_image" :src="p.project_image" alt="" class="h-full w-full object-cover" />
                        <span v-else>{{ initialsOf(p.name) }}</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-lg font-bold text-ink-900 break-words">{{ p.name }}</h2>
                        <p v-if="p.tagline" class="mt-1 text-sm text-ink-500 break-words">{{ p.tagline }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="gp-pill" :class="badgeOf(PROJECT_STATUS, p.status)">{{ labelOf(PROJECT_STATUS, p.status) }}</span>
                            <span class="gp-pill" :class="badgeOf(VISIBILITY, p.visibility)">{{ labelOf(VISIBILITY, p.visibility) }}</span>
                            <span v-if="p.version" class="gp-pill">{{ versionLabel(p.version) }}</span>
                        </div>
                    </div>
                </div>

                <p v-if="p.description" class="mt-4 line-clamp-3 text-sm text-ink-700">{{ p.description }}</p>

                <div class="mt-5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-ink-700">Progreso</span>
                        <span class="font-semibold text-ink-900">{{ p.progress ?? 0 }} %</span>
                    </div>
                    <progress class="gp-progress mt-2" max="100" :value="p.progress ?? 0">{{ p.progress ?? 0 }} %</progress>
                </div>

                <footer class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 pt-4">
                    <span class="inline-flex items-center gap-1 text-sm text-ink-500">
                        <UiIcon name="eye" class="h-4 w-4" />
                        <span class="font-medium text-ink-700">{{ p.views_count ?? 0 }}</span>
                        {{ (p.views_count ?? 0) === 1 ? 'visita' : 'visitas' }}
                    </span>
                    <div class="flex flex-wrap gap-2">
                        <router-link :to="{ name: 'projects.show', params: { slug: p.slug } }" class="gp-btn gp-btn--sm gp-btn-secondary">
                            <UiIcon name="eye" /> Ver
                        </router-link>
                        <router-link :to="{ name: 'panel.projects.edit', params: { slug: p.slug } }" class="gp-btn gp-btn--sm gp-btn-primary">
                            <UiIcon name="edit" /> Editar
                        </router-link>
                        <button type="button" class="gp-btn gp-btn--sm gp-btn-danger" @click="confirmDelete(p)">
                            <UiIcon name="trash" /> Eliminar
                        </button>
                    </div>
                </footer>
            </article>
        </div>

        <p v-if="projects.length && !visibleProjects.length" class="mt-6 text-ink-500">
            Ningún proyecto coincide con la búsqueda.
        </p>

        <!-- Sin proyectos -->
        <div v-if="!projects.length" class="gp-card mt-8 border-dashed p-10 text-center">
            <p class="font-semibold text-ink-900">Todavía no tienes proyectos</p>
            <p class="mt-2 text-ink-500">Crea el primero para contar sus funcionalidades, hitos y demos.</p>
            <router-link :to="{ name: 'panel.projects.create' }" class="gp-btn gp-btn-primary mt-5">
                <UiIcon name="plus" /> Nuevo proyecto
            </router-link>
        </div>
    </div>
</template>
