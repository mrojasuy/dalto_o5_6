# Plugin ModoDaltonico — archivos y variables (paso 1)

## Archivos

| Ruta | Contenido |
|---|---|
| `ModoDaltonico/ModoDaltonico.php` | Clase `ModoDaltonicoPlugin`: `register()`, `config()`, `events()`, `hooks()`, `install()`, `uninstall()`. Hooks `EVENT_MENU_MAIN` (enlace a configuración) y `EVENT_LAYOUT_RESOURCES` (CSS, JS y configuración en `<meta>`). |
| `ModoDaltonico/pages/config.php` | Página de configuración global (layout ACE, formulario con `form_security_field`). Es la `page` de `register()`. |
| `ModoDaltonico/pages/config_update.php` | Handler del formulario: `form_security_validate`, `gpc_get_int/string`, lista blanca, `plugin_config_set`, `form_security_purge`, redirección. |
| `ModoDaltonico/pages/toggle.php` | Handler CSRF del botón flotante (POST `activo=on|off`), responde JSON `{ok, activo, token}`. No guarda nada en el servidor. |
| `ModoDaltonico/files/modoDaltonico.css` | Variables CSS, filtros por modo sobre `<html>`, ayudas visuales no cromáticas, control flotante `.md-toggle`, indicador `.md-badge`, fallback. |
| `ModoDaltonico/files/modoDaltonico.js` | Lee `window.ModoDaltonicoConfig`, inyecta filtros SVG `feColorMatrix`, crea la UI, `toggleActive()`, `setMode()`, persistencia en localStorage, sincronización entre pestañas. |
| `ModoDaltonico/lang/strings_spanish.txt` | Textos en español (`$s_plugin_ModoDaltonico_*`). |
| `ModoDaltonico/lang/strings_english.txt` | Textos en inglés (`$s_plugin_ModoDaltonico_*`). |
| `ModoDaltonico/README.md` | Guía breve de instalación y uso (ES/EN). |

## Configuración del servidor (`plugin_config_*`)

| Clave | Tipo | Por defecto | Uso |
|---|---|---|---|
| `enabled` | ON/OFF | `ON` | RF6: Activar / Desactivar el plugin. Desactivado, no se cargan CSS ni JS. |
| `default_active` | ON/OFF | `OFF` | Estado inicial del modo cuando no hay `md_active` en localStorage. |
| `contrast_type` | string | `protanopia` | Tipo sugerido: `protanopia`, `deuteranopia`, `tritanopia`. |

## Cliente

| Nombre | Dónde | Valores |
|---|---|---|
| `md_active` | localStorage | `'1'` / `'0'` |
| `md_mode` | localStorage | `protanopia` / `deuteranopia` / `tritanopia` |
| `window.ModoDaltonicoConfig` | JS (leído de `<meta name="modo-daltonico-config">`) | `initialActive`, `contrastType`, `toggleUrl`, `csrfField`, `csrfToken`, `activeLabel`, `inactiveLabel`, `strings` |
| Clases en `<html>` | DOM | `md-active`, `md-protanopia` / `md-deuteranopia` / `md-tritanopia`, `md-fallback` |

## Decisiones

- **Configuración PHP→JS por `<meta>`**: el paso 7 pide `window.ModoDaltonicoConfig`, pero las reglas CSP prohíben `<script>` sin `src`. El JSON va en un `<meta>` y el JS crea `window.ModoDaltonicoConfig` a partir de él, lo que cumple las dos reglas.
- **Filtro en `<html>`**: en el elemento raíz, `filter` no rompe los elementos `position: fixed` del tema.
- **Matrices de daltonización** con filas que suman 1: los grises no cambian, así que el contraste del texto se mantiene.
- **Token CSRF del toggle**: `toggle.php` hace purge y devuelve un token nuevo; el JS encola las peticiones para que la pulsación siguiente use el token nuevo.
