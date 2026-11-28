
type MapItem = {
    label: string;
    badge?: string; // Clases badges opcionales
};


type MapDict = Record<string, MapItem>;

/**
 *
 * @param map
 * @param key
 * @returns
 */
function safeGet(map: MapDict, key: unknown) {
    const k = String(key ?? "");
    return map[k] ?? { label: k || "" };
}

/**
 * Obtener el label del map
 * @param map
 * @param key
 * @returns
 */
export function labelOf(map: MapDict, key: unknown): string {
    return safeGet(map, key).label;
}

/** Clase de estado (gp-pill--*) para acompañar a .gp-pill. */
export function badgeOf(map: MapDict, key: unknown): string {
    return safeGet(map, key).badge ?? "";
}


export function optionsFrom(map: MapDict) {
    return Object.entries(map).map(([value, cfg]) => ({
        value,
        label: cfg.label,
    }));
}

/**
 * ✅ MAPPINGS
 * Mantén aquí TODOS los textos legibles.
 * Los datos siguen usando keys: planned/building/done...
 */

export const PROJECT_STATUS = {
    planned: { label: "Planificado", badge: "gp-pill--closed" },
    building: { label: "En desarrollo", badge: "gp-pill--progress" },
    done: { label: "Finalizado", badge: "gp-pill--done" },
} satisfies MapDict;

export const VISIBILITY = {
    private: { label: "Privado", badge: "gp-pill--closed" },
    public: { label: "Público", badge: "gp-pill--done" },
} satisfies MapDict;

// Ejemplo: milestones
export const MILESTONE_STATUS = {
    planned: { label: "Planificado", badge: "gp-pill--closed" }, 
    in_progress: { label: "En curso", badge: "gp-pill--progress" },
    done: { label: "Completado", badge: "gp-pill--done" },
} satisfies MapDict;

/** Tipo de funcionalidad. */
export const FEATURE_STATUS = {
    core: { label: "Núcleo", badge: "gp-pill--done" },
    optional: { label: "Opcional", badge: "" },
    external: { label: "Externo", badge: "gp-pill--progress" },
    microservices: { label: "Microservicio", badge: "gp-pill--progress" },
    deprecated: { label: "Obsoleto", badge: "gp-pill--closed" },
} satisfies MapDict;

/** Tipo de entrada del registro de cambios. */
export const LOG_TYPE = {
    decision: { label: "Decisión", badge: "gp-pill--done" },
    progress: { label: "Avance", badge: "gp-pill--progress" },
    change: { label: "Cambio", badge: "" },
    fix: { label: "Arreglo", badge: "gp-pill--done" },
    warning: { label: "Aviso", badge: "gp-pill--action" },
} satisfies MapDict;

export const IMPACT = {
    low: { label: "Impacto bajo", badge: "gp-pill--closed" },
    medium: { label: "Impacto medio", badge: "" },
    high: { label: "Impacto alto", badge: "gp-pill--action" },
} satisfies MapDict;

/**
 * Versión legible: «v1.2.0» si es un número de versión; si es texto libre («fase 1»), tal cual.
 */
export function versionLabel(version: unknown): string {
    const v = String(version ?? "").trim();
    if (!v) return "";
    return /^\d/.test(v) ? `v${v}` : v;
}

/**
 * Iniciales para el avatar de un proyecto sin imagen («GeniusRadar» → «G», «Mi app» → «MA»).
 */
export function initialsOf(name: unknown): string {
    return String(name ?? "")
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => w.charAt(0).toUpperCase())
        .join("");
}

const dayFormat = new Intl.DateTimeFormat("es-ES", { day: "numeric", month: "short", year: "numeric" });

/**
 * «2026-10-16» o «2026-10-16T08:00:00Z» → «16 oct 2026». Las fechas de día (sin hora) se leen como locales:
 * en UTC saldrían el día anterior.
 */
export function formatDay(value: unknown): string {
    const s = String(value ?? "");
    const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s);
    const d = m ? new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3])) : new Date(s);
    return s && !Number.isNaN(d.getTime()) ? dayFormat.format(d) : "";
}

/** Tipo de demo. */
export const DEMO_TYPE = {
    video: { label: "Vídeo" },
    image: { label: "Imagen" },
    url: { label: "Enlace" },
} satisfies MapDict;
