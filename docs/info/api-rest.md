# Módulo: API REST

*Última actualización: 2026-11-23*

> API RESTful versionada en `/api/v1` con endpoints públicos para contenido, autenticación vía Sanctum, gestión de tokens, ingesta de contenidos en Markdown nativo y documentación automática con Scribe.

---

## Objetivo y funcionalidad

La API REST permite que aplicaciones externas (apps móviles, SPAs, integraciones de terceros, automatizaciones) interactúen con la plataforma de forma programática. Su objetivo es exponer el contenido público y las funcionalidades de autenticación mediante una interfaz HTTP estándar, versionada y documentada.

La API se estructura en tres grupos:

1. **Endpoints públicos** (sin autenticación): permiten consultar posts, páginas y categorías publicados. Útil para consumir el contenido del sitio desde aplicaciones frontend independientes o servicios de terceros.

2. **Endpoints de autenticación** (sin token): permiten registrar usuarios, iniciar sesión (obteniendo un token Bearer), solicitar restablecimiento de contraseña y completar el reset. El token obtenido se usa para los endpoints autenticados.

3. **Endpoints autenticados** (Bearer token): permiten consultar los datos del usuario autenticado, cerrar sesión (revocar token) y gestionar tokens API personales (crear, listar, eliminar).

Los endpoints de autenticación tienen rate limiting para prevenir ataques de fuerza bruta. Las respuestas de usuario se filtran mediante `UserResource` para no exponer datos sensibles. La documentación se genera automáticamente con Scribe y es accesible en `/docs`.

---

## Resumen

La API REST permite a aplicaciones externas acceder al contenido (posts, páginas, categorías) sin autenticación, y gestionar la cuenta (registro, login, perfil, tokens) con autenticación Bearer token vía Laravel Sanctum. La documentación se genera automáticamente con Scribe y es accesible en `/docs`.

---

## Archivos principales

| Tipo | Ruta |
|------|------|
| Rutas | `routes/api.php` |
| Auth Controller | `app/Http/Controllers/Api/V1/AuthController.php` |
| Token Controller | `app/Http/Controllers/Api/V1/TokenController.php` |
| Post Controller | `app/Http/Controllers/Api/V1/PostApiController.php` |
| Page Controller | `app/Http/Controllers/Api/V1/PageApiController.php` |
| Category Controller | `app/Http/Controllers/Api/V1/CategoryApiController.php` |
| Tag Controller | `app/Http/Controllers/Api/V1/TagApiController.php` |
| Content Ingestion | `app/Http/Controllers/Api/V1/ContentIngestionApiController.php`, `ContentMediaApiController.php` |
| FormRequests | `app/Http/Requests/Api/V1/Auth/*`, `TokenCreateRequest.php`, `Content/*` |
| API Resources | `app/Http/Resources/` (`CategoryResource`, `ContentEntryResource`, `FileResource`, `SocialImageResource`, `PageResource`, `PostResource`, `TagResource`, `TokenResource`, `UserResource`) |
| Config Scribe | `config/scribe.php` (`throttle:60,1`, textos ES) |
| Respuestas y Envelope | `app/Support/ApiResponse.php`, `app/Http/Controllers/Api/BaseApiController.php` |
| Abilities Sanctum | `app/Enums/TokenAbility.php` |
| Acciones atómicas | `app/Actions/CreateUserTokenAction.php` |

---

## Endpoints

### Públicos (sin autenticación)

| Método | URI | Nombre | Descripción |
|--------|-----|--------|-------------|
| GET | `/api/v1/posts` | `api.v1.posts.index` | Listado paginado de posts publicados |
| GET | `/api/v1/posts/{slug}` | `api.v1.posts.show` | Detalle de un post por slug |
| GET | `/api/v1/pages` | `api.v1.pages.index` | Listado paginado de páginas publicadas |
| GET | `/api/v1/pages/{slug}` | `api.v1.pages.show` | Detalle de una página por slug |
| GET | `/api/v1/categories` | `api.v1.categories.index` | Listado de categorías activas |
| GET | `/api/v1/categories/{slug}` | `api.v1.categories.show` | Detalle de una categoría |
| GET | `/api/v1/tags` | `api.v1.tags.index` | Listado de etiquetas activas |
| GET | `/api/v1/tags/{slug}` | `api.v1.tags.show` | Detalle de una etiqueta |

### Autenticación (sin token)

| Método | URI | Nombre | Descripción |
|--------|-----|--------|-------------|
| POST | `/api/v1/auth/register` | `api.v1.auth.register` | Registro + token |
| POST | `/api/v1/auth/login` | `api.v1.auth.login` | Login + token |
| POST | `/api/v1/auth/forgot-password` | `api.v1.auth.forgot-password` | Enviar enlace de reset |
| POST | `/api/v1/auth/reset-password` | `api.v1.auth.reset-password` | Resetear contraseña |

### Autenticados (Bearer token)

| Método | URI | Nombre | Descripción |
|--------|-----|--------|-------------|
| GET | `/api/v1/auth/user` | `api.v1.auth.user` | Datos del usuario autenticado |
| POST | `/api/v1/auth/logout` | `api.v1.auth.logout` | Revocar token actual |
| GET | `/api/v1/user/tokens` | `api.v1.tokens.index` | Listar tokens propios |
| POST | `/api/v1/user/tokens` | `api.v1.tokens.store` | Crear nuevo token |
| DELETE | `/api/v1/user/tokens/{tokenId}` | `api.v1.tokens.destroy` | Eliminar token (`whereNumber`, HTTP `204`) |

