<?php
$string['pluginname']       = 'WooCommerce Bridge Setup';
$string['plugindesc']       = 'Automatically configures Moodle Web Services to connect with WooCommerce.';
$string['privacy:metadata'] = 'This plugin does not store any personal data.';

// Page titles
$string['page_title']       = 'WooCommerce Bridge — Setup';
$string['page_heading']     = 'WooCommerce Bridge — Automatic setup';

// Header card
$string['header_subtitle']  = 'Automatic Web Services configuration to connect with WooCommerce';

// Setup done alert
$string['setup_done']       = '✅ <strong>Setup completed on {$a}</strong> — Everything was configured automatically when the plugin was installed.';

// Status section
$string['status_title']             = '📊 Configuration status';
$string['status_ws_enabled']        = 'Web Services enabled';
$string['status_rest_enabled']      = 'REST protocol enabled';
$string['status_service_created']   = 'Service "WooCommerce Bridge" created';
$string['status_token_generated']   = 'Access token generated';
$string['status_ws_user']           = 'Service user <code>woocommerce_ws</code>';
$string['badge_active']             = 'Active';
$string['badge_inactive']           = 'Inactive';
$string['badge_active_functions']   = 'Active · {$a} functions';
$string['badge_not_found']          = 'Not found';
$string['badge_valid']              = 'Valid';

// Token & URL section
$string['credentials_title']        = '🔑 Data to configure in WordPress';
$string['credentials_intro']        = 'Copy these two values and paste them in the WordPress plugin: <strong>Moodle Bridge → ⚙️ Settings</strong>';
$string['moodle_url_label']         = '🔗 Moodle URL';
$string['copy_url_btn']             = '📋 Copy URL';
$string['token_label']              = '🔐 Access token (Web Service)';
$string['token_not_generated']      = '— Not generated —';
$string['copy_token_btn']           = '📋 Copy token';
$string['regen_token_btn']          = '🔄 Regenerate token';
$string['regen_confirm']            = 'Regenerate the token? The previous token will stop working.';
$string['regen_success']            = 'Token regenerated successfully.';
$string['token_warning']            = '⚠️ <strong>Important:</strong> Save the token in a safe place. If you regenerate the token, you must also update it in WordPress.';

// Next steps section
$string['steps_title']              = '🚀 What to do now in WordPress';
$string['step1']                    = 'Install the <strong>WooCommerce Moodle Bridge</strong> plugin in WordPress (Plugins → Add new → Upload plugin).';
$string['step2']                    = 'Go to <strong>Moodle Bridge → ⚙️ Settings</strong> and paste the Moodle URL and token from above.';
$string['step3']                    = 'Click <strong>"🔌 Test connection"</strong> to confirm everything works.';
$string['step4']                    = 'Go to <strong>Moodle Bridge → 🔄 Sync</strong> and sync the courses.';
$string['step5']                    = 'Edit each product in WooCommerce → <strong>🎓 Moodle</strong> tab → select the linked course.';
$string['step6']                    = '⚠️ Remember to enable <strong>Manual Enrollment</strong> in each Moodle course: <em>Course → Administration → Users → Enrollment methods</em>.';

// Functions table section
$string['functions_title']          = '⚙️ Functions configured in the service';
$string['functions_col_name']       = 'Function';
$string['functions_col_desc']       = 'Purpose';

// Function descriptions
$string['fn_create_users']          = 'Create the student user in Moodle';
$string['fn_get_users']             = 'Check if the student already exists';
$string['fn_delete_users']          = 'Delete user when order is cancelled/refunded';
$string['fn_enrol_users']           = 'Enroll the student in the course';
$string['fn_unenrol_users']         = 'Unenroll the student when order is cancelled/refunded';
$string['fn_get_courses']           = 'List available courses';
$string['fn_get_site_info']         = 'Verify the connection with Moodle';

// Copy button JS feedback
$string['copied']                   = '✅ Copied!';
