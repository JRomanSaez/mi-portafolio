import http, { httpUpload } from "./http";

// GET /api/projects
export async function fetchProjects() {
    const { data } = await http.get("/projects");
    return data;
}

// GET /api/projects/:slug
export async function fetchProjectPayload(slug) {
    const { data } = await http.get(`/projects/${slug}`);
    return data;
}

/**
 * Crear nuevo proyecto
 * POST /api/projects
 * body: partialProject
 */
export async function createProjectPayload(partialProject) {
    const { data } = await http.post("/projects", partialProject);
    return data;
}

/**
 * Actualizar payload del proyecto (JSON).
 * PUT /api/projects/:slug
 */
export async function updateProjectPayload(slug, payloadPatch) {
    const { data } = await http.put(`/projects/${slug}`, payloadPatch);
    return data;
}

/**
 * Subir archivo de demo (imagen o vídeo).
 * Devuelve { path, mime } para guardar en BD (path sin dominio).
 * Usa httpUpload (sin Content-Type) para que el navegador envíe multipart con boundary.
 */
export async function uploadDemoFile(slug, file) {
    const form = new FormData();
    form.append("file", file);
    const { data } = await httpUpload.post(`/projects/${slug}/demos/upload`, form);
    return data;
}

/**
 * Borrar proyecto
 * DELETE /api/projects/:slug
 */
export async function deleteProject(slug) {
    const { data } = await http.delete(`/projects/${slug}`);
    return data;
}

export async function uploadProjectImage(slug, file) {
    const form = new FormData();
    form.append("image", file);
    const { data } = await httpUpload.post(`/projects/${slug}/image`, form);
    return data; // { path, url }
}

export async function deleteProjectImage(slug) {
    const { data } = await http.delete(`/projects/${slug}/image`);
    return data; // true
}

export async function checkSlugAvailability(slug) {
    const { data } = await http.get(
        `/projects/slug-availability/${encodeURIComponent(slug)}`,
    );
    // esperado: { available: boolean }
    return data;
}

/**
 * Records a unique project view for the current browser session.
 * The session token is generated on the frontend and stored in sessionStorage.
 * POST /api/projects/:slug/view
 */
export async function recordProjectView(slug, sessionToken) {
    try {
        await http.post(`/projects/${slug}/view`, {}, {
            headers: { 'X-Session-Token': sessionToken },
        });
    } catch {
        // Silently ignore: view recording is non-critical
    }
}

/**
 * Subscribes an email address to project update notifications.
 * POST /api/projects/:slug/subscribe
 */
export async function subscribeToProject(slug, email) {
    const { data } = await http.post(`/projects/${slug}/subscribe`, { email });
    return data;
}

export async function updateMyProfile(profilePatch) {
    const { data } = await http.put("/me", profilePatch);
    return data;
}

/**
 * Cambiar contraseña del usuario autenticado.
 * PUT /api/me/password
 * body: { current_password, password, password_confirmation }
 */
export async function changeMyPassword(payload) {
    const { data } = await http.put("/me/password", payload);
    return data;
}

/**
 * Borrar cuenta y todos los datos del usuario (proyectos y relaciones).
 * DELETE /api/me
 * body: { password, confirmation: "ELIMINAR MI CUENTA" }
 */
export async function deleteMyAccount(payload) {
    const { data } = await http.delete("/me", { data: payload });
    return data;
}
/**
 * Debate: responder a una pregunta abierta. Devuelve la pregunta actualizada.
 * POST /api/projects/:slug/questions/:id/replies
 */
export async function replyToQuestion(slug, questionId, body) {
    const { data } = await http.post(`/projects/${slug}/questions/${questionId}/replies`, { body });
    return data;
}

/** Debate: borrar una respuesta (su autor o el dueño). Devuelve la pregunta actualizada. */
export async function deleteQuestionReply(slug, questionId, replyId) {
    const { data } = await http.delete(`/projects/${slug}/questions/${questionId}/replies/${replyId}`);
    return data;
}

/** Debate: el dueño da la pregunta por resuelta, con la respuesta elegida o sin ella. */
export async function resolveQuestion(slug, questionId, replyId = null) {
    const { data } = await http.post(`/projects/${slug}/questions/${questionId}/resolve`, { reply_id: replyId });
    return data;
}

/** Debate: el dueño vuelve a abrir una pregunta resuelta. */
export async function reopenQuestion(slug, questionId) {
    const { data } = await http.delete(`/projects/${slug}/questions/${questionId}/resolve`);
    return data;
}
