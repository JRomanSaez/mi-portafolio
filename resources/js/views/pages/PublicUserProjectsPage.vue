<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute, RouterLink } from "vue-router";
import { usePublicProjectsStore } from "@/stores/publicProjects";
import { versionLabel } from "@/utils/mapper";
import ProjectMetaBadges from "@/views/components/ProjectMetaBadges.vue";

const route = useRoute();
const store = usePublicProjectsStore();

const initialized = ref(false);

onMounted(async () => {
  try {
    await store.load(route.params.username);
  } finally {
    initialized.value = true;
  }
});

const user = computed(() => store.user);

// importante: evita que la página se quede “sin estados” si store.projects viene undefined/null
const safeProjects = computed(() => Array.isArray(store.projects) ? store.projects : []);
const projects = safeProjects;

const userNotFound = computed(() => initialized.value && !store.loading && !store.user);
</script>

<template>
  <div>
    <!-- Hero / header -->
    <div>
      <div class="mx-auto max-w-6xl px-6 py-10">
        <div class="flex items-start justify-between gap-6">
          <div class="min-w-0">
            <p class="text-sm font-semibold text-brand-700">Portafolio público</p>

            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-ink-900 break-words">
              <template v-if="initialized && !userNotFound">
                Proyectos de
                <span class="text-slate-700">{{ user?.name || route.params.username }}</span>
              </template>

              <template v-else-if="initialized && userNotFound">
                Perfil no disponible
              </template>

              <template v-else>
                Proyectos de
                <span class="text-slate-700">{{ route.params.username }}</span>
              </template>
            </h1>

            <p class="mt-2 max-w-2xl text-sm text-slate-600">
              Proyectos publicados públicamente. Puedes abrir cada proyecto para ver sus detalles.
            </p>
          </div>
        </div>

        <!-- User card -->
        <div
          v-if="initialized && !userNotFound"
          class="gp-card mt-8 p-5"
        >
          <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
              <div
                class="h-12 w-12 rounded-2xl border border-slate-200 bg-slate-100 flex items-center justify-center text-slate-500">
                <span class="text-sm font-semibold">
                  {{ (user?.name || route.params.username).slice(0, 1).toUpperCase() }}
                </span>
              </div>

              <div class="min-w-0">
                <p class="text-sm font-medium text-slate-900 truncate">
                  {{ user?.name || route.params.username }}
                </p>
                <p class="text-xs text-slate-500 truncate">@{{ user?.username || route.params.username }}</p>
              </div>
            </div>

            <div class="text-right">
              <p class="text-xs text-slate-500">Proyectos públicos</p>
              <p class="text-sm font-semibold text-slate-900">
                {{ store.loading ? "—" : projects.length }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="mx-auto max-w-6xl px-6 py-10">
      <!-- Loading state -->
      <div v-if="!initialized || store.loading" class="grid gap-4 md:grid-cols-2">
        <div v-for="i in 6" :key="i" class="gp-card p-5">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3 w-full">
              <div class="h-11 w-11 rounded-xl bg-slate-100 animate-pulse"></div>
              <div class="w-full">
                <div class="h-4 w-48 bg-slate-100 rounded animate-pulse"></div>
                <div class="mt-2 h-3 w-72 bg-slate-100 rounded animate-pulse"></div>
                <div class="mt-4 flex gap-2">
                  <div class="h-6 w-24 bg-slate-100 rounded-full animate-pulse"></div>
                  <div class="h-6 w-20 bg-slate-100 rounded-full animate-pulse"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-5">
            <div class="flex items-center justify-between">
              <div class="h-3 w-20 bg-slate-100 rounded animate-pulse"></div>
              <div class="h-3 w-10 bg-slate-100 rounded animate-pulse"></div>
            </div>
            <div class="mt-2 h-2 w-full rounded-full bg-slate-100 animate-pulse"></div>
          </div>
        </div>
      </div>

      <!-- User not found -->
      <div
        v-else-if="userNotFound"
        class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center"
      >
        <p class="text-sm font-medium text-slate-900">No existe un perfil público para este usuario</p>
        <p class="mt-2 text-sm text-slate-600">
          El usuario <strong>@{{ route.params.username }}</strong> no existe o no tiene un perfil público.
        </p>

        <RouterLink
          :to="{ name: 'project' }"
          class="gp-btn gp-btn-primary mt-5"
        >
          Ir al inicio
        </RouterLink>
      </div>

      <!-- Empty state -->
      <div
        v-else-if="projects.length === 0"
        class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center"
      >
        <p class="text-sm font-medium text-slate-900">No hay proyectos públicos todavía</p>
        <p class="mt-2 text-sm text-slate-600">
          Este usuario aún no ha publicado proyectos. Vuelve más tarde.
        </p>

        <RouterLink
          :to="{ name: 'project' }"
          class="gp-btn gp-btn-primary mt-5"
        >
          Ir al inicio
        </RouterLink>
      </div>

      <!-- Projects grid -->
      <div v-else>
        <div class="flex items-center justify-between">
          <p class="text-sm text-slate-600">
            <span class="font-semibold text-slate-900">{{ projects.length }}</span> proyecto(s)
          </p>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
          <article
            v-for="p in projects"
            :key="p.slug"
            class="gp-card p-5 hover:shadow-md transition-shadow"
          >
            <div class="flex items-start justify-between gap-4">
              <div class="flex items-start gap-3 min-w-0">
                <div class="h-11 w-11 overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shrink-0">
                  <img v-if="p.project_image" :src="p.project_image" alt="" class="h-full w-full object-cover" />
                </div>

                <div class="min-w-0">
                  <h2 class="text-base font-semibold text-slate-900 truncate">
                    {{ p.name }}
                  </h2>

                  <p v-if="p.tagline" class="mt-1 text-sm text-slate-600 line-clamp-2">
                    {{ p.tagline }}
                  </p>

                  <div class="mt-3 flex flex-wrap items-center gap-2">
                    <ProjectMetaBadges :status="p.status" :visibility="p.visibility" />
                    <span v-if="p.version" class="gp-pill">{{ versionLabel(p.version) }}</span>
                  </div>
                </div>
              </div>

              <RouterLink
                class="gp-btn gp-btn--sm gp-btn-secondary shrink-0"
                :to="{ name: 'projects.show', params: { slug: p.slug } }"
              >
                Ver
              </RouterLink>
            </div>

            <!-- Description -->
            <p v-if="p.description" class="mt-4 line-clamp-3 text-sm text-slate-600">
              {{ p.description }}
            </p>

            <!-- Progress -->
            <div class="mt-5">
              <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-slate-700">Progreso</p>
                <p class="text-xs font-semibold text-slate-900">{{ p.progress ?? 0 }}%</p>
              </div>

              <div class="mt-2 h-2 w-full rounded-full bg-slate-100">
                <div class="h-2 rounded-full bg-brand-800" :style="{ width: `${p.progress ?? 0}%` }"></div>
              </div>

              <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                <span>Slug: <span class="font-medium text-slate-700">{{ p.slug }}</span></span>
              </div>
            </div>
          </article>
        </div>
      </div>

      <!-- Fallback: nunca debería ocurrir, pero evita pantalla en blanco -->
      <div
        v-if="initialized && !store.loading && !userNotFound && projects === undefined"
        class="gp-card mt-6 p-6 text-sm text-slate-700"
      >
        No se ha podido cargar el contenido correctamente. Revisa que <code>store.projects</code> sea un array.
      </div>
    </div>
  </div>
</template>
