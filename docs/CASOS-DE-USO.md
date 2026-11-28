# Casos de uso — GeniusProjects (antes projshow)

Qué permite hacer la aplicación, caso por caso. Se actualiza en el mismo PR que añade o cambia un caso de uso.

**Qué es:** cada persona sube y muestra sus propios proyectos (ficha, funcionalidades, hitos, demos, infraestructura,
registro de cambios, preguntas abiertas) y los visitantes los siguen por correo.

**Arquitectura:** Laravel 12 (API JSON bajo `/api`, sesión web + Sanctum) y SPA en Vue 3 (`resources/js`) servida por
`resources/views/welcome.blade.php` para cualquier ruta. Capas descritas en `docs/ARCHITECTURE.md`. Aún sin módulos.

**Acceso a proyectos:** `app/Policies/ProjectPolicy.php`. Lo público lo ve cualquiera; ver lo privado, editar
(incluidas imagen y demos) y borrar, solo el dueño. A quien no es dueño se le responde 403 al modificar y 404 al
pedir un privado (no se revela que existe). Visibilidad tipada en `app/Enums/ProjectVisibility.php`.

> **Pendiente:** correo de producción por Brevo (en dev va a Mailpit, ver caso 9) y más tests de creación, cuenta y
> suscripciones.

---

## 1. Registrarse, entrar y recuperar la contraseña
- **Quién / para qué:** quien quiere publicar sus proyectos.
- **Entrada:** SPA `/register`, `/login`, `/forgot-password`, `/password-reset/:token` → `POST /register`, `/login`,
  `/forgot-password`, `/reset-password`, `/logout` (`routes/auth.php`).
- **Pasos:** Breeze crea el usuario y abre sesión web; el reseteo envía un enlace por correo.
- **Reglas:** rutas `guest` salvo logout; la verificación de email está desactivada (ruta comentada).
- **Si falla:** errores de validación de Laravel; sin correo real el enlace de reseteo solo queda en el log.
- **Código:** `app/Http/Controllers/Auth/*`, `app/Http/Requests/Auth/LoginRequest.php`, `resources/js/views/auth/*`.
- **Tests:** `tests/Feature/Auth/*` (Breeze).

## 2. Gestionar la cuenta
- **Quién / para qué:** usuario con sesión, para cambiar sus datos, la contraseña o darse de baja.
- **Entrada:** panel → `PUT /api/me`, `PUT /api/me/password`, `DELETE /api/me` (`auth:sanctum`).
- **Pasos:** actualiza nombre y apellidos; la contraseña exige la actual; la baja exige contraseña y escribir
  «ELIMINAR MI CUENTA», borra tokens y usuario en una transacción (los proyectos caen por cascada) e invalida la sesión.
- **Código:** `app/Http/Controllers/MeController.php`.
- **Tests:** ninguno.

## 3. Crear un proyecto
- **Quién / para qué:** usuario con sesión que quiere publicar un proyecto.
- **Entrada:** panel `/panel/projects` → `POST /api/projects`; antes la SPA consulta
  `GET /api/projects/slug-availability/{slug}?ignore_id=`.
- **Pasos:** valida (`CreateProjectRequest`), crea el proyecto y, si llegan, funcionalidades, hitos, demos, registro,
  preguntas, secciones e infraestructura, todo en una transacción.
- **Reglas:** slug único (máx. 52), `status` ∈ planned/building/done, `visibility` ∈ private/public, progreso 0–100.
- **Si falla:** devuelve `status: error` con código 200 (debería ser 4xx/5xx).
- **Código:** `ProjectController::store`, `Services/Projects/Actions/CreateProjectAction.php`,
  `CheckProjectSlugAvailabilityAction.php`, `resources/js/views/panel/project/*`.
- **Tests:** ninguno.

## 4. Editar un proyecto
- **Quién / para qué:** el dueño, para mantener la ficha al día.
- **Entrada:** editor del panel → `PUT /api/projects/{slug}`.
- **Reglas:** solo el dueño (si no, 403). El proyecto se busca por el slug de la URL; el `slug` del cuerpo puede ser
  uno nuevo (renombrar), máx. 52 y único.
- **Pasos:** actualiza la ficha y sincroniza hitos, demos, infraestructura (grafo Vue Flow) y funcionalidades en una
  transacción; programa el aviso a suscriptores con 2 h de retraso (caso 9).
- **Si falla:** registra el error con `request_id` y responde 422 con ese id.
- **Código:** `ProjectController::update`, `UpdateProjectAction.php`, `Dtos/UpdateProjectData.php`.
- **Tests:** `tests/Feature/Projects/ProjectAuthorizationTest.php` (dueño, ajeno, invitado, slug del cuerpo).

