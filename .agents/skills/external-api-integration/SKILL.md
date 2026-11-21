---
name: external-api-integration
description: Protocolo estándar para integrar APIs y servicios externos de terceros (pasarelas de pago, CRM, IA, notificaciones, OAuth, webhooks o APIs REST) en Skeleton Laravel Project con resiliencia HTTP, seguridad, caché escalar, tests con Http::fake() y doble documentación (docs/apis/ y docs/info/apis/). Úsala siempre que se conecte la aplicación con un proveedor externo.
---

# Skill de Integración de APIs Externas (External API Integration)

*Última actualización: 2026-11-21*

Esta skill define el flujo obligatorio para integrar cualquier API o servicio de terceros en **Skeleton Laravel Project**, garantizando resiliencia de red, cero fugas de credenciales, tests aislados y cumplimiento de la doble documentación definida en `AGENTS.md` §9.6.

---

## Flujo Secuencial en 7 Pasos

### Paso 1: Configuración Segura (Cero `env()` en Servicios)
1. Registrar todas las credenciales, URLs base y timeouts en `config/services.php` bajo una clave dedicada del proveedor (`services.<provider>`).
2. Documentar las nuevas variables (con valores vacíos o placeholders no sensibles) en **ambos** archivos:
   - `.env.example`
   - `.env.example.production`
3. **Regla estricta**: nunca invocar `env()` fuera de `config/*.php`; leer siempre mediante `config('services.<provider>.*')`.
4. Si la integración debe poder omitirse en desarrollo/tests sin credenciales (como `App\Rules\Recaptcha`), contemplar un fallback explícito cuando falten las claves.

### Paso 2: Documentación de Referencia Externa (`docs/apis/<provider>/`)
1. Si la API tiene especificación, cuotas o particularidades propias, crear `docs/apis/<provider>/` partiendo de `docs/apis/_PLANTILLA_API/`.
2. Registrar el proveedor en la tabla de `docs/apis/README.md`.
3. Nunca copiar valores reales de claves o tokens en `docs/apis/`; referenciar solo el nombre de la variable de entorno.

### Paso 3: Cliente / Servicio Dedicado (`app/Services/`)
1. Crear `app/Services/<Provider>Service.php` (o `<Provider>Client.php`) con `declare(strict_types=1);` y tipado estricto en parámetros y retornos.
2. **Resiliencia HTTP obligatoria** al usar `Illuminate\Support\Facades\Http`:
   - Configurar siempre `->connectTimeout(2)` (o adecuado al SLA) y `->timeout(5)` (nunca llamadas sin timeout).
   - Aplicar `->retry(...)` con backoff solo en operaciones idempotentes (`GET` o con clave de idempotencia).
   - Validar el `Content-Type`, la codificación de caracteres y la estructura esperada antes de consumir el payload.
3. **Observabilidad segura**:
   - Registrar fallos de red o HTTP con `Log::warning(...)` / `Log::error(...)` en inglés.
   - **Prohibido** incluir claves API, `Authorization` headers, secretos de webhook o tokens de usuario en el mensaje o contexto del log.
4. **Caché compatible con Laravel 13 (`serializable_classes => false`)**:
   - Si se cachean respuestas con `Cache::remember()`, guardar **únicamente arrays escalares** o primitivos; nunca objetos `Response`, DTOs de clases ni colecciones Eloquent.
5. **Procesos lentos o asíncronos**:
   - Si la llamada no es necesaria de forma síncrona en la petición HTTP del usuario, encapsularla en un `Job` (`app/Jobs/`) con `$tries`, `$backoff` y manejo de `failed()`.

### Paso 4: Webhooks y Seguridad Frontend (si aplica)
- **Webhooks entrantes**:
  - Verificar firma criptográfica (`hash_equals`) y timestamp anti-replay antes de procesar el evento.
  - Excluir la ruta de CSRF solo si es estrictamente necesario en `bootstrap/app.php` y aplicar `throttle`.
  - Garantizar idempotencia por `event_id` en base de datos o caché.
- **Scripts o iframes de terceros en frontend**:
  - Actualizar de forma condicional `App\Http\Middleware\SecurityHeaders::buildContentSecurityPolicy()` añadiendo los orígenes estrictamente necesarios a `script-src`, `frame-src` o `connect-src` solo cuando el servicio esté configurado.

### Paso 5: Tests Automatizados Aislados (`tests/Unit/` y `tests/Feature/`)
1. **Cero peticiones reales a internet en PHPUnit**: usar `Http::fake([...])` (y `Http::preventStrayRequests()` en el test).
2. Cubrir como mínimo:
   - Respuesta válida (`200`) y parseo correcto del resultado.
   - Error HTTP (`4xx`/`5xx`) y fallo de red (`ConnectionException`).
   - Verificación con `Log::shouldReceive('warning')` (o equivalente) de que **ningún secreto ni token** aparece en los logs.
   - Verificación de firma inválida (`401`/`403`) si hay webhook.
   - Ronda doble sobre driver `file` si la integración usa caché.

### Paso 6: Documentación Interna de Integración (`docs/info/apis/`)
1. Crear `docs/info/apis/<provider>.md` documentando:
   - Enlace cruzado obligatorio a `docs/apis/<provider>/` (o `docs/apis/README.md`).
   - Variables de entorno y comportamiento en `local`/`testing`/`production`.
   - Servicios, jobs, webhooks, caché y política de reintentos/errores.
   - Cabecera `*Última actualización: YYYY-MM-DD*` y pie `> Creado: YYYY-MM-DD · Última revisión: YYYY-MM-DD`.
2. Registrar el enlace en `docs/info/apis/README.md`, `docs/info/README.md` y `AGENTS.md`.

### Paso 7: Verificación Final
```bash
composer run pint
composer run check
```

#### Checklist obligatorio de cierre
- [ ] Credenciales en `config/services.php`, `.env.example` y `.env.example.production` (cero `env()` fuera de `config/`).
- [ ] Cliente HTTP con `connectTimeout()`, `timeout()` y logging en inglés sin secretos.
- [ ] Caché (si existe) usando exclusivamente arrays escalares (`serializable_classes => false`).
- [ ] CSP en `SecurityHeaders` actualizada condicionalmente si carga recursos externos en navegador.
- [ ] Tests con `Http::fake()` cubriendo éxito, error HTTP, timeout y ausencia de fuga de secretos.
- [ ] Doble documentación sincronizada (`docs/apis/` + `docs/info/apis/` + `AGENTS.md`).
- [ ] `composer run check` en verde y barrido de privacidad limpio.

---

> Creado: 2026-11-21 · Última revisión: 2026-11-21
