<?php
/**
 * db/install.php
 *
 * Se ejecuta AUTOMÁTICAMENTE cuando el plugin se instala.
 * Configura todo lo necesario en Moodle para conectar con WooCommerce:
 *
 *  1. Habilita Web Services globalmente
 *  2. Habilita el protocolo REST
 *  3. Crea un usuario de servicio dedicado
 *  4. Crea un servicio externo con las 5 funciones requeridas
 *  5. Genera un token de acceso
 *  6. Guarda el token en la config del plugin para mostrarlo en pantalla
 */

defined('MOODLE_INTERNAL') || die();

function xmldb_local_woosetup_install(): bool {
    global $DB, $CFG;

    require_once($CFG->dirroot . '/webservice/lib.php');
    require_once($CFG->libdir  . '/accesslib.php');

    // ── 1. Habilitar Web Services ────────────────────────────────────────────
    set_config('enablewebservices', 1);

    // ── 2. Habilitar protocolo REST ──────────────────────────────────────────
    $active_protocols = get_config('core', 'webserviceprotocols');
    $protocols        = array_filter( explode(',', (string) $active_protocols) );

    if ( ! in_array('rest', $protocols, true) ) {
        $protocols[] = 'rest';
        set_config('webserviceprotocols', implode(',', $protocols));
    }

    // ── 3. Crear usuario de servicio ─────────────────────────────────────────
    $ws_username = 'woocommerce_ws';
    $ws_email    = 'woocommerce_ws@' . parse_url($CFG->wwwroot, PHP_URL_HOST);

    $existing_user = $DB->get_record('user', ['username' => $ws_username, 'deleted' => 0]);

    if ( $existing_user ) {
        $ws_user_id = $existing_user->id;
    } else {
        // Generar contraseña segura
        $ws_password = local_woosetup_generate_password();

        $ws_user               = new stdClass();
        $ws_user->auth         = 'manual';
        $ws_user->confirmed    = 1;
        $ws_user->policyagreed = 1;
        $ws_user->deleted      = 0;
        $ws_user->mnethostid   = $CFG->mnet_localhost_id;
        $ws_user->username     = $ws_username;
        $ws_user->password     = hash_internal_user_password($ws_password);
        $ws_user->firstname    = 'WooCommerce';
        $ws_user->lastname     = 'WebService';
        $ws_user->email        = $ws_email;
        $ws_user->lang         = 'es';
        $ws_user->timecreated  = time();
        $ws_user->timemodified = time();

        $ws_user_id = $DB->insert_record('user', $ws_user);
    }

    // Dar al usuario el rol de Administrador del sistema
    // (role id 1 = admin en Moodle por defecto)
    $context    = context_system::instance();
    $admin_role = $DB->get_record('role', ['shortname' => 'manager']);
    if ( $admin_role ) {
        role_assign($admin_role->id, $ws_user_id, $context->id);
    }

    // ── 4. Crear servicio externo ─────────────────────────────────────────────
    $service_name      = 'WooCommerce Bridge';
    $service_shortname = 'woocommerce_bridge';

    $existing_service = $DB->get_record('external_services', ['shortname' => $service_shortname]);

    if ( $existing_service ) {
        $service_id = $existing_service->id;
        // Asegurar que esté habilitado
        $DB->set_field('external_services', 'enabled', 1, ['id' => $service_id]);
    } else {
        $service            = new stdClass();
        $service->name      = $service_name;
        $service->shortname = $service_shortname;
        $service->enabled   = 1;
        $service->restrictedusers  = 1; // solo usuarios autorizados
        $service->downloadfiles    = 0;
        $service->uploadfiles      = 0;
        $service->timecreated      = time();

        $service_id = $DB->insert_record('external_services', $service);
    }

    // ── 5. Agregar funciones al servicio ──────────────────────────────────────
    $required_functions = [
        'core_user_create_users',
        'core_user_get_users',
        'core_user_delete_users',
        'enrol_manual_enrol_users',
        'enrol_manual_unenrol_users',
        'core_course_get_courses',
        'core_webservice_get_site_info',
    ];

    foreach ( $required_functions as $function_name ) {
        // Verificar que la función exista en Moodle
        $function = $DB->get_record('external_functions', ['name' => $function_name]);
        if ( ! $function ) continue;

        // Verificar si ya está en el servicio
        $already_added = $DB->record_exists('external_services_functions', [
            'externalserviceid' => $service_id,
            'functionname'      => $function_name,
        ]);

        if ( ! $already_added ) {
            $record                    = new stdClass();
            $record->externalserviceid = $service_id;
            $record->functionname      = $function_name;
            $DB->insert_record('external_services_functions', $record);
        }
    }

    // ── 6. Autorizar al usuario en el servicio ────────────────────────────────
    $already_authorized = $DB->record_exists('external_services_users', [
        'externalserviceid' => $service_id,
        'userid'            => $ws_user_id,
    ]);

    if ( ! $already_authorized ) {
        $auth_record                    = new stdClass();
        $auth_record->externalserviceid = $service_id;
        $auth_record->userid            = $ws_user_id;
        $auth_record->timecreated       = time();
        $DB->insert_record('external_services_users', $auth_record);
    }

    // ── 7. Generar token ──────────────────────────────────────────────────────

    // Eliminar tokens anteriores del mismo usuario/servicio
    $DB->delete_records('external_tokens', [
        'userid'            => $ws_user_id,
        'externalserviceid' => $service_id,
    ]);

    $token_value = md5(uniqid(rand(), true));

    $token                    = new stdClass();
    $token->token             = $token_value;
    $token->tokentype         = EXTERNAL_TOKEN_PERMANENT;
    $token->userid            = $ws_user_id;
    $token->externalserviceid = $service_id;
    $token->contextid         = context_system::instance()->id;
    $token->creatorid         = $ws_user_id;
    $token->timecreated       = time();
    $token->validuntil        = 0; // sin expiración

    $DB->insert_record('external_tokens', $token);

    // ── 8. Guardar datos en config del plugin ────────────────────────────────
    set_config('ws_token',      $token_value,  'local_woosetup');
    set_config('ws_user_id',    $ws_user_id,   'local_woosetup');
    set_config('service_id',    $service_id,   'local_woosetup');
    set_config('setup_done',    time(),         'local_woosetup');
    set_config('moodle_url',    $CFG->wwwroot, 'local_woosetup');

    return true;
}

/**
 * Genera una contraseña segura que cumple los requisitos de Moodle.
 */
function local_woosetup_generate_password(int $length = 16): string {
    $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    $lower   = 'abcdefghjkmnpqrstuvwxyz';
    $digits  = '23456789';
    $symbols = '@#$%&*!';

    $password  = $upper[  random_int(0, strlen($upper)   - 1) ];
    $password .= $lower[  random_int(0, strlen($lower)   - 1) ];
    $password .= $digits[ random_int(0, strlen($digits)  - 1) ];
    $password .= $symbols[random_int(0, strlen($symbols) - 1) ];

    $all = $upper . $lower . $digits . $symbols;
    for ($i = 4; $i < $length; $i++) {
        $password .= $all[random_int(0, strlen($all) - 1)];
    }

    return str_shuffle($password);
}
