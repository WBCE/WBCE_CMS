<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @file       install/update.php
 * @brief      Upgrade script with live streaming progress feedback.
 *             Uses the same visual style as the installer (install.css, logo, cards).
 * @copyright  2026 WBCE CMS Project
 * @license    GNU/GPL 2  https://www.gnu.org/licenses/gpl-2.0.html
 */

/**
 * Phase 1 (GET / first visit):  Backup confirmation form
 * Phase 2 (POST confirmed):     Streamed update progress
 */

// ── Initialize and Boot WBCE ─────────────────────────────────────────────────

defined('WB_UPGRADE_SCRIPT') or define('WB_UPGRADE_SCRIPT', true);
defined('WB_SECFORM_TIMEOUT') or define('WB_SECFORM_TIMEOUT', 7200);
defined('WB_PATH') or define('WB_PATH', rtrim(dirname(__DIR__), '/\\'));

// helper_functions.php first: its log_*() are the ones this script uses.
// AddonService.php declares capture-aware ones of the same names (guarded
// by function_exists()) and may already be loaded while config.php boots
// (the module advisories read info.php through it) — then the unguarded
// ones here would be a "Cannot redeclare" fatal error.
require_once __DIR__ . '/helper_functions.php';
require_once WB_PATH . '/config.php';

// Guard anything that might be missing on very old installs
defined('ADMIN_PATH') or 
    define('ADMIN_PATH', WB_PATH . '/' . (defined('ADMIN_DIRECTORY') ? ADMIN_DIRECTORY : 'admin'));
defined('ADMIN_URL')  or 
    define('ADMIN_URL',  (defined('WB_URL') ? WB_URL : '') . '/' . (defined('ADMIN_DIRECTORY') ? ADMIN_DIRECTORY : 'admin'));


// ── Language ──────────────────────────────────────────────────────────────────
// Main app languages/*.php is always present on disk (install & update run against
// a real WBCE file tree) and carries $SIGNAL entries — e.g. RM_* removal signals —
// that install/languages/*.php does not duplicate. Load it first as the base, then
// let the install-specific file provide/override its own TXT/MSG/SIGNAL strings.
$mainLangDir = WB_PATH . '/languages/';
$langDir = __DIR__ . '/languages/';

$mainEnFile = $mainLangDir . 'EN.php';
if (is_readable($mainEnFile)) include $mainEnFile;

$enFile = $langDir . 'EN.php';
if (is_readable($enFile)) include $enFile;

// Safe default before any condition
$langCode = 'EN';
if (!empty($_GET['lang'])  && is_string($_GET['lang']))          $langCode = strtoupper(trim($_GET['lang']));
elseif (!empty($_POST['lang']) && is_string($_POST['lang']))     $langCode = strtoupper(trim($_POST['lang']));
elseif (defined('DEFAULT_LANGUAGE') && DEFAULT_LANGUAGE !== '')  $langCode = strtoupper(trim(DEFAULT_LANGUAGE));
if (!preg_match('/^[A-Z]{1,5}$/', $langCode))                    $langCode = 'EN';

if ($langCode !== 'EN') {
    $mainFilePath = $mainLangDir . $langCode . '.php';
    if (is_readable($mainFilePath)) include $mainFilePath;

    $filePath = $langDir . $langCode . '.php';
    if (is_readable($filePath)) include $filePath;
}

function check_wb_tables(): array
{
    global $database, $table_list;
    // listTables(), not SHOW TABLES LIKE: that fails on SQLite, the list stays
    // empty and every core module runs install.php instead of upgrade.php.
    $found = [];
    foreach ($database->listTables(TABLE_PREFIX) as $table) {
        $name = substr($table, strlen(TABLE_PREFIX));
        if (in_array($name, $table_list, true)) $found[] = $name;
    }
    return $found;
}

/**
 * True only if $path exists below WB_PATH with exactly this spelling.
 * On case-insensitive file systems (Windows, macOS) is_dir() finds
 * include/PHPMailer/ for the entry include/phpmailer/ — the removal
 * would delete the library that was just uploaded.
 */
function pathExistsExactCase(string $path): bool
{
    $base = str_replace('\\', '/', WB_PATH);
    $rel  = trim(substr(str_replace('\\', '/', $path), strlen($base)), '/');
    $dir  = $base;
    foreach (explode('/', $rel) as $part) {
        if ($part === '') continue;
        $entries = @scandir($dir);
        if ($entries === false || !in_array($part, $entries, true)) return false;
        $dir .= '/' . $part;
    }
    return true;
}

/**
 * Installed modules that do not work with this version as they are — listed
 * before the update starts, which waits for the administrator to confirm.
 *
 *   advisories  known ones (admin/interface/module_advisories.php, 'breaks')
 *   failures    init files that threw while this request booted (caught by
 *               framework/initialize.php), keyed by directory: name, message
 *   deactivate  directory => name of those the update may deactivate until
 *               a fixed version is installed: breaks 'site', and failures
 *   recommend   listed ones without 'breaks' (security hole, corrected or
 *               recommended version) — shown, but nothing to confirm;
 *               security ones first
 *
 * Built from the installation itself in both phases — nothing of it travels
 * in the form.
 */
function moduleGate(): array
{
    global $database;
    $all        = wbceAdvisories();
    $advisories = array_values(array_filter($all, fn(array $a): bool => $a['breaks'] !== ''));
    $recommend  = array_values(array_filter($all, fn(array $a): bool => $a['breaks'] === ''));
    $rank       = ['critical' => 0, 'warn' => 1, 'notice' => 2];
    usort($recommend, fn(array $a, array $b): int => ($rank[$a['level']] ?? 3) <=> ($rank[$b['level']] ?? 3));
    $listed     = array_column($advisories, 'addon');

    $failures = [];
    foreach (wbceInitFailures() as $dir => $f) {
        $info = (string) @file_get_contents(WB_PATH . '/modules/' . $dir . '/info.php');
        $core = AddonService::readInfoVars(['module_level', 'core'], $info);
        if (in_array($dir, $listed, true) || $core['module_level'] === 'core' || $core['core'] === true) {
            continue; // a listed one has its own text; a core module is not for us to switch off
        }
        $failures[$dir] = [
            'name'    => (string) ($database->fetchValue('SELECT `name` FROM `{TP}addons` WHERE `directory` = ?', [$dir]) ?: $dir),
            'message' => $f['message'],
        ];
    }

    $deactivate = [];
    foreach ($failures as $dir => $f) {
        $deactivate[$dir] = $f['name'];
    }
    foreach ($advisories as $a) {
        if ($a['breaks'] === 'site' && $a['active']) {
            $deactivate[$a['addon']] = $a['name'];
        }
    }

    // one whose init file failed is already in the list to confirm
    $recommend = array_values(array_filter($recommend, fn(array $a): bool => !isset($failures[$a['addon']])));

    return ['advisories' => $advisories, 'failures' => $failures, 'deactivate' => $deactivate, 'recommend' => $recommend];
}

