<template>
    <section class="min-h-screen bg-slate-50">
        <div class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="absolute inset-0">
                <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-indigo-200/60 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-4xl px-6 py-10">
                <RouterLink to="/panel"
                    class="inline-flex items-center gap-1 text-sm font-medium text-slate-600 hover:text-slate-900">
                    ← Volver al panel
                </RouterLink>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                    Instrucciones de uso
                </h1>
                <p class="mt-2 text-slate-600">
                    Qué puedes modificar y qué significa cada parte del panel y del editor de proyectos.
                </p>
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-6 py-10">
            <div class="space-y-12">
                <!-- Panel general -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Tu panel</h2>
                    <p class="mt-2 text-slate-600">
                        Desde el panel accedes a tus proyectos, tu perfil y la configuración de cuenta. Las tarjetas de estadísticas muestran cuántos proyectos tienes y en qué estado (en construcción, planificados, completados).
                    </p>
                    <ul class="mt-4 list-inside list-disc space-y-1 text-sm text-slate-700">
                        <li><strong>Ver proyectos</strong>: lista de todos tus proyectos con acceso al editor.</li>
                        <li><strong>Nuevo proyecto</strong>: crea un proyecto desde cero (nombre, slug, visibilidad).</li>
                        <li><strong>Tu perfil</strong>: nombre, apellidos y email (el email no se puede cambiar aquí).</li>
                        <li><strong>Cambiar contraseña</strong>: contraseña actual + nueva + confirmación.</li>
                        <li><strong>Borrar cuenta</strong>: elimina tu cuenta y todos tus proyectos (irreversible).</li>
                    </ul>
                </article>

                <!-- Proyectos -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Proyectos</h2>
                    <p class="mt-2 text-slate-600">
                        Cada proyecto es un “showcase”: una ficha pública con overview, features, diagrama de infraestructura, demos y logs. Puedes crear, editar y eliminar proyectos.
                    </p>
                    <h3 class="mt-4 text-base font-semibold text-slate-800">Crear / editar proyecto</h3>
                    <p class="mt-1 text-slate-600">
                        Al crear o editar verás varias pestañas. Guarda los cambios con el botón <strong>Guardar cambios</strong> (solo hay uno por página).
                    </p>
                </article>

                <!-- Overview -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Pestaña Overview</h2>
                    <p class="mt-2 text-slate-600">
                        Datos generales del proyecto que se muestran en la vista pública.
                    </p>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="font-medium text-slate-800">Nombre</dt>
                            <dd class="text-slate-600">Nombre del proyecto (ej. “Mi app”).</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Slug</dt>
                            <dd class="text-slate-600">Identificador en la URL (ej. “mi-app” → /projects/mi-app). Solo letras minúsculas, números y guiones. No se puede repetir entre tus proyectos.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Tagline</dt>
                            <dd class="text-slate-600">Frase corta que resume el proyecto.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Descripción</dt>
                            <dd class="text-slate-600">Texto largo (descripción completa del proyecto).</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Estado</dt>
                            <dd class="text-slate-600">idea, building, beta, stable, paused. Indica en qué fase está el proyecto.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Progreso</dt>
                            <dd class="text-slate-600">Porcentaje de 0 a 100 (barra de progreso en la vista pública).</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Imagen del proyecto</dt>
                            <dd class="text-slate-600">Portada del proyecto. Puedes subir una imagen o eliminarla.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Versión</dt>
                            <dd class="text-slate-600">Versión actual (ej. 1.0.0).</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Visibilidad</dt>
                            <dd class="text-slate-600">Público (visible para todos) o privado.</dd>
                        </div>
                    </dl>
                </article>

                <!-- Features -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Pestaña Features</h2>
                    <p class="mt-2 text-slate-600">
                        Las features son funcionalidades o características del proyecto que quieres destacar (ej. “Login con OAuth”, “Panel de admin”).
                    </p>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="font-medium text-slate-800">Título / Descripción</dt>
                            <dd class="text-slate-600">Nombre de la feature y descripción opcional.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Estado</dt>
                            <dd class="text-slate-600">planned, building o done.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Módulos / Impacto</dt>
                            <dd class="text-slate-600">Etiquetas o impacto de la feature (opcional).</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Destacada</dt>
                            <dd class="text-slate-600">Si está marcada, la feature se resalta en la vista pública.</dd>
                        </div>
                    </dl>
                </article>

                <!-- Infra -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Pestaña Infra (diagrama de arquitectura)</h2>
                    <p class="mt-2 text-slate-600">
                        Aquí montas un diagrama tipo Draw.io: nodos (servicios, bases de datos, etc.) unidos por flechas. En la vista pública se ve solo icono + nombre y las conexiones con flechas.
                    </p>
                    <ul class="mt-4 list-inside list-disc space-y-1 text-sm text-slate-700">
                        <li><strong>+ Nodo</strong>: añade un nodo. Puedes darle un nombre y elegir un icono (Genérico, API, MySQL, Redis, AWS, Docker, Lambda, S3, RDS, Cola, CDN, etc.).</li>
                        <li><strong>Enlazar: ON</strong>: activa el modo enlace. Haz clic en un nodo origen y luego en el destino para crear una conexión.</li>
                        <li><strong>Flecha</strong>: haz clic en una flecha para editarla. Puedes escribir texto sobre la flecha (ej. “HTTPS”, “gRPC”) y elegir si es unidireccional (→) o bidireccional (↔).</li>
                        <li><strong>Limpiar enlaces</strong>: borra todas las conexiones del diagrama.</li>
                        <li>Puedes arrastrar los nodos para recolocarlos. Cada nodo tiene un botón <strong>Borrar</strong>.</li>
                    </ul>
                </article>

                <!-- Demos -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Pestaña Demos</h2>
                    <p class="mt-2 text-slate-600">
                        Demos son capturas, vídeos o enlaces que muestran el proyecto en funcionamiento.
                    </p>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="font-medium text-slate-800">Tipo</dt>
                            <dd class="text-slate-600">URL (enlace externo), imagen (subes un archivo) o vídeo (subes un archivo).</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Título / Descripción</dt>
                            <dd class="text-slate-600">Nombre y descripción opcional del demo.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Subir archivo</dt>
                            <dd class="text-slate-600">Para tipo imagen o vídeo, sube el archivo; se guarda en el servidor y se muestra en el editor y en la vista pública.</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-800">Estado</dt>
                            <dd class="text-slate-600">draft o published.</dd>
                        </div>
                    </dl>
                </article>

                <!-- Logs -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Pestaña Logs</h2>
                    <p class="mt-2 text-slate-600">
                        Registro de actualizaciones o changelog del proyecto (fecha, tipo y mensaje). Útil para que los visitantes vean la evolución del proyecto.
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        Puedes añadir, editar y eliminar entradas. Cada entrada tiene tipo (ej. feature, fix, release) y texto.
                    </p>
                </article>

                <!-- Perfil y cuenta -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Perfil y cuenta (en el panel)</h2>
                    <p class="mt-2 text-slate-600">
                        En la página principal del panel tienes:
                    </p>
                    <ul class="mt-4 list-inside list-disc space-y-1 text-sm text-slate-700">
                        <li><strong>Tu perfil</strong>: editas nombre y apellidos. El email no se puede cambiar desde aquí.</li>
                        <li><strong>Cambiar contraseña</strong>: contraseña actual, nueva contraseña y confirmación. Mínimo 8 caracteres.</li>
                        <li><strong>Borrar cuenta</strong>: debes escribir exactamente “ELIMINAR MI CUENTA” y tu contraseña. Se eliminan tu cuenta y todos tus proyectos y datos. Es irreversible.</li>
                    </ul>
                </article>

                <!-- Resumen -->
                <article class="rounded-2xl border border-indigo-200 bg-indigo-50/50 p-6">
                    <h2 class="text-xl font-semibold text-indigo-900">Resumen</h2>
                    <p class="mt-2 text-indigo-800">
                        Todo lo que editas en el editor (Overview, Features, Infra, Demos, Logs) se guarda con un solo <strong>Guardar cambios</strong>. La vista pública del proyecto (/projects/tu-slug) muestra esos datos: si el proyecto es público, cualquiera puede ver la ficha; tu perfil público (/u/tu-usuario) lista tus proyectos públicos.
                    </p>
                    <RouterLink to="/panel"
                        class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                        ← Volver al panel
                    </RouterLink>
                </article>
            </div>
        </div>
    </section>
</template>

<script setup>
// Página de instrucciones: solo contenido estático
</script>
