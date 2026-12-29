<?php
/**
 * ModoDaltonico - Handler CSRF del botón flotante.
 *
 * Recibe "activo" = on|off y responde JSON {ok: bool}. No persiste nada en
 * el servidor: el estado vive solo en localStorage del navegador (RF8).
 * Devuelve un token CSRF nuevo para la siguiente pulsación.
 *
 * @package ModoDaltonico
 */

require_api('authentication_api.php');
require_api('form_api.php');
require_api('gpc_api.php');

auth_ensure_user_authenticated();

if ('POST' !== strtoupper($_SERVER['REQUEST_METHOD'])) {
	http_response_code(405);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode(array('ok' => false));
	exit;
}

form_security_validate('plugin_ModoDaltonico_toggle');

$t_activo = gpc_get_string('activo', '');
$t_ok = in_array($t_activo, array('on', 'off'), true);

form_security_purge('plugin_ModoDaltonico_toggle');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(array(
	'ok' => $t_ok,
	'activo' => $t_ok ? $t_activo : null,
	'token' => form_security_token('plugin_ModoDaltonico_toggle'),
));
exit;