// ── Decide which phase to show ────────────────────────────────────────────────

$confirmed = isset($_POST['backup_confirmed']) && $_POST['backup_confirmed'] === 'confirmed';
$gate      = moduleGate();
$gateShown = $gate['advisories'] !== [] || $gate['failures'] !== [];

// ── Phase 1: Backup confirmation form ────────────────────────────────────────

if (!$confirmed) {

    // Need a DB connection just for reading version — isolated try/catch
    // Settings::setup() runs in initialize.php (via config.php).
    // All settings are now available as constants — no extra DB query needed.
    $oldWbceVersion = defined('WBCE_VERSION') ? (string)WBCE_VERSION : '';
    $oldWbceTag     = defined('WBCE_TAG')     ? (string)WBCE_TAG     : '';

    $vFile = ADMIN_PATH . '/interface/version.php';
    if (is_readable($vFile)) include_once $vFile;

    $oldVersion = $oldWbceVersion ? "WBCE v{$oldWbceVersion}" : 'Unknown / WB Classic';
    $oldTag     = $oldWbceTag;
    $newVersion = defined('NEW_WBCE_VERSION') ? 'WBCE v' . NEW_WBCE_VERSION : 'WBCE (current)';
    $newTag     = defined('NEW_WBCE_TAG') ? NEW_WBCE_TAG : '';

    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WBCE CMS Update</title>
<link href="./assets/install.css" rel="stylesheet">
<link href="./favicon.png" rel="icon" type="image/png">
</head>
<body>
<div class="page-wrapper">

  <header class="site-header">
    <div class="logo-wrap">
      <img src="./assets/wbce_logo.svg" alt="WBCE CMS Logo">
    </div>
    <div class="wizard-title">
      <span class="version-badge">Update Wizard
        <svg width="10" height="10" viewBox="0 0 10 10"><circle cx="5" cy="5" r="4" fill="#f6ad55" opacity=".8"/></svg>
        <?= defined('NEW_WBCE_VERSION') ? _h(NEW_WBCE_VERSION) : '' ?>
      </span>
    </div>
  </header>

<?php if ($gateShown): ?>
  <!-- Modules that do not work with this version: the update waits for the
       confirmation below (checked again in phase 2) -->
  <div class="card" id="module-gate">
    <div class="card-header">
      <div class="step-badge" style="background:linear-gradient(135deg,#f56565,#c53030)">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
          <rect x="3" y="14" width="7" height="7"/><line x1="14" y1="14" x2="21" y2="21"/><line x1="21" y1="14" x2="14" y2="21"/>
        </svg>
      </div>
      <div class="card-header-text">
        <h2><?= _h($TXT['gate_heading']) ?></h2>
        <p><?= _h($TXT['gate_subheading']) ?></p>
      </div>
    </div>
    <div class="card-body">
      <p class="gate-intro"><?= _h($TXT['gate_intro']) ?></p>
<?php foreach ($gate['advisories'] as $a): ?>
      <div class="update-notice update-notice-<?= wbceAdvisoryTone($a) ?>">
        <?= wbceAdvisoryShortHtml($a, $langCode) ?>
<?php if ($a['breaks'] === 'site'): ?>
        <br><em><?= _h($TXT['gate_site_note']) ?></em>
<?php endif; ?>
      </div>
<?php endforeach; ?>
<?php foreach ($gate['failures'] as $f): ?>
      <div class="update-notice update-notice-critical">
        <strong><?= _h(sprintf($TXT['gate_failed'], $f['name'])) ?></strong><br>
        <code><?= _h($f['message']) ?></code><br>
        <?= _h($TXT['gate_failed_hint']) ?>
      </div>
<?php endforeach; ?>
<?php if ($gate['deactivate'] !== []): ?>
      <label class="check-label">
        <input type="checkbox" name="modules_deactivate" value="1" form="update-form" checked>
        <?= _h(sprintf($TXT['gate_deactivate'], implode(', ', $gate['deactivate']))) ?>
      </label>
<?php endif; ?>
      <label class="check-label">
        <input type="checkbox" name="modules_confirmed" value="confirmed" form="update-form" required>
        <strong><?= _h($TXT['gate_confirm']) ?></strong>
      </label>
    </div>
  </div>
<?php endif; ?>

<?php if ($gate['recommend'] !== []): ?>
  <!-- Recommended module updates: nothing to confirm -->
  <div class="card" id="module-recommend">
    <div class="card-header">
      <div class="step-badge" style="background:linear-gradient(135deg,#63b3ed,#3182ce)">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
        </svg>
      </div>
      <div class="card-header-text">
        <h2><?= _h($TXT['rec_heading']) ?></h2>
        <p><?= _h($TXT['rec_subheading']) ?></p>
      </div>
    </div>
    <div class="card-body">
<?php foreach ($gate['recommend'] as $a): ?>
      <div class="update-notice update-notice-<?= wbceAdvisoryTone($a) ?>">
        <?= wbceAdvisoryShortHtml($a, $langCode) ?>
      </div>
<?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

  <div class="card">
    <div class="card-header">
      <div class="step-badge" style="background:linear-gradient(135deg,#f6ad55,#ed8936)">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div class="card-header-text">
        <h2><?= _h($TXT['upgrade_heading'] ?? 'Before you start — create a backup!') ?></h2>
        <p><?= _h($TXT['upgrade_subheading'] ?? 'This script modifies the database and file structure.') ?></p>
      </div>
    </div>

    <div class="card-body">

      <div class="version-comparison">
        <div class="version-box current">
          <div class="label"><?= _h($TXT['current_version'] ?? 'Installed') ?></div>
          <div class="version-number"><?= _h($oldVersion) ?></div>
          <div class="version-tag"><?= _h($oldTag) ?></div>
        </div>
        <div class="arrow-container">
          <div class="big-arrow">→</div>
          <div class="arrow-label">Upgrade</div>
        </div>
        <div class="version-box target">
          <div class="label"><?= _h($TXT['target_version'] ?? 'Target') ?></div>
          <div class="version-number"><?= _h($newVersion) ?></div>
          <div class="version-tag"><?= _h($newTag) ?></div>
        </div>
      </div>

      <div class="req-item"><code><?=$TXT['disclaimer'] ?></code></div>
      <br>
      <div class="warningbox" style="margin-bottom:20px">
        <p><?= sprintf($TXT['upgrade_warning'], '/pages') ?></p>
      </div>
      <br>

      <form id="update-form" method="post" action="update.php">
        <input type="hidden" name="backup_confirmed" value="confirmed">
        <input type="hidden" name="lang" value="<?= _h($langCode) ?>">

        <label class="check-label">
          <input type="checkbox" id="confirm-check" required>
          <?= sprintf($TXT['upgrade_confirm'], '/pages') ?>
        </label>

        <div style="margin-top:20px">
          <button type="submit" class="install-btn" id="btn-update" disabled>
            &#9654;&nbsp; <?= _h($TXT['proceed_upgrade'] ?? 'Start Update') ?>
          </button>
        </div>
      </form>

    </div>
  </div>

  <!-- Progress card — hidden until update starts -->
  <div id="progress-card" class="card" style="display:none">
    <div class="card-header">
      <div class="step-badge" style="background:linear-gradient(135deg,#48bb78,#38a169)">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
        </svg>
      </div>
      <div class="card-header-text">
        <h2>Update in progress&hellip;</h2>
        <p id="phase-label">Starting&hellip;</p>
      </div>
    </div>
    <div class="card-body">
      <div class="progress-wrap">
        <div class="progress-track">
          <div class="progress-fill" id="progress-fill" style="width:0%"></div>
        </div>
        <span class="progress-pct" id="progress-label">0%</span>
      </div>
      <div class="install-log" id="update-log"></div>
      <div class="update-notices" id="update-notices" style="display:none"></div>
      <div class="install-actions" id="update-actions" style="display:none"></div>
    </div>
  </div>

  <div class="page-footer"></div>
</div>

<script>
const I18N = {
    currLang:        <?= json_encode($langCode) ?>,
    upgradeComplete: <?= json_encode($TXT['update_complete']   ?? '✓ Update complete!') ?>,
    updateFailed:    <?= json_encode($TXT['update_failed']     ?? 'Update had errors — check the log above.') ?>,
    loginToBackend:  <?= json_encode($TXT['progress_go_admin'] ?? 'Login to Backend') ?>,
    runAgain:        <?= json_encode($TXT['run_again']         ?? 'Run again') ?>,
    startingUpdate:  <?= json_encode($TXT['starting_update']   ?? 'Starting update…') ?>
};
const ADMIN_URL = <?= json_encode(ADMIN_URL) ?>;
</script>
<script src="./assets/log_export.js" type="text/javascript"></script>
<script>
WbceLogExport.init({
    logSelector: '#update-log',
    filePrefix:  'wbce-update-log',
    title:       'WBCE CMS — Update log',
    version:     <?= json_encode(defined('NEW_WBCE_VERSION') ? NEW_WBCE_VERSION : '') ?>,
    label:       <?= json_encode($TXT['btn_download_log']) ?>

});
</script>
<script src="./assets/upgrade.js" type="text/javascript"></script>
</body>
</html>
<?php
    exit; // Phase 1 done — wait for POST
}

