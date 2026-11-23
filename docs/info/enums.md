# Módulo: Enums

*Última actualización: 2026-11-23*

> Enumeraciones PHP 8.5 backed que definen constantes del sistema: roles de usuario, estados de contenido, estados de email, tipos de configuración y alcances Sanctum.

---

## Resumen

La plataforma usa cinco enums PHP 8.5 (`string`-backed) para tipado estricto y consistencia. Los enums mostrados en UI incorporan `label(): string` traducible vía `lang/{es,en}/filament.php`.

---

## Role

**Archivo**: `app/Enums/Role.php`

| Case | Value | `label()` (ES / EN) | `isAdmin()` |
|------|-------|---------------------|:-----------:|
| `SuperAdmin` | `superadmin` | Super Administrador / Super Administrator | ✅ |
| `Admin` | `admin` | Administrador / Administrator | ✅ |
| `User` | `user` | Usuario / User | ❌ |

**Cast en `User`**: `'role' => Role::class`

---

## ContentStatus

**Archivo**: `app/Enums/ContentStatus.php`

| Case | Value | `label()` (ES / EN) | Color Filament |
|------|-------|---------------------|----------------|
| `Draft` | `draft` | Borrador / Draft | `warning` |
| `Published` | `published` | Publicado / Published | `success` |

---

## EmailStatus

**Archivo**: `app/Enums/EmailStatus.php`

| Case | Value | `label()` (ES / EN) | Color Filament |
|------|-------|---------------------|----------------|
| `Sent` | `sent` | Enviado / Sent | `success` |
| `Failed` | `failed` | Fallido / Failed | `danger` |

---

## SettingType

**Archivo**: `app/Enums/SettingType.php`

Define los tipos de campo soportados por el recurso `SettingResource` para renderizar dinámicamente el control de edición y limpiar imágenes obsoletas:

- `Text` (`text`)
- `Textarea` (`textarea`)
- `Image` (`image`)
- `Number` (`number`)
- `Boolean` (`boolean`)
- `Json` (`json`)

**Cast en `Setting`**: `'type' => SettingType::class`

---

## TokenAbility

**Archivo**: `app/Enums/TokenAbility.php`

Define los alcances (abilities) autorizados para tokens personales Sanctum bajo el principio de mínimo privilegio:

| Case | Value | Descripción | Asignación permitida |
|------|-------|-------------|----------------------|
| `Session` | `session` | Token de sesión (`login`/`register`); permite administrar otros tokens | ❌ (solo sesión) |
| `ContentRead` | `content:read` | Lectura de contenido público | ✅ (`personalTokenValues()` y `adminPersonalTokenValues()`) |
| `ContentWrite` | `content:write` | Ingesta, edición, borrado lógico de contenidos y gestión de media (`/api/v1/content/*`) | 🔐 Solo `admin`/`superadmin` activos (`adminPersonalTokenValues()`) |
| `ProfileRead` | `profile:read` | Lectura del perfil propio (`/api/v1/auth/user`) | ✅ (`personalTokenValues()` y `adminPersonalTokenValues()`) |

> **Helper de autorización**: `TokenAbility::allowedPersonalValuesFor(?User $user)` devuelve los alcances permitidos según el rol y estado activo del usuario.

---

> Creado: 2026-11-01 · Última revisión: 2026-11-23
