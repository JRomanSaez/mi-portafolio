import { ref, reactive } from "vue";
import { defineStore } from "pinia";
import * as api from "@/services/api";
import { checkSlugAvailability } from "../services/api";
import { toSlug } from "@/utils/slug";

export const useProjectsStore = defineStore("projects", () => {
    // -----------------------
    // STATE
    // -----------------------
    const projects = ref([]);
    const current = ref(null);
    const payload = ref(null);

    const slugCheck = reactive({
        loading: false,
        available: null, // null | true | false
        error: null, // string | null
        lastSlug: "",
    });

    // -----------------------
    // ACTIONS
    // -----------------------
    async function loadProjects() {
        projects.value = await api.fetchProjects();
    }

    async function loadProjectPayload(slug) {
        payload.value = await api.fetchProjectPayload(slug);
        return payload.value;
    }

    /**
     * Obtiene el proyecto para edición
     * @param {*} slug
     * @returns {Object} project
     */
    async function loadEditorProject(slug) {
        try {
            const payloadRes = await loadProjectPayload(slug);
            if (!payloadRes) {
                current.value = null;
                return null;
            }
            const p = payloadRes;
            current.value = {
                id: p.id,
                slug: p.slug,
                name: p.name,
                tagline: p.tagline,
                description: p.description,
                status: p.status,
                progress: p.progress,
                project_image: p.project_image,
                version: p.version,
                visibility: p.visibility,
                created: p.created_at,
                updated: p.updated_at,
                // Datos compuestos
                contributors: p.contributors || [],
                milestones: payloadRes.milestones || [],
                demos: payloadRes.demos || [],
                infra: payloadRes.infra || { nodes: [], links: [] },
                features: payloadRes.features || [],
                open_questions: payloadRes.open_questions || [],
                update_logs: payloadRes.update_logs || [],
            };

            return current.value;
        } catch (error) {
            throw error;
        }
    }

    async function createFromEditor(projectData) {
        const project = await api.createProjectPayload({ ...projectData });

        // Cargamos el proyecto actualizado de base de datos
        await loadEditorProject(project.slug);

        // Actualizamos la lista de proyectos
        await loadProjects();

        // Devolvemos el proyecto actualizado
        return current.value;
    }

    async function saveEditor(slug, editorModel) {
        const demosRaw = editorModel.demos || [];

        // 1) Subir primero cada archivo de demo y obtener path/mime
        const demos = await Promise.all(
            demosRaw.map(async (d) => {
                const base = {
                    id: d.id ?? null,
                    type: d.type || "url",
                    title: d.title ?? "",
                    description: d.description ?? "",
                    status: d.status ?? "draft",
                    url: d.url ?? "",
                };
                if (d.file && d.file instanceof File) {
                    const res = await api.uploadDemoFile(slug, d.file);
                    return { ...base, file_path: res.path, mime: res.mime ?? null };
                }
                return {
                    ...base,
                    file_path: d.file_path ?? null,
                    mime: d.mime ?? null,
                };
            })
        );

        const patch = {
            id: editorModel.id,
            slug: editorModel.slug,
            name: editorModel.name,
            tagline: editorModel.tagline,
            description: editorModel.description,
            status: editorModel.status,
            progress: editorModel.progress,
            version: editorModel.version,
            visibility: editorModel.visibility,
            contributors: editorModel.contributors || [],
            milestones: editorModel.milestones || [],
            demos,
            infra: editorModel.infra || { nodes: [], links: [] },
            features: editorModel.features || [],
            open_questions: editorModel.open_questions || [],
            update_logs: editorModel.update_logs || [],
        };

        const payloadRes = await api.updateProjectPayload(slug, patch);
        const project = payloadRes.project;

        await loadEditorProject(project.slug);
        await loadProjects();

        return current.value;
    }

    async function removeProject(slug) {
        await api.deleteProject(slug);
        current.value = null;
        await loadProjects();
    }

    async function uploadEditorImage(file) {
        if (!current.value?.slug) {
            throw new Error(
                "No hay slug. Crea/guarda el proyecto antes de subir imagen.",
            );
        }

        const res = await api.uploadProjectImage(current.value.slug, file);

        // Aquí decides: guardar url o path.
        // Para empezar: URL directamente (más simple)
        current.value.project_image = res.url;

        await loadProjects();
        return res;
    }

    async function deleteEditorImage() {
        if (!current.value?.slug) {
            if (current.value) current.value.project_image = "";
            return true;
        }

        await api.deleteProjectImage(current.value.slug);
        current.value.project_image = "";
        await loadProjects();
        return true;
    }

    async function checkSlugAvailabilityAction(slug) {
        const normalized = toSlug(slug);
        slugCheck.loading = true;
        slugCheck.error = null;
        slugCheck.lastSlug = normalized;

        try {
            const res = await checkSlugAvailability(normalized);

            // Importante: solo aplica el resultado si el usuario no ha cambiado el slug mientras tanto
            if (slugCheck.lastSlug === normalized) {
                slugCheck.available = !!res.available;
            }

            return res;
        } catch (e) {
            const msg =
                e?.response?.data?.errors?.slug?.[0] ||
                e?.response?.data?.message ||
                "Error comprobando el slug";

            if (slugCheck.lastSlug === normalized) {
                slugCheck.available = null;
                slugCheck.error = msg;
            }

            throw e;
        } finally {
            // idem: no pises si cambió el slug
            if (slugCheck.lastSlug === normalized) {
                slugCheck.loading = false;
            }
        }
    }

    // -----------------------
    // RETURN
    // -----------------------
    return {
        projects,
        current,
        payload,
        slugCheck,

        loadProjects,
        loadProjectPayload,
        loadEditorProject,
        createFromEditor,
        saveEditor,
        removeProject,
        uploadEditorImage,
        deleteEditorImage,

        // mantenemos el mismo nombre público
        checkSlugAvailability: checkSlugAvailabilityAction,
    };
});