// ── Phase 2: Streaming update ─────────────────────────────────────────────────

header('Content-Type: text/html; charset=utf-8');
header('X-Accel-Buffering: no');
header('Cache-Control: no-cache');

// FIX: ob_implicit_flush() does NOT end buffers — must end them first
while (ob_get_level()) ob_end_flush();
ob_implicit_flush(true);

// log_ok is the only log helper missing from helper_functions.php.
// log_info / log_warn / log_err / log_sep / is_fatal are already defined there.
// Wrapping everything in one if() and redefining them would cause
// "Cannot redeclare function" Fatal Error → HTTP 500.
if (!function_exists('log_ok')) {
    function log_ok(string $msg): void
    {
        echo '<div class="log-ok">✓ ' . _h($msg) . "</div>\n";
        flush();
    }
}

set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline): bool {
    // suppressed with @ — since PHP 8 the handler is called for those too
    if (!(error_reporting() & $errno)) return true;
    if (str_contains($errstr, 'already defined')) return true;
    $short = str_replace(WB_PATH, '', $errfile);
    $cls   = ($errno & (E_ERROR | E_USER_ERROR)) ? 'err' : 'warn';
    $icon  = ($errno & (E_ERROR | E_USER_ERROR)) ? '✗' : '⚠';
    echo '<div class="' . $cls . '">' . $icon . ' ' . _h($errstr)
       . " <small>($short:$errline)</small></div>\n";
    flush();
    return true;
});

// Load framework functions needed for load_module / load_template / load_language
require_once WB_PATH . '/framework/functions.php';
//// AddonService replaces functions.load_addons.php — no longer needed here
//    require_once WB_PATH . '/framework/functions.load_addons.php';
//}

$vFile = ADMIN_PATH . '/interface/version.php';
if (is_readable($vFile)) require_once $vFile;

// ── Connect to DB ─────────────────────────────────────────────────────────────

// $database is already created by initialize.php (via config.php)
// No second connection needed.
try {
    if (!isset($database) || !is_object($database)) {
        $database = new Database();
    }
    log_ok('Database connected');

    // Guard: prevent upgrade from WB-Classic < 2.7
    $_oldWbVer   = $database->fetchValue(
        'SELECT `value` FROM `{TP}settings` WHERE `name` = ? LIMIT 1', ['wb_version']
    );
    $_hasWbce    = $database->fetchValue(
        'SELECT `value` FROM `{TP}settings` WHERE `name` = ? LIMIT 1', ['wbce_version']
    );

    if ($_oldWbVer && !$_hasWbce) {
        if (version_compare($_oldWbVer, '2.7', '<')) {
            log_err("Cannot upgrade from WB-Classic {$_oldWbVer} — minimum is 2.7. Upgrade WB first.");
            exit;
        }
        log_info("Upgrading from WB-Classic {$_oldWbVer}");
    } else {
        log_info("Upgrading from WBCE " . ($database->fetchValue(
            'SELECT `value` FROM `{TP}settings` WHERE `name` = ?', ['wbce_version']
        ) ?: '?'));
    }

} catch (Throwable $e) {
    log_err('Database connection failed: ' . $e->getMessage());
    exit;
}

