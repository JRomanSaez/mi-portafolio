# Casos de uso — GeniusProjects (antes projshow)

Qué permite hacer la aplicación, caso por caso. Se actualiza en el mismo PR que añade o cambia un caso de uso.

**Qué es:** cada persona sube y muestra sus propios proyectos (ficha, funcionalidades, hitos, demos, infraestructura,
registro de cambios, preguntas abiertas) y los visitantes los siguen por correo.

**Diseño:** marca Genius (guía común en `genius-order/docs/BRAND.md`); clases del sistema de diseño en
`resources/css/brand.css` (`gp-btn`, `gp-card`, `gp-input`, `gp-pill`, `gp-progress`…), textos y colores de estados en
`resources/js/utils/mapper.ts` e iconos de línea en `views/components/icons/UiIcon.vue`.

**Arquitectura:** Laravel 12 (API JSON bajo `/api`, sesión web + Sanctum) y SPA en Vue 3 (`resources/js`) servida por
`resources/views/welcome.blade.php` para cualquier ruta. Capas descritas en `docs/ARCHITECTURE.md`. Aún sin módulos.

**Acceso a proyectos:** `app/Policies/ProjectPolicy.php`. Lo público lo ve cualquiera; ver lo privado, editar
(incluidas imagen y demos) y borrar, solo el dueño. A quien no es dueño se le responde 403 al modificar y 404 al
pedir un privado (no se revela que existe). Visibilidad tipada en `app/Enums/ProjectVisibility.php`.

> **Pendiente:** correo de producción por Brevo (en dev va a Mailpit, ver caso 9) y más tests de creación y cuenta.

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
  uno nuevo (renombrar), máx. 52 y único. Las listas (hitos, demos, funcionalidades, preguntas) se sincronizan con
  `UpdateProjectAction::syncChildren`: solo se actualizan elementos de este proyecto; un id de otro proyecto se trata
  como nuevo (antes se podía sobrescribir y quedarse un hito ajeno). Desde el editor no se cambia si una pregunta
  está resuelta (eso es del debate, caso 13); borrar una pregunta borra sus respuestas.
- **Editor:** funcionalidades e hitos en lista con buscador y el formulario del elegido al lado (uno cada vez,
  `project-editor/ListDetailEditor.vue`); los módulos de una funcionalidad se editan como pastillas (Intro o coma).
- **Pasos:** actualiza la ficha y sincroniza hitos, demos, infraestructura (grafo Vue Flow) y funcionalidades en una
  transacción; programa el aviso a suscriptores con 2 h de retraso (caso 9).
- **Si falla:** registra el error con `request_id` y responde 422 con ese id.
- **Código:** `ProjectController::update`, `UpdateProjectAction.php`, `Dtos/UpdateProjectData.php`.
- **Tests:** `tests/Feature/Projects/ProjectAuthorizationTest.php` (dueño, ajeno, invitado, slug del cuerpo),
  `ProjectUpdateTest.php` (sincronizar listas, ids ajenos, estado de las preguntas).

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
- **Qué se ve:** en la ficha, cabecera (portada o iniciales, estado, visibilidad, versión, progreso), indicadores
  (funcionalidades, hitos completados, última actualización) y pestañas Resumen (descripción, siguiente hito y estado
  del debate), Funcionalidades (lista con detalle al lado —encima en móvil—, filtros en pastillas por tipo y módulo, búsqueda, flechas del teclado, `?f=<id>` para enlazar una; en el detalle, sus demos), Hitos (línea de tiempo),
  Infraestructura, Demos, Debate (caso 13) y Registro. `?tab=debate` abre directamente esa pestaña. En el panel, «Tu panel» cuenta tus proyectos reales por estado y «Mis proyectos»
  los busca y filtra por estado.
- **Demos:** una demo puede ilustrar una funcionalidad (`demos.feature_id`, solo de ese mismo proyecto; se elige en el
  editor de demos) y entonces sale también en su detalle. Los borradores solo se envían al dueño. Se abren en
  `DemoModal` (vídeo, imagen o enlace).
