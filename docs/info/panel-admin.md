# Módulo: Panel Admin (Filament)

*Última actualización: 2026-11-23*

> Panel de administración completo en `/admin` con CRUD de todos los modelos, dashboard con widgets y navegación organizada por grupos.

---

## Objetivo y funcionalidad

El panel de administración es la interfaz principal de gestión de toda la plataforma. Su objetivo es proporcionar a los administradores (roles `superadmin` y `admin`) un backend completo, intuitivo y funcional donde puedan gestionar todos los aspectos del sitio web sin necesidad de acceder al código.

El panel se construye con Filament 5 y se accede en `/admin`. Incluye Resources CRUD para cada modelo del sistema: usuarios, páginas, posts, categorías, slides, secciones, configuración y emails enviados. Los Resources están organizados en grupos de navegación temáticos (Contenido, Media, Frontend, Sistema) para facilitar la orientación.

El dashboard muestra widgets con métricas en tiempo real: tarjetas de estadísticas (usuarios activos, posts publicados, páginas publicadas, emails enviados), un gráfico de barras con la evolución de posts por mes y una tabla con los últimos emails enviados. Cada Resource ofrece listados con columnas configurables, búsqueda, filtros, ordenación, acciones de edición y formularios con tabs de traducción (ES/EN) para los modelos traducibles.

El acceso al panel está restringido por el método `canAccessPanel()` del modelo User, que verifica que el usuario tenga rol de administrador y cuenta activa. Las policies de cada modelo controlan adicionalmente qué acciones puede realizar cada rol.

---

## Resumen

El panel admin está construido con Filament 5 y se accede en `/admin`. Solo pueden acceder los usuarios con `role=admin` o `role=superadmin` que tengan `is_active=true`. Incluye Resources para gestionar Users, Pages, Posts, Categories, Slides, Sections, Settings y SentEmails, junto con widgets de dashboard (estadísticas, gráfico de posts, últimos emails).

---

## Archivos principales

| Tipo | Ruta |
|------|------|
| Panel Provider | `app/Providers/Filament/AdminPanelProvider.php` (`viteTheme`, `sidebarCollapsibleOnDesktop`, `brandName`, `favicon`) |
| Resources | `app/Filament/Admin/Resources/` |
| Pages | `app/Filament/Admin/Pages/` |
| Widgets | `app/Filament/Admin/Widgets/` |
| Componentes y concerns | `app/Filament/Components/ContentFormComponents.php`, `ImageCropField.php` (`makeFileRecord16x9`), `app/Filament/Concerns/SyncsCoverFileUpload.php` |

---

## Resources y Pages disponibles

| Resource / Page | Modelo / Destino | Grupo de navegación | Icono |
|----------|--------|:-------------------:|-------|
| `UserResource` | User | Sistema | `heroicon-o-users` |
| `PageResource` | Page | Contenido | `heroicon-o-document-text` |
| `PostResource` | Post | Contenido | `heroicon-o-newspaper` |
| `CategoryResource` | Category | Contenido | `heroicon-o-folder` |
| `TagResource` | Tag | Contenido | `heroicon-o-tag` |
| `SlideResource` | Slide | Media | `heroicon-o-photo` |
| `FileResource` | File | Media | `heroicon-o-folder-open` |
| `SectionResource` | Section | Frontend | `heroicon-o-squares-2x2` |
| `SettingResource` | Setting | Sistema | `heroicon-o-cog-6-tooth` |
| `SentEmailResource` | SentEmail | Sistema | `heroicon-o-envelope` |
| `ApiTokens` | `/admin/api-tokens` | Sistema | `heroicon-o-key` |

---

## Grupos de navegación

| Grupo | Resources / Pages |
|-------|-----------|
| **Contenido** | Páginas, Posts, Categorías, Etiquetas |
| **Media** | Slides, Archivos (`/admin/files`) |
| **Frontend** | Secciones |
| **Sistema** | Usuarios, Configuración, Tokens API (`/admin/api-tokens`), Emails Enviados |
| **Acciones** | Comandos (`/admin/commands`: Limpiar Caché, Regenerar Sitemap, Regenerar `llms.txt`), Ver Logs (`/admin/view-logs`) |

