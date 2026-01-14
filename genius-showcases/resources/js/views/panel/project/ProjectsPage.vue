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
                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-900 shadow-sm hover:bg-slate-50">
                            Volver al panel
                        </button>

                        <button type="button"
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
                            Building
                        </button>
                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Planned
                        </button>
                        <button type="button"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Done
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
                                        :class="statusBadgeClass(p.status)">
                                        <span class="h-2 w-2 rounded-full" :class="statusDotClass(p.status)"></span>
                                        {{ statusLabel(p.status) }}
                                    </span>

                                    <!-- Visibility -->
                                    <span
                                        class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                                        {{ p.visibility === 'public' ? 'Público' : 'Privado' }}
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
                            <button type="button"
                                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Ver
                            </button>
                            <button type="button"
                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-medium text-white hover:bg-slate-800">
                                Abrir editor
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

                            <span class="inline-flex items-center gap-2">
                                Contributors:
                                <span class="font-medium text-slate-700">
                                    {{ p.contributors.join(', ') }}
                                </span>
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
                <button type="button"
                    class="mt-5 rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    + Nuevo proyecto
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
/**
 * Vista estática: datos hardcodeados basados en tu mock.
 * Puedes meter más proyectos duplicando objetos en el array.
 */
const projects = [
    {
        id: 1,
        slug: "genius-order",
        name: "Genius Order",
        tagline: "Ecommerce construido como producto en evolución",
        description:
            "Genius Order es una plataforma de ecommerce pensada para construir un flujo de compra sólido, operable y escalable desde el primer momento.\n\nEl objetivo no es solo vender, sino ofrecer una base técnica clara que permita crecer en funcionalidades, integraciones y control operativo.",
        status: "building",
        progress: 38,
        project_image: "images/genius-order.png",
        version: "0.3.0",
        visibility: "public",
        contributors: ["juan@genius.dev"],
        created_at: "2026-01-12T19:09:20.000000Z",
        updated_at: "2026-01-12T19:09:20.000000Z",
    },
];

// Helpers de UI (status)
function statusLabel(status) {
    switch (status) {
        case "done":
            return "Completado";
        case "planned":
            return "Planificado";
        case "building":
        default:
            return "En construcción";
    }
}

function statusBadgeClass(status) {
    switch (status) {
        case "done":
            return "border-emerald-200 bg-emerald-50 text-emerald-800";
        case "planned":
            return "border-amber-200 bg-amber-50 text-amber-900";
        case "building":
        default:
            return "border-indigo-200 bg-indigo-50 text-indigo-900";
    }
}

function statusDotClass(status) {
    switch (status) {
        case "done":
            return "bg-emerald-500";
        case "planned":
            return "bg-amber-500";
        case "building":
        default:
            return "bg-indigo-500";
    }
}
</script>
