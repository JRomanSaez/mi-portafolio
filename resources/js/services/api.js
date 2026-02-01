import http from "./http";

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
 * Actualizar payload del proyecto
 * PUT /api/projects/:slug
 * body: payloadPatch
 */
export async function updateProjectPayload(slug, payloadPatch) {
    const { data } = await http.put(`/projects/${slug}`, payloadPatch);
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

    const { data } = await http.post(`/projects/${slug}/image`, form, {
        headers: { "Content-Type": "multipart/form-data" },
    });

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

export async function updateMyProfile(profilePatch) {
    const { data } = await http.put("/me", profilePatch);
    return data; 
}