## 5. Subir imagen y ficheros de demo
- **Entrada:** `POST|DELETE /api/projects/{slug}/image` (jpg/png/webp, 5 MB), `POST /api/projects/{slug}/demos/upload`
  (imagen o vídeo, 100 MB).
- **Reglas:** solo el dueño (si no, 403).
- **Pasos:** guarda en el disco `public` bajo `projects/{slug}/…`, sustituye la imagen anterior; se sirven por
  `GET /api/storage/{path}` (limpia `..`).
- **Código:** `ProjectController::uploadImage|deleteImage|uploadDemoFile`, `routes/api.php`.
- **Tests:** `ProjectAuthorizationTest` (un ajeno no puede subir ni quitar ficheros).

## 6. Borrar un proyecto
- **Entrada:** `DELETE /api/projects/{slug}`.
- **Reglas:** solo el dueño (si no, 403).
- **Pasos:** borra el proyecto y, por cascada, sus relaciones. No borra los ficheros subidos.
- **Si falla:** lo registra y responde 500.
- **Código:** `ProjectController::destroy`. **Tests:** `ProjectAuthorizationTest`.

## 7. Ver proyectos (propios y públicos)
- **Quién / para qué:** el dueño en el panel; cualquier visitante en la ficha o el perfil público.
- **Entrada:** `GET /api/projects` (los míos, con nº de vistas), `GET /api/projects/{slug}` (ficha completa),
  `GET /api/public/users/{username}/projects` (perfil `/u/:username`, solo públicos). SPA: `/`, `/projects/:slug`,
  `/u/:username`, `/panel`.
- **Código:** `ProjectController::index|show`, `Dto/ProjectResponse.php`, `PublicUserController.php`,
  `resources/js/views/layouts/ProjectPage.vue`, `views/pages/PublicUserProjectsPage.vue`.
- **Reglas:** `show` devuelve un privado solo a su dueño (sesión leída del guard de Sanctum aunque la ruta sea
  pública); a los demás, 404.
- **Tests:** `ProjectAuthorizationTest` (privado oculto a invitados y ajenos, visible al dueño; público a invitados).

## 8. Contar visitas
- **Entrada:** la ficha pública llama a `POST /api/projects/{slug}/view` con la cabecera `X-Session-Token`.
- **Pasos:** guarda el hash SHA-256 del token una vez por proyecto (`insertOrIgnore` sobre índice único).
- **Reglas:** solo proyectos públicos; sin token → 422.
- **Código:** `ProjectViewController.php`, `RecordProjectViewAction.php`, `Models/ProjectView.php`.
- **Tests:** ninguno.

## 9. Seguir un proyecto y recibir avisos
- **Quién / para qué:** visitante que quiere enterarse de las novedades de un proyecto público.
- **Entrada:** botón «Seguir» → `POST /api/projects/{slug}/subscribe`; baja con el enlace del correo
  `GET /api/unsubscribe/{token}`; envío automático tras editar (caso 4).
- **Pasos:** alta idempotente por (proyecto, email) con token de baja; al editar se encola
  `SendProjectUpdateNotificationJob` (único por proyecto durante 2 h, 3 intentos) que manda `ProjectUpdateMail` a cada
  suscriptor; la baja borra la suscripción y redirige a la ficha con `?unsubscribed=1`.
- **Si falla:** un envío fallido se registra y sigue con el resto (no se reintenta ese destinatario).
- **Código:** `ProjectSubscriptionController.php`, `Services/ProjectSubscriptionService.php`,
  `Repositories/*ProjectSubscriber*`, `Domain/ProjectSubscriberEntity.php`, `Jobs/SendProjectUpdateNotificationJob.php`,
  `Mail/ProjectUpdateMail.php`, `resources/views/emails/project-update.blade.php`.
- **Entorno:** la cola (`QUEUE_CONNECTION=database`) necesita un worker (`php artisan queue:work`); en dev es el
  servicio `queue` del compose y el correo va a Mailpit (`dev-mailpit`, usuario SMTP `genius-projects`). En
  producción, pendiente: Brevo y worker propio.
- **Tests:** ninguno.

## 10. Páginas legales e instrucciones
- **Entrada:** SPA `/aviso-legal`, `/terminos-y-condiciones`, `/politica-privacidad`, `/politica-cookies`,
  `/panel/instrucciones`.
- **Configuración:** titular y datos en `resources/js/config/legal.js` (hoy con email `info@projectshow.com`, dominio
  que no es el nuestro).
- **Código:** `resources/js/views/legal/*`, `views/panel/InstruccionesPage.vue`.

## 11. Estado del servicio
- **Entrada:** `GET /api/health`. **Código:** `HealthController.php`.