**Orden en el menú**: Contenido → Media → Frontend → Sistema → Acciones

---

## Configuración del panel

| Característica | Estado |
|---------------|--------|
| Alertas de cambios no guardados | ✅ Activado (`unsavedChangesAlerts`) |
| Búsqueda global | ✅ Todos los Resources (`User`, `Post`, `Page`, `Category`, `Slide`, `Section`, `Setting`, `SentEmail`) |
| Soft Deletes (papelera) | ✅ Con `TrashedFilter` y acciones restaurar/eliminar permanente con autorización individual en bulk |
| Tema Vite y colapsado | ✅ Tema compilado `resources/css/filament/admin/theme.css`, sidebar colapsable y protección `SettingResource::PROTECTED_KEYS` |
| Cambio de idioma | ✅ Selector ES/EN en menú de usuario |

---

## Dashboard Widgets

| Widget | Clase | Descripción | Orden |
|--------|-------|-------------|-------|
| `AccountWidget` | Filament nativo | Widget de bienvenida con logout | -3 |
| `LogDownloadWidget` | `App\Filament\Admin\Widgets\LogDownloadWidget` | Descarga rápida del último log de errores | -2 |
| `StatsOverviewWidget` | `App\Filament\Admin\Widgets\StatsOverviewWidget` | Tarjetas con: usuarios activos, posts publicados, páginas publicadas, emails enviados | 1 |
| `PostsChartWidget` | `App\Filament\Admin\Widgets\PostsChartWidget` | Gráfico de barras con posts creados por mes (últimos 6 meses) | 2 |
| `LatestEmailsWidget` | `App\Filament\Admin\Widgets\LatestEmailsWidget` | Tabla con los 5 últimos emails enviados | 3 |

---

## Detalle de cada Resource

---

### UserResource

**Archivo**: `app/Filament/Admin/Resources/UserResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `name` | TextColumn | Texto, buscable, ordenable |
| `email` | TextColumn | Texto, buscable, ordenable |
| `role` | TextColumn | Badge con color (`danger=superadmin`, `warning=admin`, `info=user`) |
| `is_active` | IconColumn | Booleano (✓/✗) |
| `created_at` | TextColumn | Fecha `d/m/Y`, ordenable |

**Campos del formulario**:

| Campo | Tipo | Obligatorio | Notas |
|-------|------|-------------|-------|
| `name` | TextInput | Sí | Máx. 255 caracteres |
| `email` | TextInput (email) | Sí | Único insensible a mayúsculas (`mb_strtolower(trim(...))`, ignora el propio registro en edición) |
| `password` | TextInput (password) | Solo en creación | Min. 8 chars, no se guarda si está vacío en edición |
| `role` | Select | Sí | Opciones del enum `Role` (`admin` y `superadmin` solo disponibles para un `superadmin`) |
| `avatar` | `ImageCropField::make4x3` | No | Imagen con recorte 4:3, directorio `avatars/` |
| `is_active` | Toggle | No | Por defecto: `true` |

**Filtros**:
- `role` — SelectFilter con opciones del enum Role
- `is_active` — TernaryFilter (sí/no/todos)
- `TrashedFilter` — Papelera

**Búsqueda**: `name`, `email`

**Acciones**: EditAction, DeleteAction, RestoreAction, ForceDeleteAction

**Particularidades**:
- En `UserResource::getEloquentQuery()`, un `admin` solo visualiza cuentas con rol `user` (no puede ver, editar, eliminar ni restaurar a otros `admin` ni `superadmin`)
- Solo un `superadmin` puede gestionar cuentas `admin`/`superadmin`, y ningún usuario puede eliminarse a sí mismo (`$user->id !== $model->id`)

---

### PostResource

**Archivo**: `app/Filament/Admin/Resources/PostResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `slug` | TextColumn | Texto, buscable, ordenable (toggleable oculto por defecto) |
| `title` | TextColumn | Texto del idioma activo, buscable, `wrap()` + tooltip |
| `user.name` | TextColumn | Autor, ordenable, toggleable |
| `categories.name` | TextColumn | Etiquetas de categorías asociadas |
| `status` | TextColumn | Badge con color según `ContentStatus` (`draft` = warning, `published` = success) |
| `is_active` | IconColumn | Booleano |
| `featured` | IconColumn | Booleano |
| `published_at` | TextColumn | Fecha `d/m/Y`, ordenable |

