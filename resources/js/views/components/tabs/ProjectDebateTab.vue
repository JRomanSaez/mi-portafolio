<template>
    <div class="space-y-8">
        <div>
            <h2 class="text-lg font-bold text-ink-900">Debate</h2>
            <p class="mt-1 text-sm text-ink-500">
                Lo que el proyecto aún tiene por decidir. Cualquiera con cuenta puede opinar; el autor da cada pregunta por resuelta.
            </p>
        </div>

        <p v-if="!questions.length" class="text-ink-500">No hay preguntas abiertas en este proyecto.</p>

        <section v-for="group in groups" v-show="group.items.length" :key="group.key">
            <h3 class="text-sm font-bold uppercase tracking-wide text-ink-500">{{ group.title }} ({{ group.items.length }})</h3>

            <article v-for="q in group.items" :key="q.id" class="gp-card mt-3 p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h4 class="text-lg font-bold text-ink-900 break-words">{{ q.question }}</h4>
                        <p v-if="q.context" class="mt-1 whitespace-pre-line text-ink-700">{{ q.context }}</p>
                    </div>
                    <span class="gp-pill" :class="isOpen(q) ? 'gp-pill--action' : 'gp-pill--done'">
                        {{ isOpen(q) ? 'Abierta' : 'Resuelta' }}
                    </span>
                </div>

                <!-- Respuestas -->
                <ul v-if="q.replies.length" class="mt-4 space-y-3">
                    <li v-for="r in q.replies" :key="r.id" class="gp-reply" :data-chosen="r.id === q.resolved_reply_id">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm">
                                <a :href="`/u/${r.author.username}`" class="font-semibold text-ink-900 hover:underline">{{ r.author.name }}</a>
                                <span class="text-ink-500"> · {{ formatDay(r.created_at) }}</span>
                                <span v-if="r.id === q.resolved_reply_id" class="gp-pill gp-pill--done ml-2">Respuesta elegida</span>
                            </p>
                            <div class="flex gap-2">
                                <button v-if="isOwner && isOpen(q)" type="button" class="gp-btn gp-btn--sm gp-btn-secondary"
                                    :disabled="busy" @click="run(() => resolveQuestion(slug, q.id, r.id), 'Pregunta resuelta con esta respuesta.')">
                                    Elegir como respuesta
                                </button>
                                <button v-if="r.can_delete" type="button" class="gp-btn gp-btn--sm gp-btn-danger"
                                    :disabled="busy" @click="confirmDelete(q, r)">
                                    <UiIcon name="trash" /> Borrar
                                </button>
                            </div>
                        </div>
                        <p class="mt-1 whitespace-pre-line break-words text-ink-700">{{ r.body }}</p>
                    </li>
                </ul>
                <p v-else class="mt-4 text-sm text-ink-500">Todavía no hay respuestas.</p>

                <!-- Responder -->
                <form v-if="isOpen(q) && viewer.can_reply" class="mt-4" @submit.prevent="send(q)">
                    <label :for="`reply-${q.id}`" class="sr-only">Tu respuesta</label>
                    <textarea :id="`reply-${q.id}`" v-model="drafts[q.id]" class="gp-input" rows="3" maxlength="2000"
                        placeholder="Escribe tu opinión…"></textarea>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs text-ink-500">{{ (drafts[q.id] ?? '').length }}/2000</span>
                        <div class="flex gap-2">
                            <button v-if="isOwner" type="button" class="gp-btn gp-btn--sm gp-btn-secondary" :disabled="busy"
                                @click="run(() => resolveQuestion(slug, q.id), 'Pregunta resuelta.')">
                                Marcar como resuelta
                            </button>
                            <button type="submit" class="gp-btn gp-btn--sm gp-btn-primary" :disabled="busy || !(drafts[q.id] ?? '').trim()">
                                Responder
                            </button>
                        </div>
                    </div>
                </form>
                <p v-else-if="isOpen(q)" class="mt-4 text-sm text-ink-500">
                    <button type="button" class="font-semibold text-brand-700 hover:underline" @click="goToLogin">Entra o regístrate</button>
                    para responder.
                </p>
                <div v-else-if="isOwner" class="mt-4">
                    <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" :disabled="busy"
                        @click="run(() => reopenQuestion(slug, q.id), 'Pregunta reabierta.')">
                        Reabrir pregunta
                    </button>
                </div>
            </article>
        </section>
    </div>
</template>

<script setup>
/**
 * Pestaña «Debate» de la ficha: preguntas abiertas y resueltas con sus respuestas. Quien tiene cuenta responde;
 * el dueño elige la respuesta que resuelve, reabre y modera. Cada acción devuelve la pregunta y se repinta.
 */
import { computed, reactive, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useNotifyStore } from "@/stores/notify";
import { replyToQuestion, deleteQuestionReply, resolveQuestion, reopenQuestion } from "@/services/api";
import { formatDay } from "@/utils/mapper";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const props = defineProps({
    slug: { type: String, required: true },
    questions: { type: Array, required: true },
    viewer: { type: Object, default: () => ({ is_owner: false, can_reply: false }) },
});
const emit = defineEmits(["updated"]);

const notify = useNotifyStore();
const route = useRoute();
const router = useRouter();
const drafts = reactive({});
const busy = ref(false);

const isOwner = computed(() => props.viewer.is_owner);
const isOpen = (q) => q.status !== "closed";
const groups = computed(() => [
    { key: "open", title: "Abiertas", items: props.questions.filter(isOpen) },
    { key: "resolved", title: "Resueltas", items: props.questions.filter((q) => !isOpen(q)) },
]);

/** Ejecuta una acción del debate, avisa y entrega la pregunta actualizada al padre. */
async function run(action, successMessage) {
    busy.value = true;
    try {
        emit("updated", await action());
        notify.success(successMessage);
        return true;
    } catch (e) {
        notify.failed(e?.response?.data?.errors?.body?.[0] ?? e?.response?.data?.message ?? "No se pudo completar. Inténtalo de nuevo.");
        return false;
    } finally {
        busy.value = false;
    }
}

async function send(q) {
    if (await run(() => replyToQuestion(props.slug, q.id, drafts[q.id]), "Respuesta publicada.")) {
        drafts[q.id] = "";
    }
}

/** Tras entrar (o registrarse) se vuelve a esta misma pestaña del debate. */
function goToLogin() {
    sessionStorage.setItem("redirect_after_login", `${route.path}?tab=debate`);
    router.push({ name: "login" });
}

function confirmDelete(q, r) {
    if (confirm("¿Borrar esta respuesta? No se puede deshacer.")) {
        run(() => deleteQuestionReply(props.slug, q.id, r.id), "Respuesta borrada.");
    }
}
</script>
