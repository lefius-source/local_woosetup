<?php
/**
 * settings.php — Registra el plugin en el menú de Administración del sitio.
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Categoría bajo "Extensiones del servidor"
    $settings = new admin_settingpage(
        'local_woosetup',
        get_string('pluginname', 'local_woosetup')
    );

    // Enlace a la página principal del plugin
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_woosetup_index',
        get_string('pluginname', 'local_woosetup'),
        new moodle_url('/local/woosetup/index.php')
    ));
}
