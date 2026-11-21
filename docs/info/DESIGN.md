# Guía y Especificación de Diseño (DESIGN.md)

*Última actualización: 2026-11-21*

> Especificación técnica sobre arquitectura visual, maquetación, tipografía autoalojada y esquema de color basado en Tailwind CSS v4.

---

## 1. Fundamentos y Filosofía Visual

El proyecto implementa un diseño corporativo, minimalista, limpio y moderno. La interfaz pública prioriza la legibilidad, la velocidad de carga y la accesibilidad (**WCAG 2.2 AA**), evitando artificios visuales innecesarios.

El diseño sigue una estrategia **mobile-first** estricta, asegurando `0px` de desplazamiento horizontal desde `320px` (WCAG 1.4.10 Reflow) hasta escritorio (`1440px`), con altura completa `min-h-dvh`, contención de scroll en `<dialog:modal>` y estilos de impresión `@media print`.

---

## 2. Stack de Estilos: Tailwind CSS v4

La aplicación utiliza la versión 4 de Tailwind CSS, configurada mediante `@import "tailwindcss" source(none)` en `resources/css/app.css` escaneando únicamente vistas públicas y `resources/js` (excluyendo vistas Filament y vendor para minimizar el bundle CSS y evitar reglas `dark:` huérfanas). Se declara `color-scheme: light`, foco de alto contraste (`:focus-visible`) y reglas `.prose` adaptadas a móvil (`max-width: min(65ch, 100%)`, `overflow-wrap: anywhere`, tablas y bloques `pre` desplazables horizontalmente).

```css
@import "@fontsource/figtree/400.css";
@import "@fontsource/figtree/500.css";
@import "@fontsource/figtree/600.css";
@import "@fontsource/figtree/700.css";
@import "tailwindcss" source(none);
/* @source limitado a vistas públicas, paginación publicada y JS */
@plugin "@tailwindcss/forms";
@plugin "@tailwindcss/typography";

@theme {
    --font-sans: 'Figtree', ui-sans-serif, system-ui, sans-serif;
    --color-primary: #4f46e5;
    --color-primary-dark: #4338ca;
    --color-dark: #111827;
    --color-surface: #ffffff;
    --color-muted: #4b5563;
}
```


### Directrices de Tailwind v4:
- Toda la configuración se declara mediante variables CSS y directivas `@theme` nativas.
- No se deben crear archivos `tailwind.config.js` antiguos.
- Se utilizan los plugins oficiales `@tailwindcss/forms` (formularios) y `@tailwindcss/typography` (`.prose` para artículos y páginas).

---

## 3. Esquema de Colores (Tokens Semánticos)

| Rol Semántico | Escala Tailwind | Código Hex Aproximado | Propósito |
|---------------|-----------------|------------------------|-----------|
| **Primary** | `indigo-600` / `indigo-700` | `#4f46e5` / `#4338ca` | Botones de acción principal, enlaces activos, badges de categorías |
| **Secondary** | `gray-800` / `gray-700` | `#1f2937` / `#374151` | Acciones neutras, botones oscuros, cabeceras |
| **Background** | `gray-50` / `white` | `#f9fafb` / `#ffffff` | Fondo general de página y tarjetas contenedoras |
| **Text Primary**| `gray-900` | `#111827` | Títulos, textos destacados y párrafos principales |
| **Text Muted** | `gray-600` / `gray-500`| `#4b5563` / `#6b7280` | Descripciones secundarias, metadatos, fechas |
| **Success** | `emerald-600` | `#059669` | Alertas de éxito, estados publicados |
| **Warning** | `amber-500` | `#f59e0b` | Alertas informativas, estados pendientes |
| **Danger** | `red-600` / `rose-600` | `#dc2626` / `#e11d48` | Errores de validación, acciones destructivas |

---

## 4. Tipografía y Escalas de Texto

La fuente oficial del proyecto es **Figtree** (pesos `400`, `500`, `600`, `700`), **autoalojada localmente** mediante `@fontsource/figtree` y empaquetada por Vite en `public/build/assets/` (`font-display: swap`, cero peticiones a CDN externos).

- **H1 (Títulos de Página)**: `text-3xl md:text-5xl font-bold tracking-tight text-gray-900`
- **H2 (Títulos de Sección)**: `text-2xl md:text-3xl font-bold text-gray-900`
- **H3 (Títulos de Tarjeta/Módulo)**: `text-lg md:text-xl font-semibold text-gray-800`
- **Párrafo general**: `text-base text-gray-600 leading-relaxed`
- **Texto pequeño / Metadatos**: `text-xs text-gray-500`

---

## 5. Estructura de Layout y Contenedores

Las vistas públicas se estructuran bajo el layout `resources/views/layouts/app.blade.php`:

1. **Header / Barra de navegación (`layouts/navbar.blade.php`)**:
   - Envuelta en `<header>` semántico, altura `h-16`, borde `border-b border-gray-200 bg-white` y conmutación escritorio/móvil en breakpoint `lg:` (`1024px`) para evitar rotura o desbordamiento entre `640px` y `960px`.
   - Logotipo a la izquierda, enlaces centrales, enlace directo a `/admin` para administradores activos, acciones de autenticación y selector de idioma con objetivos táctiles `≥ 44×44px`.
2. **Contenedor Principal (`main`)**:
   - `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` para vistas generales o `max-w-4xl mx-auto` para lectura de artículos y formularios.
   - Espaciado vertical estándar mediante `py-8` o `py-12`.
3. **Pie de Página (`layouts/footer.blade.php`)**:
   - Fondo `bg-gray-800 text-gray-300`, enlaces legales (`Privacidad`, `Cookies`, `Términos`) con objetivos táctiles `min-h-[44px]`, columna condicional de páginas dinámicas destacadas (`footer_featured_pages`, cacheadas como array escalar), redes sociales y copyright dinámico.

---

## 6. Componentes y Reglas de Maquetación

- **Bordes redondeados**: Estándar `rounded-lg` (8px) para tarjetas y botones; `rounded-xl` (12px) para contenedores destacados; `rounded-full` para badges y avatares.
- **Sombras**: Preferir `shadow-sm` para estado neutro y elevar a `hover:shadow-md` en interacción.
- **Transiciones**: Siempre incluir `transition duration-150 ease-in-out` en hover, focus y active.
- **Formularios**: Todo input debe contar con `rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500`.

> ⚠️ **Prohibición de estilos manuales**: Consulte el catálogo de componentes en [COMPONENTS.md](COMPONENTS.md). Está expresamente prohibido maquetar botones, modales o inputs manuales con clases Tailwind si ya existe el componente Blade correspondiente (`<x-primary-button>`, `<x-secondary-button>`, `<x-text-input>`, etc.).

---

> Creado: 2026-08-26 · Última revisión: 2026-11-21
