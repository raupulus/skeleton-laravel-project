# Módulo: Panel Usuario (Filament)

*Última actualización: 2026-11-21*

> Panel de usuario en `/panel` con edición de perfil personal y gestión de tokens API propios.

---

## Objetivo y funcionalidad

El panel de usuario es un área privada destinada a todos los usuarios registrados de la plataforma, independientemente de su rol. Su objetivo es ofrecer a cada usuario un espacio propio donde pueda gestionar su información personal y sus credenciales de acceso a la API, sin necesidad de acceso al panel de administración.

El panel se construye con Filament 5 y se accede en `/panel`. Incluye dos páginas principales:

1. **Mi Perfil (EditProfile)**: permite al usuario editar su nombre, foto de avatar y contraseña. El email se muestra como campo de solo lectura para evitar cambios accidentales. Al guardar, se muestra una notificación de confirmación.

2. **Tokens API (ApiTokens)**: permite al usuario crear, listar y eliminar tokens de acceso a la API REST (Laravel Sanctum). El token generado se muestra una sola vez tras la creación. Los tokens revocados dejan de funcionar inmediatamente.

El dashboard incluye un widget de bienvenida que muestra el nombre del usuario, el número de tokens API activos y enlaces rápidos a las dos páginas del panel. El acceso solo requiere que la cuenta esté activa (`is_active = true`), sin restricción por rol.

---

## Resumen

El panel de usuario es un área privada accesible para cualquier usuario activo (independientemente de su rol). Ofrece dos páginas: edición del perfil personal (nombre, avatar, contraseña) y gestión de tokens API (listar, crear, eliminar). Incluye un widget de bienvenida en el dashboard.

---

## Archivos principales

| Tipo | Ruta |
|------|------|
| Panel Provider | `app/Providers/Filament/PanelUserProvider.php` (`viteTheme`, `sidebarCollapsibleOnDesktop`, `emailVerification`, `unsavedChangesAlerts`, `EnsureUserIsActive`, enlaces de navegación) |
| Página - Perfil | `app/Filament/Panel/Pages/EditProfile.php` |
| Página - Tokens | `app/Filament/Panel/Pages/ApiTokens.php` |
| Widgets | `WelcomeWidget`, `UserStatsWidget`, `RecentApiTokensWidget`, `LatestPostsWidget` (`app/Filament/Panel/Widgets/`) |
| Vistas | `resources/views/filament/panel/{pages,widgets}/` |

---

## Página: Mi Perfil (`EditProfile`)

**Ruta de menú**: Mi Perfil | **Icono**: `heroicon-o-user`

### Campos del formulario

| Campo | Tipo | Editable | Descripción |
|-------|------|:---:|-------------|
| `avatar` | `ImageCropField::make4x3('avatar', 'avatars')` | ✅ | Foto de perfil con recorte 4:3, directorio `avatars` |
| `name` | TextInput | ✅ | Nombre del usuario (máx. 255 caracteres) |
| `email` | TextInput (email) | ❌ (disabled) | Email, solo lectura |
| `current_password` | TextInput (password, revealable) | ✅ | Contraseña actual obligatoria (`requiredWith('password')`, regla `current_password`) para cambiar la contraseña |
| `password` | TextInput (password, revealable) | ✅ | Nueva contraseña (`Password::defaults()`, `confirmed`, máx. 128). Al cambiarla revoca todos los tokens activos en `DB::transaction()` |
| `password_confirmation` | TextInput (password, revealable) | ✅ | Confirmación de la nueva contraseña |

Al guardar, se muestra notificación: «Perfil actualizado correctamente.»

El formulario se divide en dos secciones (`Información personal` y `Seguridad y contraseña`) e incluye una sección colapsable **Zona de peligro** para que el usuario pueda desactivar y eliminar lógicamente su propia cuenta tras confirmar su contraseña actual (revocando todos sus tokens y protegiendo al último `superadmin` activo del sistema).

---

## Página: Tokens API (`ApiTokens`)

**Ruta de menú**: Tokens API | **Icono**: `heroicon-o-key`

### Funcionalidades

| Acción | Descripción |
|--------|-------------|
| **Listar** | Tabla (y tarjetas móviles `md:hidden`) con nombre, alcances, última vez usado y fecha de creación de cada token |
| **Crear** | Campo de nombre + selector de alcances (`TokenAbility`) + botón. El token generado se muestra **una sola vez** |
| **Eliminar** | Botón por token con modal nativo de confirmación (`<x-filament::modal id="confirm-delete-token">`). Revocación inmediata e irreversible |

### Propiedades Livewire

- `$tokenName` — Nombre del token a crear
- `$selectedAbilities` — Alcances acotados del token (`content:read`, `profile:read` vía `TokenAbility::personalTokenValues()`)
- `$plainTextToken` — Token en texto plano, solo visible tras la creación (se limpia al eliminar un token)
- `tokens()` (computed `#[Computed]`) — Lista de tokens del usuario ordenados por fecha desc

### Notas de implementación

- El método `tokens()` usa el atributo `#[Computed]` de Livewire v3.
- La validación exige alcances válidos (`TokenAbility::personalTokenValues()`) y aplica cuota atómica de 20 tokens activos (`CreateUserTokenAction`).
- El botón "Crear" queda deshabilitado mientras se procesa la petición (`wire:loading.attr`) y usa áreas táctiles `≥ 44×44px` con tarjetas adaptadas a móvil (`md:hidden`).
- La confirmación de revocación se gestiona mediante modal nativo Filament (`<x-filament::modal id="confirm-delete-token">`), eliminando el `confirm()` nativo del navegador.
- Al pulsar Enter en el campo de nombre también se dispara la creación (`wire:keydown.enter`).
- La columna «Último uso» muestra la fecha de `last_used_at` o «Nunca» si el token no se ha usado aún.

---

## Widgets del Dashboard (`/panel`)

1. **`WelcomeWidget`** (`columnSpan = 'full'`): cabecera con avatar/iniciales, nombre, correo, badges de rol y verificación, antigüedad y accesos rápidos (`Mi Perfil`, `Tokens API`, `Documentación API`, `Ir a la web`, `Salir`).
2. **`UserStatsWidget`** (`StatsOverviewWidget`): 3 tarjetas KPI con estado de cuenta, cuota de tokens activos (`X / 20`) y última actividad API (`last_used_at`).
3. **`RecentApiTokensWidget`** (media columna): últimos 5 tokens personales con alcances, último uso, caducidad y accesos rápidos.
4. **`LatestPostsWidget`** (media columna): últimos 4 artículos publicados del blog con categorías, fecha y enlace al artículo.

---

## Acceso

Controlado por `User::canAccessPanel(Panel $panel)`:

```php
// Para el panel de usuario, solo se requiere cuenta activa
return $this->is_active;
```

Cualquier usuario (`superadmin`, `admin`, `user`) con `is_active = true` y email verificado (`PanelUserProvider::emailVerification()`) puede acceder.

---

> Creado: 2026-08-26 · Última revisión: 2026-11-21