**Campos del formulario** (usando `ImageCropField` y `ContentFormComponents`):

| Campo | Tipo | Obligatorio | Idiomas / Notas |
|-------|------|-------------|-----------------|
| `cover_file_id` | `ImageCropField::makeFileRecord16x9` | No | Portada 16:9 polimórfica en `files` (`SyncsCoverFileUpload` en `CreatePost`/`EditPost`) |
| `title` | TextInput | Sí (ES) | ES, EN |
| `content` | `MarkdownEditor` | No | ES, EN (almacena Markdown nativo vía `SanitizesHtmlContent`) |
| `excerpt` | Textarea | No | ES, EN |
| `seo_title` | TextInput | No | ES, EN (sección SEO colapsable) |
| `seo_description` | Textarea | No | ES, EN (sección SEO colapsable) |
| `seo_keywords` | TextInput | No | ES, EN (sección SEO colapsable) |
| `slug` | TextInput | No | Único, normalizado con `Str::slug()` (auto-generado desde título si vacío) |
| `type` | TextInput | No | Tipo editorial opcional (máx. 64 caracteres) |
| `status` | Select | Sí | Opciones del enum `ContentStatus` (`draft`, `published`) |
| `categories` | Select múltiple | No | Relación many-to-many con Category y creación rápida segura (`createOptionForm`) |
| `tags` | Select múltiple | No | Relación polimórfica con Tag y creación rápida segura |
| `is_active` | Toggle | No | Por defecto: `true` |
| `featured` | Toggle | No | Por defecto: `false` |
| `published_at` | DateTimePicker | No | Fecha/hora de publicación (fechas futuras se ocultan en público) |

**Búsqueda**: `slug`, `title`

**Acciones**: EditAction, DeleteAction, RestoreAction, ForceDeleteAction (y acciones masivas con autorización por registro)

**Particularidades**:
- Tabs de traducción: pestaña "Español" y pestaña "English"
- `user_id` (autor) se auto-asigna vía trait `BelongsToUser`, NO aparece en el formulario
- Los campos traducibles se almacenan como JSON en la BD

---

### PageResource

**Archivo**: `app/Filament/Admin/Resources/PageResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `slug` | TextColumn | Texto, buscable, ordenable (toggleable oculto por defecto) |
| `title` | TextColumn | Texto del idioma activo, buscable, `wrap()` + tooltip |
| `user.name` | TextColumn | Autor, ordenable, toggleable |
| `categories.name` | TextColumn | Etiquetas de categorías asociadas |
| `status` | TextColumn | Badge con color (`ContentStatus`) |
| `is_active` | IconColumn | Booleano |
| `featured` | IconColumn | Booleano (las páginas dinámicas destacadas aparecen en el footer) |
| `published_at` | TextColumn | Fecha `d/m/Y`, ordenable |

**Campos del formulario** (usando `ImageCropField` y `ContentFormComponents`):

| Campo | Tipo | Obligatorio | Idiomas / Notas |
|-------|------|-------------|-----------------|
| `cover_file_id` | `ImageCropField::makeFileRecord16x9` | No | Portada 16:9 polimórfica en `files` (`SyncsCoverFileUpload` en `CreatePage`/`EditPage`) |
| `title` | TextInput | Sí (ES) | ES, EN |
| `content` | `MarkdownEditor` | No | ES, EN (almacena Markdown nativo vía `SanitizesHtmlContent`) |
| `excerpt` | Textarea | No | ES, EN |
| `seo_title` | TextInput | No | ES, EN (sección SEO colapsable) |
| `seo_description` | Textarea | No | ES, EN (sección SEO colapsable) |
| `seo_keywords` | TextInput | No | ES, EN (sección SEO colapsable) |
| `slug` | TextInput | No | Único, normalizado con `Str::slug()` |
| `type` | TextInput | No | Tipo editorial opcional (máx. 64 caracteres) |
| `status` | Select | Sí | `ContentStatus` (`draft` / `published`) |
| `categories` | Select múltiple | No | Relación many-to-many con Category y creación rápida segura |
| `tags` | Select múltiple | No | Relación polimórfica con Tag y creación rápida segura |
| `is_active` | Toggle | No | Por defecto: `true` |
| `featured` | Toggle | No | Por defecto: `false` |
| `published_at` | DateTimePicker | No | Fecha de publicación |

**Filtros**:
- `status` — SelectFilter con opciones del enum `ContentStatus`
- `TrashedFilter` — Papelera

**Búsqueda**: `slug`, `title`

**Acciones**: EditAction, DeleteAction, RestoreAction, ForceDeleteAction

**Particularidades**:
- `user_id` se auto-asigna vía trait `BelongsToUser`

---

### CategoryResource

**Archivo**: `app/Filament/Admin/Resources/CategoryResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `slug` | TextColumn | Texto, ordenable |
| `name` | TextColumn | Texto del idioma activo, buscable |
| `is_active` | IconColumn | Booleano |
| `order` | TextColumn | Numérico, ordenable |

