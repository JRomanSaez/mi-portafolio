/**
 * Configuración para el editor de infraestructura / diagramas de arquitectura.
 * Formas de nodos, iconos (MySQL, AWS, Redis, etc.) y direcciones de enlaces.
 */

/** Formas disponibles para nodos */
export const INFRA_SHAPES = [
  { value: "rectangle", label: "Rectángulo", class: "rounded-xl" },
  { value: "square", label: "Cuadrado", class: "rounded-lg" },
  { value: "circle", label: "Círculo", class: "rounded-full aspect-square flex items-center justify-center" },
  { value: "diamond", label: "Rombo", class: "rotate-45 rounded-lg" },
];

/** Tipos/iconos de infraestructura (para diagramas de arquitectura) */
export const INFRA_ICONS = [
  { value: "generic", label: "Genérico" },
  { value: "api", label: "API" },
  { value: "server", label: "Servidor" },
  { value: "mysql", label: "MySQL" },
  { value: "redis", label: "Redis" },
  { value: "aws", label: "AWS" },
  { value: "s3", label: "S3" },
  { value: "lambda", label: "Lambda" },
  { value: "rds", label: "RDS" },
  { value: "docker", label: "Docker" },
  { value: "queue", label: "Cola" },
  { value: "cdn", label: "CDN" },
];

/** Dirección del enlace */
export const LINK_DIRECTIONS = [
  { value: "one", label: "Unidireccional →" },
  { value: "both", label: "Bidireccional ↔" },
];

export function getShapeClass(shape) {
  return INFRA_SHAPES.find((s) => s.value === shape)?.class ?? "rounded-xl";
}

export function getIconLabel(icon) {
  return INFRA_ICONS.find((i) => i.value === icon)?.label ?? icon ?? "Genérico";
}