- **Formato:** las fechas de hitos viajan como día (`Y-m-d`, sin zona horaria) para que no salga el día anterior.
- **Reglas:** `show` devuelve un privado solo a su dueño (sesión leída del guard de Sanctum aunque la ruta sea
  pública); a los demás, 404.
- **Tests:** `ProjectAuthorizationTest` (privado oculto a invitados y ajenos, visible al dueño; público a invitados),
  `ProjectShowTest` (fechas de hitos, preguntas abiertas, borradores de demos solo al dueño).
- **Respuesta:** incluye `viewer` (`is_owner`, `can_reply`) según quién mira, para que la SPA muestre sus acciones.

## 8. Contar visitas
- **Entrada:** la ficha pública llama a `POST /api/projects/{slug}/view` con la cabecera `X-Session-Token`.
- **Pasos:** guarda el hash SHA-256 del token una vez por proyecto (`insertOrIgnore` sobre índice único).
- **Reglas:** solo proyectos públicos; sin token → 422.
- **Código:** `ProjectViewController.php`, `RecordProjectViewAction.php`, `Models/ProjectView.php`.
- **Tests:** ninguno.

## 9. Seguir un proyecto y recibir avisos
- **Quién / para qué:** visitante que quiere enterarse de las novedades de un proyecto público.
- **Entrada:** botón «Seguir» → `POST /api/projects/{slug}/subscribe` (202); enlaces del correo
  `GET /api/subscriptions/confirm/{token}` y `GET /api/unsubscribe/{token}`; envío automático tras editar (caso 4).
- **Pasos (doble confirmación):**
  1. Alta sin confirmar por (proyecto, email normalizado) y se encola `SubscriptionConfirmationMail` con el enlace.
  2. Al pulsarlo se guarda `confirmed_at` y se vuelve a la ficha con `?subscribed=1` (aviso y botón «Siguiendo»).
  3. Al editar el proyecto se encola `SendProjectUpdateNotificationJob` (único por proyecto durante 2 h, 3 intentos),
     que manda `ProjectUpdateMail` solo a los confirmados y solo si el proyecto sigue siendo público.
  4. La baja borra la suscripción y vuelve a la ficha con `?unsubscribed=1`.
- **Reglas:** responde siempre igual (no revela si el email ya seguía el proyecto); no reenvía la confirmación antes de
  10 min (`ProjectSubscriptionService::CONFIRMATION_RESEND_MINUTES`); las altas sin confirmar se borran a los 7 días
  (`ProjectSubscriber::UNCONFIRMED_TTL_DAYS`, `model:prune` diario); solo proyectos públicos (si no, 404). Las
  suscripciones anteriores a la doble confirmación se migraron como confirmadas.
- **Límites:** 5/min por IP y 10/h por email al seguir; 20/min por IP en los enlaces del correo (caso 12).
- **Si falla:** el correo de confirmación va por cola con 3 intentos; un aviso fallido se registra y sigue con el
  resto (no se reintenta ese destinatario). Enlace con token inexistente → portada con `?subscription_error=not_found`.
- **Entorno:** la cola (`QUEUE_CONNECTION=database`) necesita un worker (`php artisan queue:work`); en dev es el
  servicio `queue` del compose y el correo va a Mailpit (`dev-mailpit`, usuario SMTP `genius-projects`).
  `model:prune` necesita el planificador (`schedule:run`), que en dev aún no corre.
- **Código:** `ProjectSubscriptionController.php`, `Requests/SubscribeToProjectRequest.php`,
  `Services/ProjectSubscriptionService.php`, `Repositories/*ProjectSubscriber*`, `Domain/ProjectSubscriberEntity.php`,
  `Models/ProjectSubscriber.php`, `Jobs/SendProjectUpdateNotificationJob.php`, `Mail/SubscriptionConfirmationMail.php`,
  `Mail/ProjectUpdateMail.php`, `resources/views/emails/*` (plantilla común `layout`),
  `components/FollowProjectButton.vue`, `layouts/ProjectPage.vue`.