// ── Modules that do not work with this version (moduleGate()) ─────────────────
// Phase 1 listed them and asked for confirmation; a POST without it (sent
// before the list appeared, or by hand) changes nothing.
if ($gateShown && ($_POST['modules_confirmed'] ?? '') !== 'confirmed') {
    log_err($TXT['gate_not_confirmed']);
    exit;
}
$gateDeactivate = !empty($_POST['modules_deactivate']) ? $gate['deactivate'] : [];

// ── Config ────────────────────────────────────────────────────────────────────

$table_list = [
    'addons','blocking','groups','pages','search','sections','settings','users',
    'mod_droplets','mod_menu_link','mod_miniform','mod_news_img_posts',
    'mod_outputfilter_dashboard','mod_sitemap',
];

$aDefaultThemes = ['wbce_flat_theme','argos_theme_reloaded','fraggy-backend-theme'];

// FIX: DEFAULT_THEME constant not yet defined — read directly from DB
$_currentTheme = (string)($database->fetchValue(
    "SELECT `value` FROM `{TP}settings` WHERE `name` = ?", ['default_theme']
) ?: '');
$DEFAULT_THEME = in_array($_currentTheme, $aDefaultThemes) ? $_currentTheme : 'wbce_flat_theme';

// Minimal admin stub — AddonService::runScript() and some module scripts use $admin
if (!isset($GLOBALS['admin'])) {
    $GLOBALS['admin'] = new class {
        public function isAdmin(): bool      { return true; }
        public function isSuperAdmin(): bool { return true; }
        public function isLoggedIn(): bool   { return true; }
        public function get_user_id(): int   { return 1; }
        public function getFTAN(): string    { return ''; }
        public function checkFTAN(): bool    { return true; }
        public function get_permission(string $p): bool { return true; }
    };
}
$admin = $GLOBALS['admin'];


// =============================================================================
// PHASE 1 — Ensure DB tables exist
// =============================================================================

log_sep('Database tables');

$sqlFile = __DIR__ . '/sql/install_struct.sql';
if (!is_readable($sqlFile)) {
    log_warn('install_struct.sql not found');
} else {
    $created = 0;
    $database->importSql(
        $sqlFile,
        null,                                                                    
        true,                                                                    // preserve — no DROP TABLE
        'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci',     // {TABLE_ENGINE}  
        'collate utf8mb4_unicode_ci',                                           // {TABLE_COLLATION} 
        function (array $r, int $idx, int $total) use (&$created, $TXT): void {
            if (!$r['ok']) {
                log_warn('SQL: ' . $r['msg']);
            } elseif (str_starts_with($r['statement'], TABLE_PREFIX)) {
                $tbl = substr($r['statement'], strlen(TABLE_PREFIX));
                log_ok(sprintf($TXT['db_table_is_ready'] ?? 'Table `%s` ready', TABLE_PREFIX . $tbl));
                $created++;
            }
        }
    );
    log_ok("$created table(s) ensured");
}

$all_tables = check_wb_tables();

// =============================================================================
// PHASE 2 — Settings, DB fields, core module updates
// =============================================================================

log_sep('Settings & module updates');

Settings::set('default_theme',               $DEFAULT_THEME);
log_ok("default_theme = $DEFAULT_THEME");
Settings::set('er_level',                    'E3');
// Merge required blocked extensions into the existing setting instead of a
// conditional insert-only set — on upgrades this key already exists, so
// Settings::set(..., false) would silently no-op and never add newly
// required entries (e.g. "tpl", closing an elFinder upload bypass).
// html/xml-type files run script in the site's origin when opened directly
// (stored XSS against an administrator). svg/svgz stay allowed on purpose;
// media/.htaccess (protectMediaDirectory()) neutralises script in them.
$requiredUploadBlocklist = ['ph.*?', 'cgi', 'pl', 'pm', 'exe', 'com', 'bat', 'pif', 'cmd', 'src', 'asp', 'aspx', 'js', 'lnk', 'inc', 'tpl',
                            'html', 'htm', 'xhtml', 'xht', 'shtml', 'xml', 'xsl', 'xslt'];
$currentUploadBlocklist  = array_filter(array_map('trim', explode(',', (string) Settings::get('rename_files_on_upload', ''))));
$mergedUploadBlocklist   = array_unique(array_merge($currentUploadBlocklist, $requiredUploadBlocklist));
Settings::set('rename_files_on_upload', implode(',', $mergedUploadBlocklist));
Settings::set('sec_anchor',                  'wbce_', false);
Settings::set('redirect_timer',              '1500', false);
Settings::set('mediasettings',               '', false);
Settings::set('wb_secform_secret',           bin2hex(random_bytes(32)), false);
Settings::set('wb_secform_timeout',          '7200', false);
Settings::set('wb_secform_tokenname',        'formtoken', false);
Settings::delete('secure_form_module');
// fingerprinting and the secret rotation time were removed from SecureForm
Settings::delete('wb_secform_usefp');
Settings::delete('fingerprint_with_ip_octets');
Settings::delete('wb_secform_secrettime');
// frontend_signup used to be stored unchecked: the administrators group (or
// a group that no longer exists) switches the signup off
if (!(new GroupManager())->isValidSignupGroup((string) Settings::get('frontend_signup', 'false'))) {
    Settings::set('frontend_signup', 'false');
    log_warn('frontend_signup pointed to the administrators group or a missing group: signup switched off');
}
// page_trash is on ('inline') or off ('disabled'). The old third value
// 'separate' had no view of its own: pages deleted under it were marked
// deleted but shown nowhere. 'inline' brings them back into the page tree,
// where they can be restored or removed for good.
if (!in_array((string) Settings::get('page_trash', 'inline'), ['inline', 'disabled'], true)) {
    Settings::set('page_trash', 'inline');
    log_ok('page_trash = inline (the "separate" trash no longer exists)');
}
// 1.7.0: new group right "Preferences → Modify" (change own account data).
// Until now every account could; every existing group gets the right once,
// so nothing changes until an administrator takes it away. The marker keeps
// a later update from handing it back.
if (Settings::get('preferences_right_granted', null) === null) {
    foreach ($database->fetchAll("SELECT `group_id`, `system_permissions` FROM `{TP}groups`") as $_g) {
        $_perms = array_values(array_filter(explode(',', (string) $_g['system_permissions']), 'strlen'));
        $_add   = array_diff(['preferences', PermissionManager::OWN_DATA], $_perms);
        if ($_add) {
            $database->query(
                "UPDATE `{TP}groups` SET `system_permissions` = ? WHERE `group_id` = ?",
                [implode(',', array_merge($_perms, $_add)), (int) $_g['group_id']]
            );
            if ($database->hasError()) {
                log_warn('Group ' . (int) $_g['group_id'] . ': right "Preferences → Modify" not set: ' . $database->getError());
            }
        }
    }
    Settings::set('preferences_right_granted', '1');
    log_info('New group right "Preferences → Modify" granted to all existing groups');
}
log_ok('Settings updated');

