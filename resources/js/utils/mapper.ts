
type MapItem = {
    label: string;
    badge?: string; // Clases badges opcionales
    icon?: string;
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

export function badgeOf(map: MapDict, key: unknown): string {
    return safeGet(map, key).badge ?? "";
}

export function iconOf(map: MapDict, key: unknown): string {
    return safeGet(map, key).icon ?? "";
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
    planned: { label: "Planificado", badge: "bg-slate-100 text-slate-700" },
    building: { label: "En desarrollo", badge: "bg-indigo-100 text-indigo-700" },
    done: { label: "Finalizado", badge: "bg-emerald-100 text-emerald-700" },
} satisfies MapDict;

export const VISIBILITY = {
    private: { label: "Privado", badge: "bg-slate-100 text-slate-700" },
    public: { label: "Público", badge: "bg-emerald-100 text-emerald-700" },
} satisfies MapDict;

// Ejemplo: milestones
export const MILESTONE_STATUS = {
    planned: { label: "Planificado", badge: "bg-slate-100 text-slate-700", icon: "📅" }, 
    in_progress: { label: "En curso", badge: "bg-indigo-100 text-indigo-700", icon: "🚧" },
    done: { label: "Completado", badge: "bg-emerald-100 text-emerald-700", icon: "✅" },
} satisfies MapDict;

// Ejemplo: features (ajusta a tus keys reales)
export const FEATURE_STATUS = {
    core: { label: "Core" },
    optional: { label: "Opcional" },
    deprecated: { label: "Depreciado" },
    external: { label: "Externo" },
    microservices: { label: "Microservicios" },
} satisfies MapDict;

export const IMPACT = {
    low: { label: "Bajo" },
    medium: { label: "Medio" },
    high: { label: "Alto" },
} satisfies MapDict;
