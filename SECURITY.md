# Política de Seguridad

*Última actualización: 2026-11-21*

## Versiones soportadas

| Versión | Soporte de seguridad |
|---------|----------------------|
| Rama `main` / última versión | ✅ Activo |
| Ramas anteriores | ❌ No soportado |

---

## Cómo reportar una vulnerabilidad

Si detectas una vulnerabilidad de seguridad en **Skeleton Laravel Project**, por favor **no abras un issue público** ni la divulgues en redes o foros antes de que pueda ser evaluada y corregida.

Envía un correo electrónico privado con los detalles a:

- **Correo de contacto**: [public@raupulus.dev](mailto:public@raupulus.dev)

Incluye, en la medida de lo posible:
- Descripción clara de la vulnerabilidad y su impacto potencial.
- Pasos reproducibles o prueba de concepto mínima.
- Rama, commit o versión afectada.

---

## Medidas de seguridad integradas por defecto

- **Cabeceras HTTP**: `SecurityHeaders` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `COOP`, `CORP`, `CSP-Report-Only` y `HSTS` en producción HTTPS).
- **Saneamiento y aislamiento**: `HtmlSanitizerService` (`symfony/html-sanitizer`) en servidor, borrado de metadatos EXIF/GPS con `ImageProcessingService` y vista aislada `<iframe sandbox="">` para auditoría de emails.
- **Autenticación y API**: `EnsureUserIsActive`, tokens Sanctum con alcances mínimos (`TokenAbility`), rate limiting por endpoint y Scribe blindado sin acceso a datos reales de base de datos.
- **Caché segura**: `'serializable_classes' => false` en `config/cache.php` y almacenamiento exclusivo de payloads escalares.

---

> Creado: 2026-11-21 · Última revisión: 2026-11-21