// DB field additions
$newDbFields = [
    // table                 field                  definition
    ['{TP}pages',            'visibility_backup',   "VARCHAR(255) NOT NULL DEFAULT '' AFTER `visibility`"],
    ['{TP}mod_menu_link',    'redirect_type',       "INT          NOT NULL DEFAULT '302' AFTER `target_page_id`"],
    ['{TP}sections',         'namesection',         "VARCHAR(255) NULL"],
    ['{TP}users',            'signup_checksum',     "varchar(64)  NOT NULL DEFAULT ''"],
    ['{TP}users',            'signup_timestamp',    "INT          NOT NULL DEFAULT 0"],
    ['{TP}users',            'signup_timeout',      "INT          NOT NULL DEFAULT 0"],
    ['{TP}users',            'signup_confirmcode',  "varchar(64)  NOT NULL DEFAULT ''"],
    // new cols since 1.7.0
    ['{TP}addons',           'core',                "TINYINT(1)   NOT NULL DEFAULT 0"],
    ['{TP}addons',           'updated_when',        "INT          NOT NULL DEFAULT 0"],
    ['{TP}addons',           'updated_by',          "INT          NOT NULL DEFAULT 0"],
    ['{TP}groups',           'description',         "VARCHAR(255) NOT NULL DEFAULT '' AFTER `name`"],
    ['{TP}groups',           'default_module',      "VARCHAR(64)  NOT NULL DEFAULT '' AFTER `template_permissions`"],
    ['{TP}sections',         'modified_when',       "INT          NOT NULL DEFAULT 0 AFTER `namesection`"],
    ['{TP}sections',         'modified_by',         "INT          NOT NULL DEFAULT 0 AFTER `modified_when`"],
    ['{TP}users',            'signup_redirect',     "VARCHAR(1000) NOT NULL DEFAULT ''"],
];
// DB field additions — uses Database::fieldExists() / addField()
$fldNum = $fldAdd = $fldErr = 0;
foreach ($newDbFields as [$table, $field, $def]) {
    $fldNum++;
    if ($database->fieldExists($table, $field)) {
        log_info("`$table`.`$field` already exists — skipped");
        continue;
    }
    $database->addField($table, $field, $def);
    if ($database->hasError()) {
        log_warn("`$field` in `$table`: " . $database->getError());
        $fldErr++;
    } else {
        log_ok("`$field` added to `$table`");
        $fldAdd++;
    }
}
// `{TP}pages`.`slug` — not in use yet (planned for future slug-based routing).
// No unique index for now: existing dumps from before this column existed
// commonly have `slug` back-filled as '' rather than NULL, which a UNIQUE
// constraint rejects on reimport for any second such row.
if (!$database->fieldExists('{TP}pages', 'slug')) {
    $database->addField('{TP}pages', 'slug', "VARCHAR(255) NULL DEFAULT NULL AFTER `link`");
    // addField() strips AFTER automatically for SQLite
    if ($database->hasError()) {
        log_warn('`slug` in `{TP}pages`: ' . $database->getError());
    } else {
        log_ok('`slug` added to `{TP}pages`');
    }
} else {
    log_info('`{TP}pages`.`slug` already exists — skipped');
}



$dbFieldsLog = "{$fldNum} DB fields checked";
if($fldAdd > 0){
    $dbFieldsLog .= ", {$fldAdd} fields added";    
}
if($fldErr > 0){
    $dbFieldsLog .= ", {$fldErr} errors";    
}
log_ok($dbFieldsLog);

// Column type migrations — {TP}sections.publ_start / publ_end: VARCHAR → INT
// Safe: stored values are numeric strings ('0' or Unix timestamps); MODIFY COLUMN is idempotent.
log_sep('Column type migrations');
foreach (['publ_start', 'publ_end'] as $col) {
    $database->modifyField('{TP}sections', $col, "INT NOT NULL DEFAULT 0");
    if ($database->hasError()) {
        $err = $database->getError();
        if (str_contains($err, 'SQLite')) {
            log_info("`{TP}sections`.`$col` — SQLite: MODIFY COLUMN skipped (dynamic typing)");
        } else {
            log_warn("`{TP}sections`.`$col`: $err");
        }
    } else {
        log_ok("`{TP}sections`.`$col` → INT NOT NULL DEFAULT 0");
    }
}

// Users table fixes
// The column change is MySQL syntax; SQLite has no ALTER … CHANGE and no
// length limits, so there is nothing to widen there.
$userFixes = [
    "UPDATE `{TP}users` SET `group_id` = CAST(groups_id AS SIGNED)",
    "UPDATE `{TP}users` SET `group_id` = 1 WHERE FIND_IN_SET('1', groups_id) > '0'",
];
if ($database->getDriver() === 'sqlite') {
    log_info('`{TP}users`.`login_ip` — SQLite: CHANGE COLUMN skipped (no length limits)');
} else {
    array_unshift($userFixes, "ALTER TABLE `{TP}users` CHANGE `login_ip` `login_ip` VARCHAR(50) NOT NULL DEFAULT ''");
}
foreach ($userFixes as $usql) {
    $database->query($usql);
    if ($database->hasError()) log_warn($database->getError());
}
log_ok('Users table updated');

