# Módulo: Autenticación y Autorización

*Última actualización: 2026-11-23*

> Autenticación web con sesiones, autenticación API con Laravel Sanctum y alcances mínimos (`TokenAbility`, incluido `content:write` para ingesta), protección Google reCAPTCHA v3 y rate limiting, policies de autorización por modelo, middlewares (`SetLocale`, `SecurityHeaders`, `EnsureUserIsActive`, `EnsureUserIsActiveAdmin`) y guards de Filament.

---

## Objetivo y funcionalidad

El módulo de autenticación y autorización proporciona toda la infraestructura de seguridad y control de acceso de la plataforma:

1. **Autenticación web**: formularios HTML con sesiones (`routes/auth.php`) para el acceso de usuarios al frontend y a los paneles Filament. Incluye registro, login (exigiendo `is_active = true`), recuperación y restablecimiento de contraseña, verificación de email y confirmación de contraseña.
2. **Autenticación API** (Laravel Sanctum): tokens Bearer personales para que aplicaciones externas consuman la API REST (`/api/v1`). Incluye registro, login, logout, recuperación de contraseña y gestión de tokens personales (crear, listar, revocar).
3. **Protección de formularios públicos**: todos los POST públicos aplican rate limiting (`throttle:10,1` en web) y validación invisible con Google reCAPTCHA v3 (`App\Rules\Recaptcha` + `<x-recaptcha-script>`).
4. **Autorización mediante Policies**: restringe por modelo y rol qué acciones están permitidas, protegiendo las cuentas `superadmin` frente a modificaciones de administradores regulares.

---

## Autenticación Web

### Vistas (`resources/views/auth/`)
- `login.blade.php` — Inicio de sesión (`<x-recaptcha-script action="login" />`)
- `register.blade.php` — Registro de cuenta (`<x-recaptcha-script action="register" />`)
- `forgot-password.blade.php` — Solicitar enlace de restablecimiento (`<x-recaptcha-script action="forgot_password" />`)
- `reset-password.blade.php` — Restablecer contraseña (`<x-recaptcha-script action="reset_password" />`)
- `verify-email.blade.php` — Verificación de email
- `confirm-password.blade.php` — Confirmar contraseña

### Rutas (`routes/auth.php`)

| Método | URI | Nombre | Middleware |
|--------|-----|--------|------------|
| GET | `/register` | `register` | `guest` |
| POST | `/register` | — | `guest`, `throttle:10,1` |
| GET | `/login` | `login` | `guest` |
| POST | `/login` | — | `guest`, `throttle:10,1` |
| GET | `/forgot-password` | `password.request` | `guest` |
| POST | `/forgot-password` | `password.email` | `guest`, `throttle:10,1` |
| GET | `/reset-password/{token}` | `password.reset` | `guest` |
| POST | `/reset-password` | `password.store` | `guest`, `throttle:10,1` |
| GET | `/verify-email` | `verification.notice` | `auth` |
| GET | `/verify-email/{id}/{hash}` | `verification.verify` | `auth`, `signed`, `throttle:6,1` |
| POST | `/email/verification-notification` | `verification.send` | `auth`, `throttle:6,1` |
| GET | `/confirm-password` | `password.confirm` | `auth` |
| POST | `/confirm-password` | — | `auth`, `throttle:6,1` |
| PUT | `/password` | `password.update` | `auth`, `throttle:6,1` |
| POST | `/logout` | `logout` | `auth` |

---

## Protección Google reCAPTCHA v3

- **Regla**: `App\Rules\Recaptcha` (`app/Rules/Recaptcha.php`).
  - Es una regla **implícita** (`public bool $implicit = true`): Laravel la ejecuta incluso si el campo `g-recaptcha-response` se omite o llega vacío en el POST.
  - **Omisión condicional**: si `RECAPTCHA_SITE_KEY` o `RECAPTCHA_SECRET_KEY` (`config('services.recaptcha.*')`) están vacías, la regla aprueba automáticamente para permitir desarrollo local y ejecución de tests sin llamadas externas.
  - Verifica contra `https://www.google.com/recaptcha/api/siteverify` que `success === true`, que `score >= config('services.recaptcha.min_score', 0.5)` (`RECAPTCHA_MIN_SCORE`) y que `action` coincida con la acción esperada (`contact`, `login`, `register`, `forgot_password`, `reset_password`).
