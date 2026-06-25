<?php
/**
 * index.php — Main page of the WooCommerce Bridge Setup plugin.
 *
 * Shows configuration status, the generated token,
 * and allows regenerating the token if needed.
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once(__DIR__ . '/db/install.php');

// Admins only
require_login();
require_capability('moodle/site:config', context_system::instance());

// ── Action: regenerate token ──────────────────────────────────────────────────
if ( optional_param('action', '', PARAM_ALPHA) === 'regenerate' ) {
    require_sesskey();

    $service_id = (int) get_config('local_woosetup', 'service_id');
    $ws_user_id = (int) get_config('local_woosetup', 'ws_user_id');

    if ( $service_id && $ws_user_id ) {
        $DB->delete_records('external_tokens', [
            'userid'            => $ws_user_id,
            'externalserviceid' => $service_id,
        ]);

        $new_token                    = new stdClass();
        $new_token->token             = md5(uniqid(rand(), true));
        $new_token->tokentype         = EXTERNAL_TOKEN_PERMANENT;
        $new_token->userid            = $ws_user_id;
        $new_token->externalserviceid = $service_id;
        $new_token->contextid         = context_system::instance()->id;
        $new_token->creatorid         = $ws_user_id;
        $new_token->timecreated       = time();
        $new_token->validuntil        = 0;

        $DB->insert_record('external_tokens', $new_token);
        set_config('ws_token', $new_token->token, 'local_woosetup');
    }

    redirect(
        new moodle_url('/local/woosetup/index.php'),
        get_string('regen_success', 'local_woosetup'),
        2
    );
}

// ── Plugin data ───────────────────────────────────────────────────────────────
$token      = get_config('local_woosetup', 'ws_token');
$moodle_url = get_config('local_woosetup', 'moodle_url') ?: $CFG->wwwroot;
$setup_done = get_config('local_woosetup', 'setup_done');
$service_id = (int) get_config('local_woosetup', 'service_id');
$ws_user_id = (int) get_config('local_woosetup', 'ws_user_id');

// Verify actual state in the DB
$ws_enabled   = (bool) get_config('core', 'enablewebservices');
$protocols    = explode(',', (string) get_config('core', 'webserviceprotocols'));
$rest_enabled = in_array('rest', $protocols, true);
$service_ok   = $service_id && $DB->record_exists('external_services', ['id' => $service_id, 'enabled' => 1]);
$token_ok     = ! empty($token) && $DB->record_exists('external_tokens', ['token' => $token]);

// Count service functions
$functions_count = $service_id
    ? $DB->count_records('external_services_functions', ['externalserviceid' => $service_id])
    : 0;

// ── Page setup ────────────────────────────────────────────────────────────────
$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/local/woosetup/index.php'));
$PAGE->set_title(get_string('page_title', 'local_woosetup'));
$PAGE->set_heading(get_string('page_heading', 'local_woosetup'));

echo $OUTPUT->header();

$regen_url = new moodle_url('/local/woosetup/index.php', [
    'action'  => 'regenerate',
    'sesskey' => sesskey(),
]);
?>

<style>
.woo-setup-wrap  { max-width:760px; margin:0 auto; font-family:inherit; }
.woo-card        { background:#fff; border:1px solid #dee2e7; border-radius:10px; padding:24px 28px; margin-bottom:20px; }
.woo-card h2     { margin:0 0 16px; font-size:18px; padding-bottom:12px; border-bottom:1px solid #f0f0f0; }

/* Status items */
.woo-checklist   { list-style:none; padding:0; margin:0; }
.woo-checklist li { display:flex; align-items:center; gap:10px; padding:8px 0; border-bottom:1px solid #f8f8f8; font-size:14px; }
.woo-checklist li:last-child { border-bottom:none; }
.woo-check-icon  { font-size:18px; width:24px; text-align:center; flex-shrink:0; }
.woo-check-label { flex:1; }
.woo-check-ok    { color:#15803d; }
.woo-check-err   { color:#dc2626; }

/* Token box */
.woo-token-box {
    background: #f0f9ff;
    border: 2px solid #38bdf8;
    border-radius: 8px;
    padding: 16px 20px;
    margin: 16px 0;
}
.woo-token-label  { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#0369a1; margin:0 0 8px; }
.woo-token-value  { font-family:monospace; font-size:15px; background:#fff; border:1px solid #bae6fd; border-radius:6px; padding:10px 14px; word-break:break-all; color:#0c4a6e; }
.woo-token-actions { margin-top:12px; display:flex; gap:10px; align-items:center; }

/* URL box */
.woo-url-box      { background:#f8fafc; border:1px solid #e5e7eb; border-radius:6px; padding:10px 14px; font-family:monospace; font-size:14px; color:#374151; margin:8px 0; }

/* Steps */
.woo-steps        { counter-reset:step; padding:0; margin:0; list-style:none; }
.woo-steps li     { counter-increment:step; display:flex; gap:14px; padding:12px 0; border-bottom:1px solid #f3f4f6; font-size:14px; align-items:flex-start; }
.woo-steps li:last-child { border-bottom:none; }
.woo-step-num     { background:#2563eb; color:#fff; border-radius:50%; width:26px; height:26px; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; flex-shrink:0; }
.woo-step-body    { flex:1; line-height:1.6; }
.woo-step-body code { background:#f3f4f6; padding:2px 6px; border-radius:4px; font-size:12px; }

/* Alert */
.woo-alert        { padding:14px 16px; border-radius:8px; font-size:14px; margin:0 0 16px; }
.woo-alert-success { background:#f0fdf4; border-left:4px solid #16a34a; color:#14532d; }
.woo-alert-warning { background:#fef9c3; border-left:4px solid #ca8a04; color:#713f12; }

.woo-btn          { display:inline-block; padding:8px 16px; border-radius:6px; font-size:13px; font-weight:600; text-decoration:none; border:none; cursor:pointer; }
.woo-btn-primary  { background:#2563eb; color:#fff; }
.woo-btn-primary:hover { background:#1d4ed8; color:#fff; }
.woo-btn-danger   { background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; }
.woo-btn-danger:hover { background:#fecaca; color:#dc2626; }

.woo-copy-btn     { background:#e0f2fe; color:#0369a1; border:1px solid #7dd3fc; padding:6px 12px; border-radius:5px; cursor:pointer; font-size:12px; font-weight:600; }
.woo-copy-btn:hover { background:#bae6fd; }

.woo-badge        { display:inline-block; padding:2px 8px; border-radius:20px; font-size:11px; font-weight:700; }
.woo-badge-ok     { background:#dcfce7; color:#15803d; }
.woo-badge-err    { background:#fee2e2; color:#dc2626; }
</style>

<div class="woo-setup-wrap">

  <!-- Header -->
  <div class="woo-card" style="background:linear-gradient(135deg,#1d4ed8,#2563eb);color:#fff;border:none;">
    <div style="display:flex;align-items:center;gap:16px;">
      <span style="font-size:48px;line-height:1;">🔌</span>
      <div>
        <h1 style="margin:0 0 4px;color:#fff;font-size:22px;">WooCommerce Bridge</h1>
        <p style="margin:0;color:#bfdbfe;font-size:14px;"><?php echo get_string('header_subtitle', 'local_woosetup'); ?></p>
      </div>
    </div>
  </div>

  <?php if ( $setup_done ) : ?>
  <div class="woo-alert woo-alert-success">
    <?php echo get_string('setup_done', 'local_woosetup', userdate($setup_done, get_string('strftimedatetimeshort', 'langconfig'))); ?>
  </div>
  <?php endif; ?>

  <!-- System status -->
  <div class="woo-card">
    <h2><?php echo get_string('status_title', 'local_woosetup'); ?></h2>
    <ul class="woo-checklist">
      <li>
        <span class="woo-check-icon <?php echo $ws_enabled ? 'woo-check-ok' : 'woo-check-err'; ?>">
          <?php echo $ws_enabled ? '✅' : '❌'; ?>
        </span>
        <span class="woo-check-label"><?php echo get_string('status_ws_enabled', 'local_woosetup'); ?></span>
        <span class="woo-badge <?php echo $ws_enabled ? 'woo-badge-ok' : 'woo-badge-err'; ?>">
          <?php echo $ws_enabled ? get_string('badge_active', 'local_woosetup') : get_string('badge_inactive', 'local_woosetup'); ?>
        </span>
      </li>
      <li>
        <span class="woo-check-icon <?php echo $rest_enabled ? 'woo-check-ok' : 'woo-check-err'; ?>">
          <?php echo $rest_enabled ? '✅' : '❌'; ?>
        </span>
        <span class="woo-check-label"><?php echo get_string('status_rest_enabled', 'local_woosetup'); ?></span>
        <span class="woo-badge <?php echo $rest_enabled ? 'woo-badge-ok' : 'woo-badge-err'; ?>">
          <?php echo $rest_enabled ? get_string('badge_active', 'local_woosetup') : get_string('badge_inactive', 'local_woosetup'); ?>
        </span>
      </li>
      <li>
        <span class="woo-check-icon <?php echo $service_ok ? 'woo-check-ok' : 'woo-check-err'; ?>">
          <?php echo $service_ok ? '✅' : '❌'; ?>
        </span>
        <span class="woo-check-label"><?php echo get_string('status_service_created', 'local_woosetup'); ?></span>
        <span class="woo-badge <?php echo $service_ok ? 'woo-badge-ok' : 'woo-badge-err'; ?>">
          <?php echo $service_ok
            ? get_string('badge_active_functions', 'local_woosetup', $functions_count)
            : get_string('badge_not_found', 'local_woosetup'); ?>
        </span>
      </li>
      <li>
        <span class="woo-check-icon <?php echo $token_ok ? 'woo-check-ok' : 'woo-check-err'; ?>">
          <?php echo $token_ok ? '✅' : '❌'; ?>
        </span>
        <span class="woo-check-label"><?php echo get_string('status_token_generated', 'local_woosetup'); ?></span>
        <span class="woo-badge <?php echo $token_ok ? 'woo-badge-ok' : 'woo-badge-err'; ?>">
          <?php echo $token_ok ? get_string('badge_valid', 'local_woosetup') : get_string('badge_not_found', 'local_woosetup'); ?>
        </span>
      </li>
      <li>
        <span class="woo-check-icon woo-check-ok">✅</span>
        <span class="woo-check-label"><?php echo get_string('status_ws_user', 'local_woosetup'); ?></span>
        <span class="woo-badge woo-badge-ok">ID: <?php echo $ws_user_id; ?></span>
      </li>
    </ul>
  </div>

  <!-- Token & URL -->
  <div class="woo-card">
    <h2><?php echo get_string('credentials_title', 'local_woosetup'); ?></h2>
    <p style="color:#6b7280;font-size:14px;margin:0 0 16px;">
      <?php echo get_string('credentials_intro', 'local_woosetup'); ?>
    </p>

    <p style="font-weight:600;margin:0 0 6px;font-size:13px;"><?php echo get_string('moodle_url_label', 'local_woosetup'); ?></p>
    <div class="woo-url-box" id="moodle-url"><?php echo s($moodle_url); ?></div>
    <button class="woo-copy-btn" onclick="copyText('moodle-url', this)"><?php echo get_string('copy_url_btn', 'local_woosetup'); ?></button>

    <div class="woo-token-box" style="margin-top:20px;">
      <p class="woo-token-label"><?php echo get_string('token_label', 'local_woosetup'); ?></p>
      <div class="woo-token-value" id="ws-token">
        <?php echo $token ? s($token) : get_string('token_not_generated', 'local_woosetup'); ?>
      </div>
      <div class="woo-token-actions">
        <?php if ($token) : ?>
          <button class="woo-copy-btn" onclick="copyText('ws-token', this)"><?php echo get_string('copy_token_btn', 'local_woosetup'); ?></button>
        <?php endif; ?>
        <a href="<?php echo $regen_url->out(); ?>" class="woo-btn woo-btn-danger"
           onclick="return confirm('<?php echo get_string('regen_confirm', 'local_woosetup'); ?>')">
          <?php echo get_string('regen_token_btn', 'local_woosetup'); ?>
        </a>
      </div>
    </div>

    <div class="woo-alert woo-alert-warning" style="margin-top:16px;">
      <?php echo get_string('token_warning', 'local_woosetup'); ?>
    </div>
  </div>

  <!-- Next steps in WordPress -->
  <div class="woo-card">
    <h2><?php echo get_string('steps_title', 'local_woosetup'); ?></h2>
    <ol class="woo-steps">
      <?php
      for ($i = 1; $i <= 6; $i++) :
      ?>
      <li>
        <span class="woo-step-num"><?php echo $i; ?></span>
        <span class="woo-step-body"><?php echo get_string('step' . $i, 'local_woosetup'); ?></span>
      </li>
      <?php endfor; ?>
    </ol>
  </div>

  <!-- Service functions -->
  <div class="woo-card">
    <h2><?php echo get_string('functions_title', 'local_woosetup'); ?></h2>
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
      <thead>
        <tr style="background:#f8fafc;">
          <th style="text-align:left;padding:8px 12px;border-bottom:2px solid #e5e7eb;"><?php echo get_string('functions_col_name', 'local_woosetup'); ?></th>
          <th style="text-align:left;padding:8px 12px;border-bottom:2px solid #e5e7eb;"><?php echo get_string('functions_col_desc', 'local_woosetup'); ?></th>
        </tr>
      </thead>
      <tbody>
        <?php
        $fns = [
            'core_user_create_users'        => get_string('fn_create_users',  'local_woosetup'),
            'core_user_get_users'           => get_string('fn_get_users',     'local_woosetup'),
            'core_user_delete_users'        => get_string('fn_delete_users',  'local_woosetup'),
            'enrol_manual_enrol_users'      => get_string('fn_enrol_users',   'local_woosetup'),
            'enrol_manual_unenrol_users'    => get_string('fn_unenrol_users', 'local_woosetup'),
            'core_course_get_courses'       => get_string('fn_get_courses',   'local_woosetup'),
            'core_webservice_get_site_info' => get_string('fn_get_site_info', 'local_woosetup'),
        ];
        $alt = false;
        foreach ($fns as $fn => $desc) :
            $alt = !$alt;
        ?>
        <tr style="background:<?php echo $alt ? '#fff' : '#f8fafc'; ?>">
          <td style="padding:9px 12px;border-bottom:1px solid #f0f0f0;">
            <code style="background:#e0f2fe;color:#0369a1;padding:2px 7px;border-radius:4px;"><?php echo $fn; ?></code>
          </td>
          <td style="padding:9px 12px;border-bottom:1px solid #f0f0f0;color:#6b7280;"><?php echo $desc; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>

<script>
var WMB_Copied = <?php echo json_encode(get_string('copied', 'local_woosetup')); ?>;
function copyText(elementId, btn) {
    var text = document.getElementById(elementId).innerText.trim();
    navigator.clipboard.writeText(text).then(function() {
        var original = btn.innerText;
        btn.innerText = WMB_Copied;
        btn.style.background = '#dcfce7';
        setTimeout(function() {
            btn.innerText = original;
            btn.style.background = '';
        }, 2000);
    });
}
</script>

<?php echo $OUTPUT->footer(); ?>
