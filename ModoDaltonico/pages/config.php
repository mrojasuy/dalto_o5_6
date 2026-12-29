<?php
/**
 * ModoDaltonico - Página de configuración global.
 *
 * @package ModoDaltonico
 */

require_api('access_api.php');
require_api('authentication_api.php');
require_api('config_api.php');
require_api('form_api.php');
require_api('helper_api.php');
require_api('html_api.php');
require_api('lang_api.php');
require_api('layout_api.php');
require_api('print_api.php');
require_api('string_api.php');

auth_reauthenticate();
access_ensure_global_level(config_get('manage_plugin_threshold'));

$t_enabled = (int)plugin_config_get('enabled');
$t_default_active = (int)plugin_config_get('default_active');
$t_contrast = plugin_config_get('contrast_type');

layout_page_header(plugin_lang_get('configuracion'));
layout_page_begin('manage_overview_page.php');
print_manage_menu('manage_plugin_page.php');
?>

<div class="col-md-12 col-xs-12">
	<div class="space-10"></div>
	<div class="form-container">
		<form id="modo-daltonico-config-form" method="post"
			action="<?php echo string_attribute(plugin_page('config_update')); ?>">
			<?php echo form_security_field('plugin_ModoDaltonico_config'); ?>

			<div class="widget-box widget-color-blue2">
				<div class="widget-header widget-header-small">
					<h4 class="widget-title lighter">
						<?php print_icon('fa-adjust', 'ace-icon'); ?>
						<?php echo string_display_line(plugin_lang_get('nombre') . ': ' . plugin_lang_get('configuracion')); ?>
					</h4>
				</div>

				<div class="widget-body">
					<div class="widget-main no-padding">
						<div class="table-responsive">
							<table class="table table-bordered table-condensed table-striped">
								<tr>
									<th class="category width-40">
										<label for="md-enabled"><?php echo string_display_line(plugin_lang_get('estado_plugin')); ?></label>
										<br />
										<span class="small"><?php echo string_display_line(plugin_lang_get('ayuda_estado_plugin')); ?></span>
									</th>
									<td>
										<select id="md-enabled" name="enabled" class="input-sm">
											<option value="<?php echo ON; ?>"<?php echo ON == $t_enabled ? ' selected="selected"' : ''; ?>>
												<?php echo string_display_line(plugin_lang_get('activar')); ?>
											</option>
											<option value="<?php echo OFF; ?>"<?php echo OFF == $t_enabled ? ' selected="selected"' : ''; ?>>
												<?php echo string_display_line(plugin_lang_get('desactivar')); ?>
											</option>
										</select>
									</td>
								</tr>

								<tr>
									<th class="category">
										<label for="md-default-active"><?php echo string_display_line(plugin_lang_get('estado_inicial')); ?></label>
										<br />
										<span class="small"><?php echo string_display_line(plugin_lang_get('ayuda_estado_inicial')); ?></span>
									</th>
									<td>
										<select id="md-default-active" name="default_active" class="input-sm">
											<option value="<?php echo ON; ?>"<?php echo ON == $t_default_active ? ' selected="selected"' : ''; ?>>
												<?php echo string_display_line(plugin_lang_get('activado')); ?>
											</option>
											<option value="<?php echo OFF; ?>"<?php echo OFF == $t_default_active ? ' selected="selected"' : ''; ?>>
												<?php echo string_display_line(plugin_lang_get('desactivado')); ?>
											</option>
										</select>
									</td>
								</tr>

								<tr>
									<th class="category">
										<label for="md-contrast-type"><?php echo string_display_line(plugin_lang_get('tipo_contraste')); ?></label>
										<br />
										<span class="small"><?php echo string_display_line(plugin_lang_get('ayuda_tipo')); ?></span>
									</th>
									<td>
										<select id="md-contrast-type" name="contrast_type" class="input-sm">
											<?php foreach (ModoDaltonicoPlugin::get_modes() as $t_mode) { ?>
												<option value="<?php echo string_attribute($t_mode); ?>"<?php echo $t_mode === $t_contrast ? ' selected="selected"' : ''; ?>>
													<?php echo string_display_line(plugin_lang_get($t_mode)); ?>
												</option>
											<?php } ?>
										</select>
									</td>
								</tr>
							</table>
						</div>
					</div>

					<div class="widget-toolbox padding-8 clearfix">
						<button type="submit" class="btn btn-primary btn-white btn-round">
							<?php echo string_display_line(plugin_lang_get('guardar')); ?>
						</button>
						<a class="btn btn-white btn-round" href="<?php echo string_attribute(helper_mantis_url('manage_plugin_page.php')); ?>">
							<?php echo string_display_line(plugin_lang_get('cancelar')); ?>
						</a>
					</div>
				</div>
			</div>
		</form>

		<div class="space-10"></div>
		<div class="alert alert-info">
			<?php print_icon('fa-info-circle', 'ace-icon'); ?>
			<?php echo string_display_line(plugin_lang_get('ayuda_config')); ?>
		</div>
	</div>
</div>

<?php
layout_page_end();