// ── Time zones: names instead of seconds (1.7.0) ─────────────────────────────
// Until 1.6.x this script reset every user's zone to '' on EACH run. Now old
// offsets are converted once into a zone with exactly that offset
// (DateTimeFormat::zoneFromOffset: 3600 → Etc/GMT-1); a value that is a name
// already stays as it is, so the step can run any number of times.
$database->modifyField('{TP}users', 'timezone', "VARCHAR(64) NOT NULL DEFAULT ''");
if ($database->hasError()) {
    $err = $database->getError();
    if (str_contains($err, 'SQLite')) {
        log_info('`{TP}users`.`timezone` — SQLite: MODIFY COLUMN skipped (no length limits)');
    } else {
        log_warn("`{TP}users`.`timezone`: $err");
    }
}
$tzConverted = 0;
$tzFixed     = 0;
foreach ($database->fetchAll('SELECT `user_id`, `timezone` FROM `{TP}users`') ?: [] as $u) {
    $old = (string) $u['timezone'];
    $new = DateTimeFormat::storedZone($old);
    if ($new === $old) {
        continue;
    }
    $database->query('UPDATE `{TP}users` SET `timezone` = ? WHERE `user_id` = ?', [$new, (int) $u['user_id']]);
    if ($database->hasError()) {
        log_warn('users.timezone #' . (int) $u['user_id'] . ': ' . $database->getError());
        continue;
    }
    $tzConverted++;
    $tzFixed += DateTimeFormat::isFixedOffsetZone($new) ? 1 : 0;
}
$oldDefault = trim((string) $database->fetchValue("SELECT `value` FROM `{TP}settings` WHERE `name` = 'default_timezone'"));
if ($oldDefault !== DEFAULT_TIMEZONE_NAME) {
    // DEFAULT_TIMEZONE_NAME is the old value read as a zone (Settings::setup())
    $database->query("UPDATE `{TP}settings` SET `value` = ? WHERE `name` = 'default_timezone'", [DEFAULT_TIMEZONE_NAME]);
    if ($database->hasError()) {
        log_warn('settings.default_timezone: ' . $database->getError());
    } else {
        log_ok("Default time zone: '$oldDefault' → " . DEFAULT_TIMEZONE_NAME);
    }
}
log_ok("Time zones stored as names ($tzConverted user value(s) converted)");
if (DateTimeFormat::isFixedOffsetZone(DEFAULT_TIMEZONE_NAME) || $tzFixed > 0) {
    log_warn('Time zones converted to fixed offsets (Etc/GMT…) have no daylight saving time. '
           . 'Please choose the real zone once in Settings (and users in "My data").');
}

// ── Core modules — install or upgrade ────────────────────────────────────────
$coreModules = [
    //$mod                     => $cfg[0] or $tableKey,          $install,  $upgrade
    'captcha_control'          => ['upgrade'], 
    'wysiwyg'                  => ['upgrade'],                                         //add utf8mb4_unicode_ci support
    'errorlogger'              => ['install'], 
    'droplets'                 => ['mod_droplets',               'install', 'upgrade'],
    'menu_link'                => ['mod_menu_link',              'install', 'upgrade'],
    'miniform'                 => ['mod_miniform',               'install', 'upgrade'],
    'news_img'                 => ['mod_news_img_posts',         'install', 'upgrade'],
    'outputfilter_dashboard'   => ['mod_outputfilter_dashboard', 'install', 'upgrade'],
    'sitemap'                  => ['mod_sitemap',                'install', 'upgrade'],
    'wbce_search'              => ['upgrade'],   // upgrade.php runs install.php first — fresh and existing alike
];

foreach ($coreModules as $mod => $cfg) {
    $infoFile = WB_PATH . "/modules/$mod/info.php";
    if (!file_exists($infoFile)) continue;

    // Determine install vs upgrade
    if (count($cfg) === 1) {
        $script = $cfg[0]; // not a table col but an action (upgrade|install)
    } else {
        [$tableKey, $install, $upgrade] = $cfg;
        $script = in_array($tableKey, $all_tables) ? $upgrade : $install;
    }

    $scriptFile = WB_PATH . "/modules/$mod/$script.php";
    if (is_readable($scriptFile)) {
        // built before the require: an upgrade script may overwrite $mod
        $doneMsg = "{$TXT['module']}: `$mod` — $script {$TXT['log_done']}";
        require_once $scriptFile;
        log_ok($doneMsg);
    } else {
        log_warn("{$TXT['module']}: `$mod` — $script.php {$TXT['log_not_found']}");
    }
}

// ── Setting-gated modules: run install only when the setting is absent  ──────
$settingGatedModules = [
    // module_dir       => {TP}settings setting-name 
    'CodeMirror_Config' => 'cmc_cfg',
    'tool_debug_dump'   => 'debug_dump_cfg',
];

foreach ($settingGatedModules as $mod => $settingKey) {
    if (!file_exists(WB_PATH . "/modules/$mod/info.php")) continue;

    if (Settings::get($settingKey, null) !== null) {   // default is false, not null
        log_info(sprintf($TXT['module_already_configured'] ?? 'Module `%s` already configured — skipped', $mod));
        continue;
    }
    $file = WB_PATH . "/modules/$mod/install.php";
    if (is_readable($file)) {
        require_once $file;
        log_ok("Module `$mod` installed");
    } else {
        log_warn("Module `$mod` — install.php not found");
    }
}

// ── Remove old conflicting modules ────────────────────────────────────────────
foreach (['output_filter', 'opf_simple_backend'] as $old) {
    $uninstall = WB_PATH . "/modules/$old/uninstall.php";
    if (file_exists($uninstall)) {
        include_once $uninstall;
        if (function_exists('opf_io_rmdir')) opf_io_rmdir(WB_PATH . "/modules/$old");
        $database->query("DELETE FROM `{TP}addons` WHERE `directory` = ? AND `type` = 'module'", [$old]);
        log_ok("Old module `$old` removed");
    }
}

// Search table fix
$database->query("UPDATE `{TP}search` SET `value`='false' WHERE `name`='cfg_enable_old_search'");

// =============================================================================
// PHASE 3 — Remove deprecated files and directories
// =============================================================================

log_sep('Removing deprecated files and directories');

$itemsToRemove = function_exists('arrayFromTextFile')
    ? arrayFromTextFile(__DIR__ . '/update_remove_list.txt')
    : [];

$pathMap = [
    '[ROOT]'      => '',
    '[ACCOUNT]'   => '/account',
    '[ADMIN]'     => '/' . substr(ADMIN_PATH, strlen(WB_PATH) + 1),
    '[FRAMEWORK]' => '/framework',
    '[INCLUDE]'   => '/include',
    '[LANGUAGES]' => '/languages',
    '[MEDIA]'     => defined('MEDIA_DIRECTORY') ? MEDIA_DIRECTORY : '/media',
    '[MODULES]'   => '/modules',
    '[PAGES]'     => defined('PAGES_DIRECTORY') ? PAGES_DIRECTORY : '/pages',
    '[TEMPLATE]'  => '/templates',
];

