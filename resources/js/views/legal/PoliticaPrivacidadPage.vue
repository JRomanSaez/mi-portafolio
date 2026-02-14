<template>
    <LegalLayout title="Política de privacidad">
        <div class="legal-content space-y-6">
            <section>
                <h2 class="text-lg font-semibold text-slate-900">1. Responsable del tratamiento</h2>
                <p>
                    <strong>{{ owner.name }}</strong><br />
                    Email: <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a><br />
                    {{ owner.country }}
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">2. Datos que se recogen</h2>
                <p>
                    En {{ owner.appName }} se recogen, entre otros, los siguientes datos en función del uso:
                </p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-slate-600">
                    <li><strong>Registro y cuenta:</strong> email, nombre (si lo facilitas), contraseña (almacenada de forma segura).</li>
                    <li><strong>Uso de la plataforma:</strong> datos que introduces en tus proyectos (textos, enlaces, etc.) y archivos que subes (imágenes, vídeos) para mostrarlos en tu perfil o proyectos públicos.</li>
                    <li><strong>Técnicos:</strong> dirección IP, tipo de navegador, logs del servidor (accesos, errores), cookies y tecnologías similares según se indica en la política de cookies.</li>
                </ul>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">3. Finalidad y base legal</h2>
                <p>
                    Los datos se utilizan para: gestionar tu cuenta y el acceso a la plataforma; permitir crear, editar y publicar proyectos;
                    dar soporte técnico y responder a consultas; y cumplir obligaciones legales. La base legal es el consentimiento (registro
                    y uso del servicio), la ejecución del contrato (prestación del servicio) y, cuando aplique, el interés legítimo
                    (seguridad, mejora del servicio, logs).
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">4. Conservación</h2>
                <p>
                    Los datos de la cuenta se conservan mientras mantengas la cuenta activa. Si solicitas la baja, se eliminarán o
                    anonimizarán en un plazo razonable, salvo los que deban conservarse por obligación legal. Los logs del servidor
                    se conservan durante un periodo limitado según la práctica habitual de operación.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">5. Derechos (RGPD)</h2>
                <p>
                    Puedes ejercer los derechos de acceso, rectificación, supresión, limitación del tratamiento, portabilidad y
                    oposición dirigiéndote a <a :href="`mailto:${owner.email}`" class="text-slate-900 underline">{{ owner.email }}</a>.
                    Tienes derecho a presentar una reclamación ante la autoridad de control competente (en España, la AEPD).
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">6. Cesiones y terceros</h2>
                <p>
                    Los datos no se ceden a terceros con fines comerciales. Pueden ser tratados por proveedores necesarios para el
                    funcionamiento del servicio (por ejemplo, hosting, envío de emails), que actúan como encargados del tratamiento
                    con las garantías adecuadas y en el ámbito de la UE o equivalentes cuando sea posible.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">7. Seguridad</h2>
                <p>
                    Se adoptan medidas técnicas y organizativas razonables para proteger los datos (acceso restringido, contraseñas
                    encriptadas, HTTPS, etc.), sin que ello implique una garantía absoluta frente a accesos no autorizados.
                </p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-slate-900">8. Cambios</h2>
                <p>
                    Esta política puede actualizarse. Los cambios relevantes se reflejarán en esta página; se recomienda su lectura
                    periódica. Si el tratamiento va a cambiar de forma sustancial, se te informará cuando la normativa lo exija.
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