- **Componente Blade**: `<x-recaptcha-script action="..." />` (`resources/views/components/recaptcha-script.blade.php`).
  - Solo renderiza el `<input type="hidden" name="g-recaptcha-response">` y el script de Google cuando ambas claves están configuradas.
  - Solicita el token justo en el evento `submit` del formulario (los tokens v3 caducan a los 2 minutos).

---

## Autenticación API (Sanctum)

### Controlador: `app/Http/Controllers/Api/V1/AuthController.php`

| Método | URI | Nombre | Auth | Throttle | Descripción |
|--------|-----|--------|:---:|----------|-------------|
| POST | `/api/v1/auth/register` | `api.v1.auth.register` | ❌ | `throttle:5,1` | Registra usuario y devuelve token |
| POST | `/api/v1/auth/login` | `api.v1.auth.login` | ❌ | `throttle:10,1` | Login (exige `is_active`) y devuelve token |
| POST | `/api/v1/auth/forgot-password` | `api.v1.auth.forgot-password` | ❌ | `throttle:3,1` | Envía enlace de reset |
| POST | `/api/v1/auth/reset-password` | `api.v1.auth.reset-password` | ❌ | `throttle:5,1` | Resetea la contraseña |
| GET | `/api/v1/auth/user` | `api.v1.auth.user` | ✅ (`ability:session,profile:read`) | `throttle:60,1` | Datos del usuario autenticado (`UserResource`) |
| POST | `/api/v1/auth/logout` | `api.v1.auth.logout` | ✅ | `throttle:60,1` | Revoca el token actual |

### Gestión de Tokens API (`app/Http/Controllers/Api/V1/TokenController.php`)

Requiere `auth:sanctum`, `ability:session` y `throttle:20,1`:

| Método | URI | Nombre | Descripción |
|--------|-----|--------|-------------|
| GET | `/api/v1/user/tokens` | `api.v1.tokens.index` | Listar tokens del usuario |
| POST | `/api/v1/user/tokens` | `api.v1.tokens.store` | Crear nuevo token con alcances acotados |
| DELETE | `/api/v1/user/tokens/{tokenId}` | `api.v1.tokens.destroy` | Eliminar token (`204 No Content`) |

---

## Policies

Registradas en `app/Providers/AppServiceProvider.php` vía `Gate::policy()`:

| Policy | Modelo | Permisos |
|--------|--------|----------|
| `UserPolicy` | User | Ver/crear: `isActiveAdmin()`. Gestionar (`update`, `delete`, `restore`, `forceDelete`) cuentas `user`: `isActiveAdmin()`. Gestionar cuentas `admin` o `superadmin`: solo `isActiveSuperAdmin()`. Ningún usuario puede eliminarse a sí mismo (`$user->id !== $model->id`) |
| `PostPolicy` | Post | Acceso completo (incluyendo `restore` y `forceDelete`) a administradores activos (`isActiveAdmin()`) |
| `PagePolicy` | Page | Acceso completo a administradores activos (`isActiveAdmin()`) |
| `CategoryPolicy` | Category | Acceso completo a administradores activos (`isActiveAdmin()`) |
| `TagPolicy` | Tag | Acceso completo a administradores activos (`isActiveAdmin()`) |
| `FilePolicy` | File | Ver públicos para todos; ver privados si propietario o `isActiveAdmin()`. Editar/borrar/forzar borrado: creador o `isActiveSuperAdmin()`, protegiendo archivos de `superadmin` frente a `admin` (`canManage()`) |
| `SlidePolicy` | Slide | Acceso completo a administradores activos (`isActiveAdmin()`) |
| `SectionPolicy` | Section | Acceso completo a administradores activos (`isActiveAdmin()`) |
| `SettingPolicy` | Setting | Acceso a administradores activos (`isActiveAdmin()`); `SettingResource` protege `PROTECTED_KEYS` ocultando borrado y bloqueando cambio de `key` |
| `SentEmailPolicy` | SentEmail | Administradores activos (`isActiveAdmin()`), estrictamente solo lectura |

