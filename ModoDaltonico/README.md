# Modo Daltónico / Color Blind Mode — MantisBT plugin

## Español

### Instalación
1. Copie la carpeta `ModoDaltonico` en `<mantis>/plugins/` (el nombre de la carpeta debe ser exactamente `ModoDaltonico`).
2. Entre como administrador y vaya a **Administración → Complementos** (*Manage → Manage Plugins*).
3. En **Plugins disponibles**, pulse **Instalar** junto a *Modo Daltónico*.

### Configuración
- En **Plugins instalados**, pulse el nombre *Modo Daltónico* para abrir la configuración. También hay un enlace **Configuración** en el menú lateral (solo para quienes administran plugins).
- Opciones:
  - **Estado del plugin**: Activar (por defecto) / Desactivar. Desactivado, no se muestra el botón.
  - **Estado inicial del modo**: se aplica en navegadores sin preferencia guardada.
  - **Tipo de contraste** sugerido: Protanopia, Deuteranopia o Tritanopia.

### Uso
- Abajo a la derecha aparece un control flotante:
  - Botón **Modo daltónico**: enciende o apaga el ajuste (estado indicado con `aria-pressed`).
  - Selector de tipo: el cambio se aplica al momento.
  - Indicador amarillo **Modo daltónico activo: …** visible mientras el modo está encendido.
- La elección se guarda en `localStorage` (`md_active`, `md_mode`) y se mantiene entre pestañas y sesiones de ese navegador. No usa cookies ni guarda nada en el servidor.
- El modo aplica un filtro de corrección de color a toda la página sin cambiar los colores de cada elemento; los grises (texto y fondos) no cambian, así que la legibilidad se mantiene.

### Compatibilidad
- MantisBT 2.0 o superior.
- Últimas versiones de Google Chrome, Microsoft Edge y Safari.
- Si el navegador no admite filtros SVG, se usa un ajuste de contraste simple. Si fallan el CSS o el JS, la página se muestra sin cambios.

### Personalización
Los colores, tamaños y posición del control son variables CSS en `files/modoDaltonico.css` (`--md-ui-bg`, `--md-ui-accent`, `--md-ui-offset`, `--md-ui-z`, …). Se pueden sobrescribir desde el tema.

---

## English

### Installation
1. Copy the `ModoDaltonico` folder into `<mantis>/plugins/` (folder name must be exactly `ModoDaltonico`).
2. Log in as administrator and open **Manage → Manage Plugins**.
3. Under **Available Plugins**, click **Install** next to *Color Blind Mode*.

### Configuration
- Under **Installed Plugins**, click the *Color Blind Mode* name to open its configuration. A **Configuration** link is also added to the sidebar menu (plugin managers only).
- Options:
  - **Plugin status**: Enable (default) / Disable. When disabled, the button is hidden.
  - **Initial mode state**: applied in browsers with no saved preference.
  - Suggested **Contrast type**: Protanopia, Deuteranopia or Tritanopia.

### Usage
- A floating control appears at the bottom right:
  - **Color blind mode** button: turns the adjustment on or off (state exposed via `aria-pressed`).
  - Type selector: changes apply immediately.
  - Yellow **Color blind mode active: …** indicator while the mode is on.
- The choice is stored in `localStorage` (`md_active`, `md_mode`) and persists across tabs and sessions in that browser. No cookies, nothing stored on the server.
- The mode applies a color-correction filter to the whole page without changing each element's colors; grays (text and backgrounds) are untouched, so readability is preserved.

### Compatibility
- MantisBT 2.0 or later.
- Latest Google Chrome, Microsoft Edge and Safari.
- If SVG filters are not supported, a simple contrast adjustment is used. If the CSS or JS fails to load, the page is shown unchanged.

### Customization
Colors, sizes and position of the control are CSS variables in `files/modoDaltonico.css` (`--md-ui-bg`, `--md-ui-accent`, `--md-ui-offset`, `--md-ui-z`, …) and can be overridden by a theme.
