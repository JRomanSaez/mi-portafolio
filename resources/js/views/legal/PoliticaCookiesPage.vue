<template>
    <LegalLayout title="Política de cookies">
        <div class="legal-content space-y-6">
            <section>
                <h2 class="text-lg font-semibold text-slate-900">1. Qué son las cookies</h2>
                <p>
                    Las cookies son pequeños archivos que el sitio web o la aplicación pueden almacenar en tu dispositivo (ordenador,
                    tablet, móvil) para recordar preferencias, mantener la sesión o analizar el uso. En {{ owner.appName }} se
                    utilizan para el correcto funcionamiento del servicio y, en su caso, para análisis de uso.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">2. Cookies utilizadas</h2>
                <ul class="space-y-2 text-slate-600">
                    <li>
                        <strong>Cookies técnicas y de sesión:</strong> necesarias para el funcionamiento de la plataforma (identificación
                        de sesión, seguridad, preferencias básicas). No requieren consentimiento previo según la normativa, pero se
                        informa de su uso.
                    </li>
                    <li>
                        <strong>Cookies de terceros (analytics u otras):</strong> si en el futuro se incorporan cookies no técnicas
                        (por ejemplo, Google Analytics u otras herramientas de análisis), se pedirá consentimiento mediante un aviso
                        o banner y se describirán en esta página.
                    </li>
                </ul>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">3. Cómo gestionar las cookies</h2>
                <p>
                    Puedes configurar tu navegador para bloquear o eliminar cookies. Ten en cuenta que desactivar las cookies
                    técnicas puede afectar al funcionamiento de la plataforma (por ejemplo, no podrías mantener la sesión iniciada).
                    La configuración suele estar en "Ajustes" o "Privacidad" del navegador.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">4. Actualizaciones</h2>
                <p>
                    Esta política puede actualizarse si se incorporan nuevas cookies o finalidades. Los cambios se publicarán en esta
                    página. Si se requieren consentimientos nuevos, se te informará mediante un aviso en la aplicación.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">5. Contacto</h2>
                <p>
                    Para dudas sobre el uso de cookies: <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a>.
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
