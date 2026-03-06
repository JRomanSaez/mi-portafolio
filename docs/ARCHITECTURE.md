# Arquitectura y directrices del proyecto

Este documento recoge las directrices de arquitectura que se aplican (o se desea aplicar) al proyecto, para poder referenciarlas en planes y tareas.

## Capas

- **Controller**: recibe HTTP, valida entrada, delega en la capa de servicio y devuelve respuesta. No debe contener lógica de negocio ni acceso directo a modelos Eloquent de dominio (salvo lecturas simples como “buscar proyecto por slug” para enrutar).
- **Service Layer (capa de servicio)**: lógica de negocio y orquestación. Usa repositorios (inyectados por interfaz) para persistencia. No conoce Eloquent directamente; trabaja con entidades de dominio o DTOs.
- **Repository**: abstrae el acceso a datos. Se define una **interfaz** en `App\Repositories` y una **implementación** (p. ej. `App\Repositories\Eloquent\*`) que usa el modelo Eloquent. El controlador y el servicio dependen de la interfaz, no de la implementación.
- **Entity / Domain**: clases PHP puras (getters/setters o readonly) que representan conceptos de negocio, sin dependencias de framework. Los repositorios mapean entre Model ↔ Entity.

## Patrón Repository en Laravel

- **Interfaz**: `App\Repositories\<Nombre>RepositoryInterface` con métodos como `find`, `findByX`, `save`, `delete`, etc.
- **Implementación**: `App\Repositories\Eloquent\Eloquent<Nombre>Repository` que implementa la interfaz y usa el modelo `App\Models\<Nombre>`.
- **Registro**: en `AppServiceProvider::register()` se hace `$this->app->bind(Interfaz::class, Implementacion::class)`.
- Los **Actions** (casos de uso muy acotados) pueden vivir en la capa de servicio o llamar a repositorios; si crecen, es preferible mover la lógica a un Service que use repositorios.

## Cómo añadir más directrices al plan

1. **Editar el archivo del plan**  
   Los planes de Cursor suelen estar en `.cursor/plans/` o en la ruta que te haya dado el asistente (p. ej. `views_&_subscriptions_*.plan.md`). Puedes abrirlo y añadir una sección nueva, por ejemplo:
   - **Directrices de implementación**: Service Layer como capa intermedia entre controladores, acciones y repositorio; nuevo dominio = Entity + Repository (interface + implementación Eloquent); diagrama de clases en draw.io.

2. **Referenciar este doc en el plan**  
   En el plan puedes poner: “Ver además `docs/ARCHITECTURE.md` para Service Layer, Repository y convenciones.”

3. **Pedir al asistente que actualice el plan**  
   Puedes decir: “Incorpora al plan que debe usarse Service Layer y patrón Repository como en ARCHITECTURE.md, y que se genere un diagrama draw.io de clases.” El asistente puede proponer el texto para que tú lo pegues en el plan o, si las instrucciones lo permiten, editar el plan.

4. **Reglas de Cursor (`.cursor/rules`)**  
   Para que todas las tareas futuras sigan las mismas directrices, puedes crear o editar una regla en `.cursor/rules` que diga: “En este proyecto se usa Service Layer entre controladores y repositorios; cada agregado/entidad de dominio tiene su Repository (interfaz + implementación Eloquent) y, si aplica, una Entity con getters/setters.”

Así puedes incluir en el plan (o en la arquitectura) el uso de Service Layer, Repository y la generación del diagrama draw.io de clases.