### Ingesta de Contenidos (`content:write` + Administrador Activo)

Ver contrato completo y ejemplos copiables en [content-ingestion-api.md](content-ingestion-api.md):
- `GET /api/v1/content/collections`, `POST /api/v1/content/media` (`throttle:30,1`, admite `deduplicate`), `GET /api/v1/content/media/{file}`, `PATCH /api/v1/content/media/{file}` (`throttle:30,1`), `POST /api/v1/content/media/{file}/replace` (`throttle:30,1`), `DELETE /api/v1/content/media/{file}` (`throttle:30,1`), `GET /api/v1/content/{collection}` (listado paginado de sincronización), `GET /api/v1/content/{collection}/{slug}`, `POST /api/v1/content/{collection}` (`409` si existe), `PUT/PATCH /api/v1/content/{collection}/{slug}` y `DELETE /api/v1/content/{collection}/{slug}`.

---

## Autenticación

Mediante la cabecera `Authorization: Bearer {token}` con alcances mínimos (`App\Enums\TokenAbility`):

- **Tokens de sesión (`session`)**: emitidos por `login` y `register`; permiten consultar el perfil y crear/listar/revocar tokens personales (`/api/v1/user/tokens`).
- **Tokens personales (`content:read`, `profile:read`)**: alcances acotados creados por el usuario; nunca pueden escalar para gestionar otros tokens (`403 Forbidden`).
- **Cuota y limpieza atómica**: máximo 20 tokens activos por usuario con bloqueo `lockForUpdate` y poda previa de expirados en `CreateUserTokenAction`.
- **Ocultación de campos internos**: los Resources (`UserResource`, `PostResource`, `PageResource`, `CategoryResource`) omiten `user_id`/`deleted_at`/`role` y exponen `image_url` / `avatar_url`.
- **Cuentas inactivas**: `AuthController::login()` devuelve `auth.failed` genérico en tiempo constante para evitar oráculos de contraseña.

---

## Rate Limiting

Todos los grupos de endpoints de la API v1 cuentan con rate limiting configurado en `routes/api.php`:

| Grupo / Endpoint | Límite |
|----------|--------|
| `POST /api/v1/auth/register` | 5 peticiones/minuto (`throttle:5,1`) |
| `POST /api/v1/auth/login` | 10 peticiones/minuto (`throttle:10,1`) |
| `POST /api/v1/auth/forgot-password` | 3 peticiones/minuto (`throttle:3,1`) |
| `POST /api/v1/auth/reset-password` | 5 peticiones/minuto (`throttle:5,1`) |
| `GET /api/v1/auth/user`, `POST /api/v1/auth/logout` | 60 peticiones/minuto (`throttle:60,1`) |
| Contenido público (`/posts`, `/pages`, `/categories`, `/tags`) | 60 peticiones/minuto (`throttle:60,1`) |
| Gestión de tokens (`/api/v1/user/tokens/*`) | 20 peticiones/minuto (`throttle:20,1`) |
| Media de ingesta (`/api/v1/content/media*`) | 30 peticiones/minuto (`throttle:30,1`) |
| Entradas y colecciones (`/api/v1/content/{collection}*`, `/collections`) | 60 peticiones/minuto (`throttle:60,1`) |

---

## Formato de respuesta (Envelope JSON uniforme)

Todas las respuestas JSON siguen la estructura estandarizada por `App\Support\ApiResponse`:

```json
{
    "success": true,
    "message": "Sesión iniciada correctamente.",
    "data": {
        "user": { "id": 1, "name": "Juan", "email": "juan@example.com", "avatar_url": null },
        "token": "1|abc123..."
    },
    "meta": null
}
```

- En `DELETE /api/v1/user/tokens/{tokenId}`, la respuesta exitosa es HTTP `204 No Content`.
- Ante errores `401`, `403`, `404`, `405`, `422` y `429` bajo `/api/*`, el manejador global devuelve JSON uniforme en español (`"success": false`) sin filtrar rutas ni namespaces de modelos (`App\Models\*`), preservando cabeceras HTTP estándar como `Allow` o `Retry-After`.

---

## Documentación Scribe (Sin Datos Reales)

Por seguridad, `config/scribe.php` mantiene **desactivados permanentemente** `ResponseCalls`, `databaseFirst` y `factoryCreate` (`models_source => ['factoryMake']`, `database_connections_to_transact => []`). Todos los endpoints de `app/Http/Controllers/Api/V1/` documentan sus respuestas mediante anotaciones `@response` sintéticas explícitas, por lo que Scribe jamás consulta la base de datos activa (ni siquiera si en local hay un volcado real). Además, `AppServiceProvider` bloquea la ejecución de `scribe:generate` cuando `APP_ENV=production` y `docs/deploys/deploy.sh` no lo invoca.

```bash
php artisan scribe:generate --force
# Accesible en: /docs (HTML), /docs.openapi (OpenAPI 3.0.3) y /docs.postman (Postman v2.1), con throttle:60,1 y sin fuentes externas
```

---

> Creado: 2026-08-26 · Última revisión: 2026-11-23
