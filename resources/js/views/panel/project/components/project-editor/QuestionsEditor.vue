<template>
    <div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-ink-900">Preguntas del debate</h2>
                <p class="mt-1 text-sm text-ink-500">
                    Lo que aún tienes por decidir. Se publica en la pestaña «Debate» de la ficha, donde otros pueden opinar;
                    desde allí la das por resuelta.
                </p>
            </div>
            <button type="button" class="gp-btn gp-btn--sm gp-btn-primary" @click="add">
                <UiIcon name="plus" /> Añadir pregunta
            </button>
        </div>

        <div class="mt-6 grid gap-3">
            <div v-for="q in items" :key="q.id ?? q.temp_id" class="gp-card p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                    <div class="grid w-full gap-3">
                        <label>
                            <span class="text-xs font-semibold text-ink-700">Pregunta</span>
                            <input v-model="q.question" type="text" maxlength="255" class="gp-input mt-1"
                                placeholder="Ej.: ¿API de pago o seguimos con el buscador propio?" />
                        </label>
                        <label>
                            <span class="text-xs font-semibold text-ink-700">Contexto</span>
                            <textarea v-model="q.context" rows="2" class="gp-input mt-1"
                                placeholder="Lo que hay que saber para opinar."></textarea>
                        </label>
                        <p v-if="q.id" class="text-xs text-ink-500">
                            {{ q.status === 'closed' ? 'Resuelta' : 'Abierta' }} · {{ q.replies?.length ?? 0 }}
                            {{ (q.replies?.length ?? 0) === 1 ? 'respuesta' : 'respuestas' }}
                        </p>
                    </div>
                    <button type="button" class="gp-btn gp-btn--sm gp-btn-danger shrink-0" @click="remove(q)">
                        <UiIcon name="trash" /> Borrar
                    </button>
                </div>
            </div>

            <div v-if="!items.length" class="gp-card border-dashed p-8 text-center">
                <p class="font-semibold text-ink-900">Sin preguntas</p>
                <p class="mt-1 text-sm text-ink-500">Añade lo que quieras debatir con quien sigue tu proyecto.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
/**
 * Editor de las preguntas del debate (texto y contexto). El estado y las respuestas se gestionan en la ficha.
 */
import { uniqueId } from "@/utils/id";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const items = defineModel({ type: Array, required: true });

function add() {
    items.value.unshift({ id: null, temp_id: uniqueId(), question: "", context: "", order: 0 });
}

function remove(question) {
    const replies = question.replies?.length ?? 0;
    if (replies && !confirm(`Esta pregunta tiene ${replies} ${replies === 1 ? "respuesta" : "respuestas"}. Al guardar se borrarán también. ¿Seguir?`)) return;
    items.value = items.value.filter((q) => (question.id ? q.id !== question.id : q.temp_id !== question.temp_id));
}
</script>
