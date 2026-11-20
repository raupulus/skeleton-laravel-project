# Integración API: Google reCAPTCHA v3

*Última actualización: 2026-11-20*

> Protección invisible anti-bots en formularios públicos mediante verificación servidor a servidor contra la API `siteverify` de Google reCAPTCHA v3.

---

## 1. Referencia externa

- Documentación oficial del proyecto sobre integraciones API: [docs/apis/README.md](../../apis/README.md).
- Endpoint externo consumido: `POST https://www.google.com/recaptcha/api/siteverify`.

---

## 2. Configuración y variables de entorno

Configurado en `config/services.php` bajo `services.recaptcha`:

| Variable `.env` | Propósito | Valor por defecto |
|---|---|---|
| `RECAPTCHA_SITE_KEY` | Clave pública inyectada en el script frontend (`api.js`) | `null` |
| `RECAPTCHA_SECRET_KEY` | Clave secreta para verificación en backend (nunca expuesta ni logueada) | `null` |
| `RECAPTCHA_MIN_SCORE` | Umbral mínimo de puntuación humana (`0.0` a `1.0`) | `0.5` |

Si `RECAPTCHA_SITE_KEY` o `RECAPTCHA_SECRET_KEY` están vacías, tanto el componente `<x-recaptcha-script>` como `App\Rules\Recaptcha` omiten automáticamente la verificación para permitir desarrollo local y tests automatizados sin dependencias externas.

---

## 3. Arquitectura de implementación

- **Frontend (`resources/views/components/recaptcha-script.blade.php`)**: Carga diferida (`async defer`) de `https://www.google.com/recaptcha/api.js?render=...` e intercepta el evento `submit` mediante JS ES6 moderno (`const`/`let`) para adjuntar `g-recaptcha-response` por acción (`contact`, `login`, `register`, `forgot_password`, `reset_password`).
- **Backend (`app/Rules/Recaptcha.php`)**: Regla implícita (`public bool $implicit = true`) usada en los `FormRequest` públicos:
  - Conexión HTTP segura con `connectTimeout(2)` y `timeout(5)`.
  - Valida `success`, `score >= min_score`, coincidencia exacta de `action` y verificación de `hostname` en entorno `production`.
  - Ante error de red o excepción HTTP, registra `Log::warning('reCAPTCHA verification request failed.', [...])` en inglés **sin exponer** `RECAPTCHA_SECRET_KEY` ni el token del usuario. En `production` aplica fail-closed rechazando el envío; en desarrollo/testing aplica fail-open.

---

> Creado: 2026-11-20 · Última revisión: 2026-11-20