$removedFiles = $removedDirs = $failedRemove = 0;

foreach ($itemsToRemove as $item) {
    $path = WB_PATH . strtr($item, $pathMap);

    // exact spelling only — see pathExistsExactCase()
    if (!pathExistsExactCase($path)) continue;

    if (function_exists('removePath')) {
        $signal = removePath($path, false);
        switch ($signal) {
            case 'RM_FILE_OK':                 $removedFiles++; break;
            case 'RM_DIR_OK':                  $removedDirs++;  break;
            case 'RM_PATH_PERMISSION_DENIED':
            case 'RM_PATH_COULD_NOT_REMOVE':   $failedRemove++; break;
        }
        if (function_exists('log_path_removal')){
            if($signal === 'RM_PATH_NOT_FOUND') {
                // don't log if path doesn't exist
                continue;
            }
            log_path_removal($signal, $item);
        }
    } else {
        // Fallback: simple remove
        if (is_file($path)) {
            @unlink($path) ? $removedFiles++ : $failedRemove++;
        } elseif (is_dir($path)) {
            @rmdir($path) ? $removedDirs++ : $failedRemove++;
        }
    }
}

$summary = sprintf($TXT['paths_removed'] ?? '%d file(s) and %d director(ies) removed', $removedFiles, $removedDirs);
if ($failedRemove > 0) {
    $summary .= sprintf($TXT['failed_to_remove'] ?? ' — %d could not be removed', $failedRemove);
}
log_ok($summary);

// The editor must exist: 1.7.0 ships tinymce_wbce only, and the removal above
// deletes modules/ckeditor/. Keep a configured editor that is installed, and
// 'none'; otherwise fall back. Runs after the removal on purpose: before it,
// ckeditor would still be found and stay configured.
$wysiwygEditor = (string) Settings::get('wysiwyg_editor', '');
if ($wysiwygEditor !== 'none'
    && !is_file(WB_PATH . '/modules/' . basename($wysiwygEditor) . '/info.php')) {
    Settings::set('wysiwyg_editor', 'tinymce_wbce');
    log_warn("WYSIWYG editor '$wysiwygEditor' is not installed (any more): switched to tinymce_wbce");
}

// =============================================================================
// PHASE 4 — Reload all addons + set version
// =============================================================================

// Rebuild folder protect files
if (function_exists('rebuildFolderProtectFile')) {
    $mediaPath = WB_PATH . (defined('MEDIA_DIRECTORY') ? MEDIA_DIRECTORY : '/media');
    $postsPath = WB_PATH . (defined('PAGES_DIRECTORY') ? PAGES_DIRECTORY : '/pages') . '/posts';
    if (is_dir($mediaPath)) {
        $n = count(rebuildFolderProtectFile($mediaPath));
        log_ok("Protect files rebuilt in media/ ($n files)");
    }
    if (is_dir($postsPath)) {
        $n = count(rebuildFolderProtectFile($postsPath));
        log_ok("Protect files rebuilt in pages/posts/ ($n files)");
    }
}

// media/: uploaded SVG/HTML/XML must not run script when opened directly
if (function_exists('protectMediaDirectory')) {
    if (protectMediaDirectory()) {
        log_ok('media/.htaccess in place');
    } else {
        log_warn('media/.htaccess could not be written — on nginx add the headers from the docs');
    }
}

// var/ (database, logs, backups) must not be web-accessible; the .htaccess
// ships with the core, but FTP uploads often drop dotfiles
if (function_exists('protectVarDirectory')) {
    if (protectVarDirectory()) {
        log_ok('var/.htaccess in place');
    } else {
        log_warn('var/.htaccess could not be written — make sure var/ is not web-accessible');
    }
}

$database->query("UPDATE `{TP}search` SET `value`='<tr><td><p>[TEXT_NO_RESULTS]</p></td></tr>' WHERE `name`='no_results'");

// =============================================================================
log_sep('Reloading add-ons');
// =============================================================================
// TRUNCATE + reload: re-register all addons in DB without running any scripts.
// Uses AddonService::dbRegister() directly — no precheck, no install/upgrade.php.

require_once WB_PATH . '/framework/AddonService.php';

// Addons registered before this update: re-registering them must not count as
// a new install, or every page module and template ends up on every group's
// deny-list. Only addons the update really adds are blocked for non-admins.
$knownAddons = [];
$keptOff     = [];   // directory => name: modules deactivated before the update
foreach ($database->fetchAll("SELECT `type`, `directory`, `name` FROM `{TP}addons`") as $row) {
    // dbRegister() registers every module as enabled; 'module_off' is set
    // again after the reload, the administrator's choice outlasts the update
    $knownAddons[preg_replace('/_off$/', '', $row['type']) . '/' . $row['directory']] = true;
    if ($row['type'] === 'module_off') {
        $keptOff[$row['directory']] = $row['name'];
    }
}

$database->query("TRUNCATE `{TP}addons`"); // get rid of the entire table content

$addonService = new AddonService();
$modOk = $tplOk = $langOk = 0;

// ── Modules ──────────────────────────────────────────────────────────────────
foreach (glob(WB_PATH . '/modules/*/') ?: [] as $dir) {
    if (!file_exists($dir . 'info.php')) continue;
    foreach ($addonService->dbRegister($dir, 'module', $knownAddons) as $r) {
        $msg = isset($SIGNAL[$r['signal']])
            ? AddonService::signalText($r['signal'], 'module', $r['label'])
            : $r['label'];
        if (in_array($r['signal'], ['ADDON_INSERTED_OK', 'ADDON_UPDATED_OK'], true)) {
            log_ok($msg); $modOk++;
        } elseif ($r['signal'] !== 'ADDON_ALREADY_CURRENT') {
            log_warn($msg);
        }
    }
    flush();
}
log_ok($MENU['MODULES'] . ": $modOk reloaded");

// Modules that were deactivated before the update stay deactivated — only
// the administrator activates them again (Add-ons → Modules). Installing a
// new version does that too (AddonService::dbRegister()), as for the gate.
foreach ($keptOff as $dir => $name) {
    if (isset($gateDeactivate[$dir])) {
        continue;   // set and logged by the gate below
    }
    $database->query(
        "UPDATE `{TP}addons` SET `type` = 'module_off' WHERE `directory` = ? AND `type` = 'module'",
        [$dir]
    );
    $database->hasError()
        ? log_warn("$name: " . $database->getError())
        : log_info(sprintf($TXT['kept_deactivated'], $name));
}

