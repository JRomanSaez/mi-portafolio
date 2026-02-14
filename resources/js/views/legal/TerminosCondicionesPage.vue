<template>
    <LegalLayout title="Términos y condiciones">
        <div class="legal-content space-y-6">
            <section>
                <h2 class="text-lg font-semibold text-slate-900">1. Identificación del titular</h2>
                <p>
                    <strong>{{ owner.name }}</strong><br />
                    Email de contacto: <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a><br />
                    País de residencia: {{ owner.country }}
                </p>
                <p class="mt-2 text-slate-600">
                    No se trata de una empresa; es un servicio gestionado por una persona física, sin ánimo de lucro.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">2. Naturaleza del servicio</h2>
                <p>
                    {{ owner.appName }} es una plataforma que permite a los usuarios registrados crear, editar y publicar proyectos
                    (overview, hitos, demos, features, etc.) y compartir un enlace público con terceros. El servicio es gratuito.
                    Los usuarios son responsables del contenido que publican y de cumplir la normativa aplicable.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">3. Responsabilidad sobre el contenido</h2>
                <p>
                    El usuario garantiza que el contenido que publica no infringe derechos de terceros ni la normativa vigente
                    (propiedad intelectual, datos personales, etc.). El titular no revisa de forma previa el contenido publicado
                    pero se reserva el derecho a retirar contenidos que vulneren la ley o los presentes términos, tras valoración
                    razonable y, cuando proceda, tras notificación o denuncia.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">4. Denuncia y retirada de contenido</h2>
                <p>
                    Si consideras que algún contenido en la plataforma es ilegal o vulnera tus derechos, puedes notificarlo a
                    <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a>.
                    Se revisará el caso y, si procede, se retirará el contenido. Esta vía de contacto permite actuar con diligencia
                    y mantener un entorno conforme a la ley.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">5. Propiedad intelectual</h2>
                <p>
                    El usuario conserva todos los derechos sobre el contenido que publica. Al publicar en la plataforma, el usuario
                    concede al titular una licencia no exclusiva, gratuita y mundialmente válida para almacenar, mostrar y
                    distribuir dicho contenido únicamente en el marco del funcionamiento de {{ owner.appName }} (por ejemplo,
                    para mostrar el proyecto en la URL pública). El usuario puede eliminar su contenido en cualquier momento
                    desde el panel de la aplicación.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">6. Limitación de responsabilidad</h2>
                <p>
                    El servicio se ofrece "tal cual". No se garantiza la disponibilidad ininterrumpida ni la ausencia de errores.
                    El titular no será responsable de daños indirectos o consecuentes derivados del uso o la imposibilidad de uso
                    de la plataforma. Tampoco se garantiza que el contenido publicado por los usuarios sea exacto, completo o
                    veraz; la responsabilidad sobre dicho contenido corresponde a quien lo publica.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">7. Aceptación y modificaciones</h2>
                <p>
                    El uso de la plataforma implica la aceptación de estos términos. El titular puede modificarlos en cualquier
                    momento; los cambios se comunicarán mediante la publicación de la nueva versión en esta página. Se recomienda
                    su revisión periódica.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">8. Contacto</h2>
                <p>
                    Para dudas sobre estos términos: <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a>.
                </p>
            </section>
        </div>
    </LegalLayout>
</template>

<script setup>
import LegalLayout from "./LegalLayout.vue";
import { LEGAL_OWNER } from "@/config/legal";

const owner = LEGAL_OWNER;
</script>
