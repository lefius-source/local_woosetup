<?php
$string['pluginname']       = 'WooCommerce Bridge Setup';
$string['plugindesc']       = 'Configura automáticamente los Web Services de Moodle para conectar con WooCommerce.';
$string['privacy:metadata'] = 'Este plugin no almacena datos personales.';

// Títulos de página
$string['page_title']       = 'WooCommerce Bridge — Configuración';
$string['page_heading']     = 'WooCommerce Bridge — Configuración automática';

// Tarjeta de encabezado
$string['header_subtitle']  = 'Configuración automática de Web Services para conectar con WooCommerce';

// Alerta de configuración completada
$string['setup_done']       = '✅ <strong>Configuración completada el {$a}</strong> — Todo fue configurado automáticamente al instalar el plugin.';

// Sección de estado
$string['status_title']             = '📊 Estado de la configuración';
$string['status_ws_enabled']        = 'Web Services habilitados';
$string['status_rest_enabled']      = 'Protocolo REST habilitado';
$string['status_service_created']   = 'Servicio "WooCommerce Bridge" creado';
$string['status_token_generated']   = 'Token de acceso generado';
$string['status_ws_user']           = 'Usuario de servicio <code>woocommerce_ws</code>';
$string['badge_active']             = 'Activo';
$string['badge_inactive']           = 'Inactivo';
$string['badge_active_functions']   = 'Activo · {$a} funciones';
$string['badge_not_found']          = 'No encontrado';
$string['badge_valid']              = 'Válido';

// Sección de token y URL
$string['credentials_title']        = '🔑 Datos para configurar en WordPress';
$string['credentials_intro']        = 'Copia estos dos valores y pégalos en el plugin de WordPress: <strong>Moodle Bridge → ⚙️ Configuración</strong>';
$string['moodle_url_label']         = '🔗 URL de Moodle';
$string['copy_url_btn']             = '📋 Copiar URL';
$string['token_label']              = '🔐 Token de acceso (Web Service)';
$string['token_not_generated']      = '— No generado —';
$string['copy_token_btn']           = '📋 Copiar token';
$string['regen_token_btn']          = '🔄 Regenerar token';
$string['regen_confirm']            = '¿Regenerar el token? El token anterior dejará de funcionar.';
$string['regen_success']            = 'Token regenerado exitosamente.';
$string['token_warning']            = '⚠️ <strong>Importante:</strong> Guarda el token en un lugar seguro. Si regeneras el token, deberás actualizarlo también en WordPress.';

// Sección de pasos siguientes
$string['steps_title']              = '🚀 Qué hacer ahora en WordPress';
$string['step1']                    = 'Instala el plugin <strong>WooCommerce Moodle Bridge</strong> en WordPress (Plugins → Añadir nuevo → Subir plugin).';
$string['step2']                    = 'Ve a <strong>Moodle Bridge → ⚙️ Configuración</strong> y pega la URL de Moodle y el token de arriba.';
$string['step3']                    = 'Haz clic en <strong>"🔌 Probar conexión"</strong> para confirmar que todo funciona.';
$string['step4']                    = 'Ve a <strong>Moodle Bridge → 🔄 Sincronización</strong> y sincroniza los cursos.';
$string['step5']                    = 'Edita cada producto en WooCommerce → pestaña <strong>🎓 Moodle</strong> → selecciona el curso vinculado.';
$string['step6']                    = '⚠️ Recuerda activar <strong>Matriculación manual</strong> en cada curso de Moodle: <em>Curso → Administración → Usuarios → Métodos de matriculación</em>.';

// Sección de funciones
$string['functions_title']          = '⚙️ Funciones configuradas en el servicio';
$string['functions_col_name']       = 'Función';
$string['functions_col_desc']       = 'Para qué sirve';

// Descripciones de funciones
$string['fn_create_users']          = 'Crear el usuario del alumno en Moodle';
$string['fn_get_users']             = 'Verificar si el alumno ya existe';
$string['fn_delete_users']          = 'Eliminar usuario al cancelar/reembolsar pedido';
$string['fn_enrol_users']           = 'Matricular al alumno en el curso';
$string['fn_unenrol_users']         = 'Desenrolar al alumno al cancelar/reembolsar pedido';
$string['fn_get_courses']           = 'Listar los cursos disponibles';
$string['fn_get_site_info']         = 'Verificar la conexión con Moodle';

// Feedback del botón copiar (JS)
$string['copied']                   = '✅ ¡Copiado!';
