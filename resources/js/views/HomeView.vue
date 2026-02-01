<template>
    <main>
        <!-- HERO (colorido) -->
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950"></div>
            <div class="absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-emerald-400/20 blur-3xl">
            </div>
            <div class="absolute top-20 right-10 h-72 w-72 rounded-full bg-indigo-400/20 blur-3xl"></div>
            <div class="absolute bottom-10 left-10 h-72 w-72 rounded-full bg-rose-400/20 blur-3xl"></div>

            <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white ring-1 ring-white/15">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Plataforma de proyectos · Tu escaparate público
                        </div>

                        <h1 class="mt-5 text-4xl font-semibold tracking-tight text-white sm:text-5xl">
                            Sube tus proyectos, ordénalos y compártelos con una página lista para impresionar.
                        </h1>

                        <p class="mt-4 text-base text-slate-200 sm:text-lg">
                            Crea proyectos con estructura: overview, hitos, demos, stack e infraestructura.
                            Publica cuando esté listo y comparte tu URL en entrevistas, LinkedIn o con clientes.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <router-link to="/panel/projects/create"
                                class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-medium text-slate-900 hover:bg-slate-100">
                                Empezar ahora
                            </router-link>

                            <router-link to="/panel/projects"
                                class="inline-flex items-center justify-center rounded-xl bg-white/10 px-5 py-3 text-sm font-medium text-white ring-1 ring-white/15 hover:bg-white/15">
                                Ir al panel
                            </router-link>
                        </div>

                        <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                                <p class="text-sm font-semibold text-white">Página pública</p>
                                <p class="mt-1 text-xs text-slate-200">URL compartible</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                                <p class="text-sm font-semibold text-white">Editor guiado</p>
                                <p class="mt-1 text-xs text-slate-200">Secciones claras</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                                <p class="text-sm font-semibold text-white">Visibilidad</p>
                                <p class="mt-1 text-xs text-slate-200">Público / privado</p>
                            </div>
                        </div>
                    </div>

                    <!-- “Mock” de tarjeta -->
                    <div class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
                        <div class="rounded-2xl bg-white p-6">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm font-semibold text-slate-900">Vista pública del proyecto</p>
                                <span
                                    class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">
                                    Publicado
                                </span>
                            </div>

                            <p class="mt-4 text-xl font-semibold tracking-tight text-slate-900">
                                Nombre del proyecto
                            </p>
                            <p class="mt-2 text-sm text-slate-600">
                                Qué hace, para quién y cuál es el resultado. Con enlaces y demos para verlo rápido.
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <span
                                    class="rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">Vue</span>
                                <span
                                    class="rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">Laravel</span>
                                <span
                                    class="rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">API</span>
                                <span
                                    class="rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">Docker</span>
                            </div>

                            <div class="mt-5 rounded-2xl bg-slate-50 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-medium text-slate-700">Progreso</p>
                                    <p class="text-xs font-semibold text-slate-900">75%</p>
                                </div>
                                <div class="mt-2 h-2 w-full rounded-full bg-slate-200">
                                    <div class="h-2 w-3/4 rounded-full bg-slate-900"></div>
                                </div>
                            </div>

                            <div class="mt-5 flex gap-3">
                                <span
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700">
                                    Ver demo
                                </span>
                                <span
                                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-xs font-medium text-white">
                                    Abrir proyecto
                                </span>
                            </div>
                        </div>

                        <p class="mt-4 text-xs text-slate-200">
                            *Ejemplo de presentación. Tu proyecto se verá con este estilo limpio y profesional.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: BENEFICIOS (blanco) -->
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-semibold tracking-tight text-slate-900">
                    Una plantilla que explica tu trabajo en minutos
                </h2>
                <p class="mt-3 text-sm text-slate-600">
                    Estructura pensada para que recruiters y clientes entiendan el valor sin perderse:
                    qué hiciste, cómo lo hiciste y dónde verlo funcionando.
                </p>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="inline-flex rounded-xl bg-emerald-50 p-3 ring-1 ring-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Presentación profesional</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Portadas, tags, estado, progreso y secciones claras para vender mejor tu proyecto.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="inline-flex rounded-xl bg-indigo-50 p-3 ring-1 ring-indigo-200">
                        <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Comparte con una URL</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Envía tu proyecto en entrevistas, propuestas o redes. Un link, todo el contexto.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="inline-flex rounded-xl bg-rose-50 p-3 ring-1 ring-rose-200">
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Editor guiado</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Overview, hitos, logs, demos e infraestructura. Todo ordenado y fácil de mantener.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="inline-flex rounded-xl bg-amber-50 p-3 ring-1 ring-amber-200">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Público / Privado</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Prepara en privado, publica cuando esté listo. Tú decides qué mostrar.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="inline-flex rounded-xl bg-sky-50 p-3 ring-1 ring-sky-200">
                        <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Demos y recursos</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Añade repos, enlaces, vídeos y capturas. Lo importante, accesible.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="inline-flex rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200">
                        <span class="h-2 w-2 rounded-full bg-slate-900"></span>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Arquitectura visible</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Muestra infraestructura y decisiones: ideal para perfiles técnicos y equipos.
                    </p>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: MÉTRICAS (suave) -->
        <section class="bg-slate-50">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid gap-6 rounded-3xl border border-slate-200 bg-white p-8 sm:grid-cols-3 sm:p-10">
                    <div>
                        <p class="text-3xl font-semibold tracking-tight text-slate-900">+1</p>
                        <p class="mt-1 text-sm text-slate-600">URL pública por proyecto</p>
                    </div>
                    <div>
                        <p class="text-3xl font-semibold tracking-tight text-slate-900">3 min</p>
                        <p class="mt-1 text-sm text-slate-600">para entender tu trabajo</p>
                    </div>
                    <div>
                        <p class="text-3xl font-semibold tracking-tight text-slate-900">100%</p>
                        <p class="mt-1 text-sm text-slate-600">foco en claridad y presentación</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: CÓMO FUNCIONA (blanco) -->
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-semibold tracking-tight text-slate-900">
                    Publica en tres pasos
                </h2>
                <p class="mt-3 text-sm text-slate-600">
                    Una experiencia simple y parecida a un “constructor” de páginas: crea, completa y comparte.
                </p>
            </div>

            <div class="mt-8 grid gap-4 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-sm font-semibold text-white">1</span>
                        <h3 class="text-sm font-semibold text-slate-900">Crea el proyecto</h3>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">
                        Añade nombre, descripción y visibilidad. Lo mínimo para empezar.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-sm font-semibold text-white">2</span>
                        <h3 class="text-sm font-semibold text-slate-900">Completa con estructura</h3>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">
                        Rellena secciones: overview, hitos, demos y documentación.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-sm font-semibold text-white">3</span>
                        <h3 class="text-sm font-semibold text-slate-900">Publica y comparte</h3>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">
                        Hazlo público y comparte la URL cuando quieras. Sin complicaciones.
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap gap-3">
                <router-link to="/panel/projects/create"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-medium text-white hover:bg-slate-800">
                    Crear proyecto
                </router-link>
                <router-link to="/panel/projects"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-medium text-slate-900 hover:bg-slate-50">
                    Ver mi panel
                </router-link>
            </div>
        </section>

        <!-- SECCIÓN: TESTIMONIOS (oscura, tipo WordPress) -->
        <section class="bg-slate-900">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <h2 class="text-3xl font-semibold tracking-tight text-white">
                            Hecho para destacar tu trabajo
                        </h2>
                        <p class="mt-3 text-sm text-slate-200">
                            Una plantilla clara, moderna y lista para compartir. Perfecta para portfolio técnico o
                            creativo.
                        </p>
                    </div>
                </div>

                <div class="mt-8 grid gap-4 lg:grid-cols-3">
                    <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15">
                        <p class="text-sm text-slate-200">
                            “Ahora envío un link y en 1 minuto entienden el proyecto. Mucho más profesional.”
                        </p>
                        <p class="mt-4 text-xs font-semibold text-white">— Antonio Pérez</p>
                    </div>

                    <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15">
                        <p class="text-sm text-slate-200">
                            “Me gusta que tenga secciones para demo y arquitectura. Es justo lo que pedían en
                            entrevistas.”
                        </p>
                        <p class="mt-4 text-xs font-semibold text-white">— Carla García</p>
                    </div>

                    <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15">
                        <p class="text-sm text-slate-200">
                            “La visibilidad privado/público me permite prepararlo con calma y publicarlo cuando está
                            listo.”
                        </p>
                        <p class="mt-4 text-xs font-semibold text-white">— Luis Rodríguez</p>
                    </div>
                </div>

                <div class="mt-10">
                    <router-link to="/panel/projects/create"
                        class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-medium text-slate-900 hover:bg-slate-100">
                        Empezar gratis
                    </router-link>
                </div>
            </div>
        </section>

        <!-- FAQ (blanco) -->
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-semibold tracking-tight text-slate-900">FAQ</h2>

            <div class="mt-8 grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="text-sm font-semibold text-slate-900">¿Puedo tener proyectos privados?</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Sí. Puedes preparar en privado y publicar cuando lo decidas.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="text-sm font-semibold text-slate-900">¿Puedo añadir demos, repos y capturas?</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Sí. La idea es que tu proyecto tenga contexto real y sea fácil de evaluar.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="text-sm font-semibold text-slate-900">¿Necesito programar una web para mi portfolio?</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        No. Aquí solo completas tu contenido y obtienes una página pública profesional.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="text-sm font-semibold text-slate-900">¿Cómo comparto un proyecto?</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Cuando lo publiques, tendrás una URL por proyecto basada en su slug.
                    </p>
                </div>
            </div>
        </section>
    </main>
</template>