// Modules the administrator chose to deactivate before the update started
// (moduleGate()): 'module_off' loads none of their code. Installing a new
// version registers the module as 'module' again (AddonService::dbRegister()).
foreach ($gateDeactivate as $dir => $name) {
    $database->query(
        "UPDATE `{TP}addons` SET `type` = 'module_off' WHERE `directory` = ? AND `type` = 'module'",
        [$dir]
    );
    $database->hasError()
        ? log_warn("$name: " . $database->getError())
        : log_warn(sprintf($TXT['gate_deactivated'], $name));
}

// ── Templates ─────────────────────────────────────────────────────────────────
foreach (glob(WB_PATH . '/templates/*/') ?: [] as $dir) {
    if (!file_exists($dir . 'info.php')) continue;
    foreach ($addonService->dbRegister($dir, 'template', $knownAddons) as $r) {
        $msg = isset($SIGNAL[$r['signal']])
            ? AddonService::signalText($r['signal'], 'template', $r['label'])
            : $r['label'];
        if (in_array($r['signal'], ['ADDON_INSERTED_OK', 'ADDON_UPDATED_OK'], true)) {
            log_ok($msg); $tplOk++;
        } elseif ($r['signal'] !== 'ADDON_ALREADY_CURRENT') {
            log_warn($msg);
        }
    }
    flush();
}
log_ok($MENU['TEMPLATES'] . ": $tplOk reloaded");

// ── Languages ─────────────────────────────────────────────────────────────────
foreach (glob(WB_PATH . '/languages/??.php') ?: [] as $file) {
    foreach ($addonService->dbRegister($file, 'language') as $r) {
        $msg = isset($SIGNAL[$r['signal']])
            ? AddonService::signalText($r['signal'], 'language', $r['label'])
            : $r['label'];
        if (in_array($r['signal'], ['ADDON_INSERTED_OK', 'ADDON_UPDATED_OK'], true)) {
            log_ok($msg); $langOk++;
        } elseif ($r['signal'] !== 'ADDON_ALREADY_CURRENT') {
            log_warn($msg);
        }
    }
    flush();
}
log_ok($MENU['LANGUAGES'] . ": $langOk reloaded");

// ── CodeVet: PHP stored before the check existed ─────────────────────────────
// Droplets and inline Outputfilter code are vetted when saved, but what was
// already in the database (update from 1.6, restored backup) never was.
// Reports only: nothing is deactivated. Details: Errorlogger -> CodeVet tab.
try {
    $cvScan = CodeVet::scanStored();
    CodeVet::logStored($cvScan);
    $cvMax  = 25;
    foreach (array_slice($cvScan['problems'], 0, $cvMax) as $p) {
        $f = $p['findings'][0];
        log_warn(
            ($p['type'] === 'droplet' ? 'Droplet' : 'Output filter') . ' "' . $p['name'] . '"'
            . ($p['active'] ? '' : ' (inactive)') . ' fails CodeVet: ' . $f->message
            . ($f->line > 0 ? ' (line ' . $f->line . ')' : '')
            . (count($p['findings']) > 1 ? ' +' . (count($p['findings']) - 1) . ' more' : '')
        );
    }
    if (count($cvScan['problems']) > $cvMax) {
        log_warn('… and ' . (count($cvScan['problems']) - $cvMax) . ' more');
    }
    $cvText = 'CodeVet: ' . $cvScan['checked']['droplet'] . ' Droplets and '
            . $cvScan['checked']['outputfilter'] . ' output filters checked';
    if ($cvScan['problems'] === []) {
        log_ok($cvText . ', all passed');
    } else {
        log_warn($cvText . ', ' . count($cvScan['problems']) . ' with findings (still active, review them: Admin tools -> Errorlogger -> CodeVet)');
    }
} catch (\Throwable $e) {
    log_warn('CodeVet check of stored Droplets/filters skipped: ' . $e->getMessage());
}

// ── Session lock files left in the system temp dir ────────────────────────────
// 1.7.0 before 2026-11-28 created one wbce_session_*.lock per session there
// and never deleted it; they now live in var/session_locks/ and gc() cleans
// them. Remove the old ones not used for a day (where the temp dir can be
// listed at all — not under open_basedir without /tmp, not on Windows).
$staleLocks = WbceDbSession::sweepLockFiles(sys_get_temp_dir(), 86400, 'wbce_session_*.lock');
if ($staleLocks > 0) {
    log_ok("Session lock files removed from the temp dir: $staleLocks");
}

// ── Set new version ───────────────────────────────────────────────────────────
if (defined('NEW_WBCE_VERSION')) {
    Settings::set('wbce_version', NEW_WBCE_VERSION);
    Settings::set('wbce_tag',     NEW_WBCE_TAG);
    Settings::set('wb_version',   defined('VERSION')  ? VERSION  : '');
    Settings::set('wb_revision',  defined('REVISION') ? REVISION : '');
    Settings::set('wb_sp',        defined('SP')       ? SP       : '');
    log_ok('Version updated to ' . NEW_WBCE_VERSION . ' (' . NEW_WBCE_TAG . ')');
}

Settings::set('app_name', 'phpsessid-' . rand(1000, 9999));
$database->query("TRUNCATE `{TP}dbsessions`"); // will be instantiated anew all by itself
Settings::exportSnapshot(true);
log_ok('Settings snapshot written');

// ── Advisories about installed addons (admin/interface/update_functions.php)
// upgrade.js moves .update-notice out of the log, above the buttons; the log
// line keeps the advisory in the downloaded log too
foreach (wbceAdvisories(true) as $aAdvisory) {
    $sTitle = wbceAdvisoryTitle($aAdvisory, $langCode);
    in_array($aAdvisory['level'], ['info', 'notice'], true) ? log_info($sTitle) : log_warn($sTitle);
    echo '<div class="update-notice update-notice-' . ($aAdvisory['level'] === 'info' ? 'info' : wbceAdvisoryTone($aAdvisory)) . '">'
       . wbceAdvisoryHtml($aAdvisory, $langCode) . "</div>\n";
    flush();
}

echo '<div class="ok" style="font-weight:700;margin-top:8px">✓ ── Update complete ──</div>' . "\n";
flush();