- **Tests:** `tests/Feature/Projects/ProjectSubscriptionTest.php`.

## 10. Páginas legales e instrucciones
- **Entrada:** SPA `/aviso-legal`, `/terminos-y-condiciones`, `/politica-privacidad`, `/politica-cookies`,
  `/panel/instrucciones`.
- **Configuración:** titular y datos en `resources/js/config/legal.js` (hoy con email `info@projectshow.com`, dominio
  que no es el nuestro).
- **Código:** `resources/js/views/legal/*`, `views/panel/InstruccionesPage.vue`.

## 11. Estado del servicio
- **Entrada:** `GET /api/health`. **Código:** `HealthController.php`.

## 12. Límites de peticiones
- **Para qué:** frenar fuerza bruta, spam de correos y abuso de rutas abiertas o costosas.
- **Dónde:** `AppServiceProvider::configureRateLimits()`; responden 429 con «Demasiados intentos. Espera un momento y
  vuelve a probarlo.».
- **Límites:** `auth` 10/min por IP (login, registro, recuperar y restablecer contraseña; el login además 5 intentos
  por email en `LoginRequest`); `subscribe` 5/min por IP y 10/h por email; `email-links` 20/min por IP;
  `project-views` 60/min por IP; `uploads` 30/min por usuario.
- **Tests:** `ProjectSubscriptionTest::test_subscribe_is_rate_limited_per_ip`, `tests/Feature/Auth/AuthRateLimitTest.php`.

## 13. Debate de las preguntas abiertas
- **Quién / para qué:** el dueño deja preguntas por decidir; cualquier usuario con cuenta que pueda ver el proyecto
  opina; el dueño elige la respuesta que la resuelve.
- **Entrada:** editor → pestaña «Preguntas» (crear, editar, borrar; se guarda con el proyecto, caso 4). Ficha →
  pestaña «Debate»: `POST /api/projects/{slug}/questions/{id}/replies`, `DELETE …/replies/{reply}`,
  `POST …/resolve` (`reply_id` opcional) y `DELETE …/resolve` (reabrir). Todas con sesión.
- **Pasos:** responder crea la respuesta y encola `QuestionReplyMail` al dueño (no si responde él). Resolver pone la
  pregunta en `closed` con la respuesta elegida y la fecha; ya no admite respuestas. Reabrir lo deshace.
- **Reglas:** responder exige ver el proyecto (un privado ajeno da 404) y que la pregunta esté abierta
  (`QuestionClosedException`, 422). La pregunta y la respuesta elegida tienen que ser de ese proyecto y esa pregunta.
  Resolver y reabrir, solo el dueño (403). Borrar una respuesta, su autor o el dueño (`QuestionReplyPolicy`).
  Respuestas de 2 a 2000 caracteres. Las respuestas muestran nombre y usuario del autor, nunca el correo.
- **Límites:** 5 respuestas por minuto y 50 al día por usuario (`throttle:replies`).
- **Si falla:** el correo al dueño va por cola con 3 intentos. Resolver, reabrir y borrar quedan en el log
  (`Debate:*`, con quién lo hizo).
- **Código:** `Http/Controllers/Api/ProjectDiscussionController.php`, `Dto/QuestionResponse.php`,
  `Requests/ReplyToQuestionRequest.php`, `Requests/ResolveQuestionRequest.php`,
  `Services/Projects/Discussion/ProjectDiscussionService.php`, `Models/QuestionReply.php`, `Models/OpenQuestion.php`,
  `Enums/QuestionStatus.php`, `Exceptions/QuestionClosedException.php`, `Policies/QuestionReplyPolicy.php`,
  `Mail/QuestionReplyMail.php`, `resources/views/emails/question-reply.blade.php`,
  `components/tabs/ProjectDebateTab.vue`, `project-editor/QuestionsEditor.vue`.
- **Tests:** `tests/Feature/Projects/ProjectDiscussionTest.php`.
