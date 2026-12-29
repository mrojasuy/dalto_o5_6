<?php
/**
 * ModoDaltonico - Plugin de accesibilidad para MantisBT 2.x
 *
 * Aplica filtros de corrección de color (daltonización) sobre la página
 * mediante SVG feColorMatrix + CSS filter, sin modificar los colores de
 * los elementos. Muestra un botón flotante con selector de modo y un
 * indicador de estado. El estado del usuario se guarda en localStorage.
 *
 * @package ModoDaltonico
 */

/**
 * Clase principal del plugin.
 */
class ModoDaltonicoPlugin extends MantisPlugin
{
	/**
	 * Modos de contraste soportados.
	 *
	 * @return array
	 */
	public static function get_modes()
	{
		return array('protanopia', 'deuteranopia', 'tritanopia');
	}

	/**
	 * Información del plugin.
	 *
	 * @return void
	 */
	public function register()
	{
		$this->name = plugin_lang_get('nombre');
		$this->description = plugin_lang_get('descripcion');
		$this->page = 'config';

		$this->version = '1.0.0';
		$this->requires = array(
			'MantisCore' => '2.0.0',
		);

		$this->author = 'ModoDaltonico Team';
		$this->contact = 'contacto@example.com';
		$this->url = 'https://example.com/modo-daltonico';
	}

	/**
	 * Configuración por defecto.
	 *
	 * - enabled:        ON/OFF  Plugin activado globalmente (RF6, por defecto ON).
	 * - default_active: ON/OFF  Estado inicial del modo cuando el navegador
	 *                           aún no tiene preferencia en localStorage.
	 * - contrast_type:  string  protanopia | deuteranopia | tritanopia.
	 *
	 * @return array
	 */
	public function config()
	{
		return array(
			'enabled' => ON,
			'default_active' => OFF,
			'contrast_type' => 'protanopia',
		);
	}

	/**
	 * El plugin no declara eventos propios.
	 *
	 * @return array
	 */
	public function events()
	{
		return array();
	}

	/**
	 * Hooks a eventos del núcleo.
	 *
	 * @return array
	 */
	public function hooks()
	{
		return array(
			'EVENT_MENU_MAIN' => 'menu_main',
			'EVENT_LAYOUT_RESOURCES' => 'layout_resources',
		);
	}

	/**
	 * Instalación.
	 *
	 * @return boolean
	 */
	public function install()
	{
		return true;
	}

	/**
	 * Desinstalación: elimina la configuración guardada.
	 *
	 * @return void
	 */
	public function uninstall()
	{
		foreach (array_keys($this->config()) as $t_key) {
			plugin_config_delete($t_key);
		}
	}

	/**
	 * Enlace a la configuración en el menú principal (solo administradores
	 * de plugins).
	 *
	 * @return array
	 */
	public function menu_main()
	{
		$t_threshold = config_get('manage_plugin_threshold');
		if (!access_has_global_level($t_threshold)) {
			return array();
		}

		return array(
			array(
				'url' => plugin_page('config'),
				'title' => plugin_lang_get('configuracion'),
				'access_level' => $t_threshold,
				'icon' => 'fa-adjust',
			),
		);
	}

	/**
	 * Inserta CSS, JS y la configuración (vía <meta>, compatible con CSP)
	 * en el <head> de cada página.
	 *
	 * @return void
	 */
	public function layout_resources()
	{
		if (ON != plugin_config_get('enabled')) {
			return;
		}

		$t_mode = plugin_config_get('contrast_type');
		if (!in_array($t_mode, self::get_modes(), true)) {
			$t_mode = 'protanopia';
		}

		$t_toggle_url = '';
		$t_token = '';
		if (auth_is_user_authenticated() && !current_user_is_anonymous()) {
			$t_toggle_url = plugin_page('toggle');
			$t_token = form_security_token('plugin_ModoDaltonico_toggle');
		}

		$t_config = array(
			'initialActive' => ON == plugin_config_get('default_active'),
			'contrastType' => $t_mode,
			'toggleUrl' => $t_toggle_url,
			'csrfField' => 'plugin_ModoDaltonico_toggle_token',
			'csrfToken' => $t_token,
			'activeLabel' => plugin_lang_get('modo_activo'),
			'inactiveLabel' => plugin_lang_get('modo_inactivo'),
			'strings' => array(
				'boton' => plugin_lang_get('boton'),
				'ayudaBoton' => plugin_lang_get('ayuda_boton'),
				'tipoContraste' => plugin_lang_get('tipo_contraste'),
				'indicadorActivo' => plugin_lang_get('indicador_activo'),
				'protanopia' => plugin_lang_get('protanopia'),
				'deuteranopia' => plugin_lang_get('deuteranopia'),
				'tritanopia' => plugin_lang_get('tritanopia'),
				'grupo' => plugin_lang_get('grupo_controles'),
			),
		);

		$t_json = json_encode(
			$t_config,
			JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);

		echo "\t", '<meta name="modo-daltonico-config" content="',
			string_attribute($t_json), '" />', "\n";
		echo "\t", '<link rel="stylesheet" type="text/css" href="',
			string_attribute(plugin_file('modoDaltonico.css')), '" />', "\n";
		echo "\t", '<script type="text/javascript" src="',
			string_attribute(plugin_file('modoDaltonico.js')), '" defer></script>', "\n";
	}
}