---

## Middlewares (`bootstrap/app.php` y paneles Filament)

### 1. `SetLocale` (`app/Http/Middleware/SetLocale.php`)
Añadido al grupo `web` y a los paneles Filament. Establece el idioma activo en cada petición según este orden de prioridad:
1. Parámetro de query `?lang=xx` (si está en `config('locales.available')`, y lo persiste en sesión).
2. Valor guardado en `session('locale')`.
3. Cabecera `Accept-Language` del navegador.
4. Fallback: `config('app.locale', 'es')`.

### 2. `SecurityHeaders` (`app/Http/Middleware/SecurityHeaders.php`)
Middleware global que inyecta cabeceras de seguridad en todas las respuestas HTTP:
- `X-Frame-Options: SAMEORIGIN`
- `X-Content-Type-Options: nosniff`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: camera=(), microphone=(), geolocation=()`
- `Cross-Origin-Opener-Policy: same-origin`
- `Cross-Origin-Resource-Policy: same-origin`
- `Content-Security-Policy-Report-Only` (compatible con Vite, Livewire, Filament y reCAPTCHA condicional)
- `Strict-Transport-Security: max-age=31536000; includeSubDomains` (en `production` sobre HTTPS)

### 3. `EnsureUserIsActive` (`app/Http/Middleware/EnsureUserIsActive.php`)
Verifica que el usuario autenticado permanece activo y no ha sido eliminado (`is_active && ! isDeleted()`). Si un administrador desactiva o elimina una cuenta con sesión o token activo, revoca el token Sanctum actual o invalida la sesión web y devuelve `403` JSON (API) o redirige al login (Web).

### 4. `EnsureUserIsActiveAdmin` (`app/Http/Middleware/EnsureUserIsActiveAdmin.php`)
Alias `admin.active` usado en `/api/v1/content/*` junto a `auth:sanctum` y `ability:content:write`. Comprueba que el usuario autenticado es administrador activo (`isActiveAdmin()`) y no está eliminado; en caso contrario devuelve `403` JSON (`messages.api_forbidden`).

---

## Guards de Filament (`User::canAccessPanel(Panel)`)

- **Panel Admin** (`/admin`): requiere `$this->is_active && $this->isAdmin()` (`superadmin` o `admin`).
- **Panel Usuario** (`/panel`): requiere `$this->is_active` (cualquier rol con cuenta activa; `PanelUserProvider` activa también `emailVerification()`).

---

## FormRequests (`app/Http/Requests/`)

- `Concerns/NormalizesEmailInput.php` — Trait compartido que normaliza `email` con `mb_strtolower(trim(...))` antes de validar.
- `Auth/LoginRequest.php` — Login web con rate limiter por email+IP, verificación `is_active => true` y `Recaptcha('login')`.
- `Auth/RegisterRequest.php` — Registro web con aceptación RGPD obligatoria (`privacy => ['required', 'accepted']`), normalización de email y `Recaptcha('register')`.
- `Auth/PasswordResetLinkRequest.php`, `Auth/ResetPasswordRequest.php`, `Auth/ConfirmPasswordRequest.php`, `Auth/UpdatePasswordRequest.php` — Flujos completos de recuperación, confirmación y cambio de contraseña.
- `Web/ContactRequest.php` — Formulario de contacto con aceptación RGPD, `Recaptcha('contact')` y mensajes traducidos (`lang/{es,en}/messages.php`).
- `Api/V1/Auth/LoginRequest.php`, `RegisterRequest.php`, `ForgotPasswordRequest.php`, `ResetPasswordRequest.php` — Endpoints de autenticación API.
- `Api/V1/TokenCreateRequest.php` — Creación de token personal Sanctum con validación de alcances (`TokenAbility::allowedPersonalValuesFor()`).
- `Api/V1/Content/{UploadContentMediaRequest,UpdateContentMediaRequest,ReplaceContentMediaRequest,BaseContentEntryRequest,StoreContentEntryRequest,UpdateContentEntryRequest}.php` — Contrato `/api/v1/content/*` con regla `ValidContentFile` y `bodyParameters()` para Scribe.

---

> Creado: 2026-11-01 · Última revisión: 2026-11-23