**Campos del formulario** (con tabs de idioma):

| Campo | Tipo | Obligatorio | Idiomas / Notas |
|-------|------|-------------|-----------------|
| `image` | `ImageCropField::make16x9` | No | Imagen 16:9 con editor, directorio `categories/` |
| `name` | TextInput | Sí (ES) | ES, EN |
| `description` | Textarea | No | ES, EN |
| `slug` | TextInput | No | Único |
| `is_active` | Toggle | No | Por defecto: `true` |
| `order` | TextInput (numérico) | No | `minValue(0)`, `maxValue(2147483647)`, por defecto `0` |

**Búsqueda**: `slug`, `name`

**Acciones**: EditAction, DeleteAction, RestoreAction, ForceDeleteAction

---

### SlideResource

**Archivo**: `app/Filament/Admin/Resources/SlideResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `image` | ImageColumn | Miniatura |
| `title` | TextColumn | Texto del idioma activo |
| `zone` | TextColumn | Texto, ordenable |
| `order` | TextColumn | Numérico, ordenable |
| `is_active` | IconColumn | Booleano |

**Campos del formulario** (con tabs de idioma):

| Campo | Tipo | Obligatorio | Notas |
|-------|------|-------------|-------|
| `image` | `ImageCropField::make16x9` | **Sí** | Imagen horizontal 16:9 con editor, directorio `slides/` |
| `image_vertical` | `ImageCropField::make8x12` | No | Imagen vertical 8:12 con editor, directorio `slides/` |
| `title` | TextInput | No | ES, EN (traducible) |
| `content` | Textarea | No | ES, EN (traducible) |
| `url` | TextInput (URL) | No | Enlace del slide |
| `zone` | TextInput | **Sí** | Nombre de zona (`home`, `about`, `services`, etc.) con `datalist()` |
| `order` | TextInput (numérico) | No | `minValue(0)`, `maxValue(2147483647)`, por defecto `0` |
| `is_active` | Toggle | No | Por defecto: `true` |

**Ordenación por defecto**: por `zone`

**Acciones**: EditAction, DeleteAction, RestoreAction, ForceDeleteAction

---

### SectionResource

**Archivo**: `app/Filament/Admin/Resources/SectionResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `slug` | TextColumn | Texto, ordenable |
| `zone` | TextColumn | Texto, ordenable |
| `title` | TextColumn | Texto del idioma activo |
| `order` | TextColumn | Numérico, ordenable |

**Campos del formulario** (con tabs de idioma):

