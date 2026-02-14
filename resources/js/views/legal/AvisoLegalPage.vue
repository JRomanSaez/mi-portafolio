<template>
    <LegalLayout title="Aviso legal">
        <div class="legal-content space-y-6">
            <section>
                <h2 class="text-lg font-semibold text-slate-900">1. Titular</h2>
                <p>
                    <strong>{{ owner.name }}</strong><br />
                    Email de contacto: <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a><br />
                    País de residencia: {{ owner.country }}
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">2. Objeto</h2>
                <p>
                    Este aviso legal regula el uso del sitio web y la plataforma {{ owner.appName }}, de titularidad del responsable indicado.
                    La plataforma permite a los usuarios registrados publicar y compartir sus propios proyectos de forma pública o privada.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">3. Condiciones de uso</h2>
                <p>
                    El acceso y uso de la plataforma implica la aceptación de los presentes términos. Se trata de un servicio gratuito,
                    sin ánimo de lucro, ofrecido por una persona física. El titular se reserva el derecho a modificar la oferta o el
                    acceso a la plataforma en cualquier momento.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">4. Contacto</h2>
                <p>
                    Para cualquier cuestión relacionada con este aviso legal o con la plataforma, puede contactar en
                    <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a>.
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
