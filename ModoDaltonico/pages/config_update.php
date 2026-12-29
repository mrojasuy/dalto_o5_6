<?php
/**
 * ModoDaltonico - Guarda la configuración global (handler CSRF).
 *
 * @package ModoDaltonico
 */

require_api('access_api.php');
require_api('authentication_api.php');
require_api('config_api.php');
require_api('error_api.php');
require_api('form_api.php');
require_api('gpc_api.php');
require_api('print_api.php');

form_security_validate('plugin_ModoDaltonico_config');

auth_reauthenticate();
access_ensure_global_level(config_get('manage_plugin_threshold'));

$t_enabled = gpc_get_int('enabled', ON) == ON ? ON : OFF;
$t_default_active = gpc_get_int('default_active', OFF) == ON ? ON : OFF;
$t_contrast = gpc_get_string('contrast_type', 'protanopia');

if (!in_array($t_contrast, ModoDaltonicoPlugin::get_modes(), true)) {
	error_parameters(plugin_lang_get('tipo_contraste'));
	trigger_error(ERROR_INVALID_FIELD_VALUE, ERROR);
}

if (plugin_config_get('enabled') != $t_enabled) {
	plugin_config_set('enabled', $t_enabled);
}

if (plugin_config_get('default_active') != $t_default_active) {
	plugin_config_set('default_active', $t_default_active);
}

if (plugin_config_get('contrast_type') !== $t_contrast) {
	plugin_config_set('contrast_type', $t_contrast);
}

form_security_purge('plugin_ModoDaltonico_config');

print_header_redirect(plugin_page('config', true));