| Campo | Tipo | Obligatorio | Notas |
|-------|------|-------------|-------|
| `image` | `ImageCropField::make16x9` | No | Imagen 16:9 con editor, directorio `sections/` |
| `title` | TextInput | No | ES, EN (traducible) |
| `description` | Textarea | No | ES, EN (traducible) |
| `content` | RichEditor | No | ES, EN (traducible, saneado vía `SanitizesHtmlContent`) |
| `slug` | TextInput | No | Único |
| `zone` | TextInput | **Sí** | Nombre de zona (`home`, `about`, `contact`, `privacy`, `cookies`, etc.) |
| `order` | TextInput (numérico) | No | `minValue(0)`, `maxValue(2147483647)`, por defecto `0` |

**Ordenación por defecto**: por `zone`

**Acciones**: EditAction, DeleteAction, RestoreAction, ForceDeleteAction

---

### SettingResource

**Archivo**: `app/Filament/Admin/Resources/SettingResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `key` | TextColumn | Texto, buscable, ordenable |
| `display_name` | TextColumn | Texto |
| `value` | TextColumn | Texto (truncado) |
| `group` | TextColumn | Texto, ordenable (filtrable vía `SelectFilter::make('group')`) |

**Campos del formulario**:

| Campo | Tipo | Obligatorio | Notas |
|-------|------|-------------|-------|
| `key` | TextInput | **Sí** | Único; deshabilitado en edición para `PROTECTED_KEYS` (`site_title`, `site_description`, `contact_email`) |
| `display_name` | TextInput | **Sí** | Nombre descriptivo para mostrar en el panel |
| `type` | Select | Sí | Enum `SettingType`: `text`, `textarea`, `image`, `number`, `boolean`, `json` |
| `value` | Dinámico según `type` | No | TextInput, Textarea, FileUpload (imagen), Toggle (booleano) |
| `details` | Textarea | No | Descripción o ayuda sobre el uso del setting |
| `order` | TextInput (numérico) | No | `minValue(0)`, `maxValue(2147483647)`, por defecto `0` |
| `group` | TextInput | No | Agrupación (`general`, `contact`, `social`, `seo`) |

**Ordenación por defecto**: por `order` ascendente (`defaultSort('order', 'asc')`)

**Acciones**: EditAction, DeleteAction (oculto en tabla y en `EditSetting` para claves de `PROTECTED_KEYS`)

**Particularidades**:
- El valor se accede en código vía `setting('key', 'default')` o `app(SettingService::class)->get('key')`
- Los settings se cachean automáticamente 1 hora (`settings_all`) y se invalidan en los eventos `saved` y `deleted` del modelo `Setting`

---

### SentEmailResource

**Archivo**: `app/Filament/Admin/Resources/SentEmailResource.php`

**Columnas del listado**:

| Columna | Tipo | Formato |
|---------|------|---------|
| `to` | TextColumn | Texto, buscable |
| `subject` | TextColumn | Texto, buscable (truncado 50 chars) |
| `mailable_class` | TextColumn | Clase del Mailable (truncado 30 chars) |
| `status` | TextColumn | Badge con color (sent=verde, failed=rojo) |
| `created_at` | TextColumn | Fecha `d/m/Y H:i`, ordenable |

**Formulario**: No tiene formulario de creación (`canCreate()` devuelve `false`)

**Búsqueda**: `to`, `subject`

**Ordenación por defecto**: `created_at desc` (más reciente primero)

**Acciones**: ViewAction (fila, solo lectura)

**Particularidades**:
- Es un registro de auditoría: no se permite crear ni editar emails desde el panel
- Los registros se crean automáticamente por `EmailService::send()` o `EmailService::queue()`
- En la vista detalle (`ViewSentEmail`), el cuerpo HTML se sanea mediante `HtmlSanitizerService` y se aísla dentro de `<iframe sandbox="" referrerpolicy="no-referrer" srcdoc="...">`

---

## Acceso

Controlado por `User::canAccessPanel(Panel $panel)`:

```php
if ($panel->getId() === 'admin') {
    return $this->role->isAdmin() && $this->is_active;
}
```

Solo `superadmin` y `admin` con cuenta activa pueden acceder.

---

> Creado: 2026-08-26 · Última revisión: 2026-11-23
