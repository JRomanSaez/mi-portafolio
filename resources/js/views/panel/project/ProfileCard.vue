<template>
    <div class="gp-card p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Tu perfil</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Tu nombre y apellidos. El correo no se puede cambiar.
                </p>
            </div>

            <span class="gp-pill" :class="dirty ? 'gp-pill--action' : 'gp-pill--done'">
                {{ dirty ? "Cambios sin guardar" : "Actualizado" }}
            </span>
        </div>

        <form class="mt-5 space-y-4" @submit.prevent="save">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-900">Nombre</label>
                    <input v-model="form.name" type="text"
                        class="gp-input mt-1 ring-0"
                        placeholder="Juan" />
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Apellidos</label>
                    <input v-model="form.lastname" type="text"
                        class="gp-input mt-1 ring-0"
                        placeholder="Pérez" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-900">Email</label>
                    <input v-model="form.email" type="email" disabled class="gp-input mt-1 bg-slate-200 cursor-not-allowed disabled:opacity-100" placeholder="nombre@example.com" />
                </div>

            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-xs text-slate-500">
                    Última actualización:
                    <span class="font-medium text-slate-700">{{ lastUpdatedLabel }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="gp-btn gp-btn-primary"
                        :disabled="saving">
                        {{ saving ? "Guardando..." : "Guardar cambios" }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup>
import { computed, reactive, ref, watch, toRaw } from "vue";
import { parseDate } from "@/utils/dataParser";

const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({
            name: "",
            lastname: "",
            email: "",
            updated_at: null,
        }),
    },
});

const emit = defineEmits(["update:modelValue", "save"]);

function clone(v) {
    return structuredClone(toRaw(v || {}));
}

/** Copia local (NO mutar props) */
const form = reactive(clone(props.modelValue));
const original = ref(clone(props.modelValue));

/** Si el padre cambia el modelValue, sincronizamos el form */
watch(
    () => props.modelValue,
    (nv) => {
        Object.assign(form, clone(nv));
        original.value = clone(nv);
        dirty.value = false;
    },
    { deep: true }
);

/** Dirty: comparar form vs original */
const dirty = ref(false);
watch(
    form,
    () => {
        dirty.value = JSON.stringify(form) !== JSON.stringify(original.value);
    },
    { deep: true }
);

const lastUpdatedLabel = computed(() => parseDate(props.modelValue?.updated_at));

const saving = ref(false);

async function save() {
    saving.value = true;

    if (!dirty.value) {
        saving.value = false;
        return;
    }

    const payload = {
        ...clone(form),
        updated_at: new Date().toISOString(),
    };

    // Actualiza el v-model del padre
    emit("update:modelValue", payload);

    // Notifica “persistencia” (API/store/etc.)
    emit("save", payload);

    // Resetea el original para que quede como “guardado”
    original.value = clone(payload);
    dirty.value = false;

    saving.value = false;
}
</script>
