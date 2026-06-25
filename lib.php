<?php
/**
 * lib.php — Funciones del plugin local_woosetup
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Agrega un enlace en el menú de administración de Moodle.
 */
function local_woosetup_extend_navigation(global_navigation $nav): void {
    // No modifica la navegación principal
}

/**
 * Hook para agregar el enlace en el bloque de administración del sitio.
 */
function local_woosetup_extend_settings_navigation(settings_navigation $nav, context $context): void {
    // No modifica la navegación de settings
}
