<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @author    Norbert Heimsath (heimsath.org)
 * @author    Christian M. Stefan  (for WBCE 1.7.0)
 * @license   GNU/GPL v2 https://www.gnu.org/licenses/gpl-2.0.html
 * 
 * @file class.settings.php
 * @brief Simple static class for handling global settings in Core and Modules
 *
 * The basic idea is to make handling of global settings a lot easier.
 *
 * For detailed information take a look at the actual documentation of class Settings.
 * 
 * @brief This class handles the management of global settings.
 *
 * It takes care of getting and setting those and it handles the converion and generation into good old constants.
 *
 * All setting names may only contain a-z 0-9 and "_" \n
 * Core settings are prepended by "wb_". (e.g. wb_maintainance_mode) \n
 * Module settings are prepended by module name or maybe by a shortened form of the module name. \n
 * (e.g. wysi_my_setting for wysiwyg)
 *
 *
 * @attention
 * Please keep in mind that all settings in WBCE are stored as TEXT strings only.
 *
 * All those settings are converted into constants during the initialization
 * process using Settings::setup();
 * So "wb_maintainance_mode" is available as WB_MAINTAINANCE_MODE allover in WBCE.
 * 
 * Since WBCE 1.7.0 all constants generated during setup can be easily looked up
 * in ROOT/var/sys_constants_snapshot.php or using `debug(Settings:showConstants);`
 *
 *
 * Some examples:
 * @code
 * // create or edit a setting
 * Settings::set("wb_new_setting","the value");
 *
 * // using a setting
 * if (WB_NEW_SETTING =="the value") echo "Hooray!";
 *
 * // there is a get function also (but it is mostly used internally)
 * $myValue= Settings::get("wb_new_setting");
 *
 * // deleting
 * Settings::delete("wb_new_setting");
 *
 * // if used in modules please prepend (shortened) module name to avoid collisions
 * Settings::set("wysi_new_setting","another value");
 * @endcode
 *
 * @attention
 * Arrays and objects are now automatically serialized and deserialized by the 
 * "get" functions.
 * As constants aren't capable of containing arrays and objects prior to PHP7 
 * constants keep the serialized version whith a !!SARRAY!! or !!SOBJECT!! prefix. 
 * However, you can use the Settings::deserialize() method to deserialize a constant
 *
 * @code
 * $aNeededArray = Settings::deserialize(WB_MY_ARRAY_SETTING);
 * @endcode
 * 
 * @todo Extend this class to handle different tables. Maybe by making this a class whith instances and a static facade.
 */

//  IMPORTANT NOTICE:
//  The method names in this class have been modernized to follow PSR naming 
//  conventions (camelCase). Old method names are still fully supported through 
//  automatic mapping for backward compatibility.

class Settings
{
    /** @var array Cached settings for fast access — stores raw DB values */
    private static array $cache = [];

    /** @var array Public alias — backward compat. Stores deserialized values. */
    public static array $aSettings = [];

    /** Snapshot TTL in seconds — regenerate if older than this */
    private const CACHE_TTL = 300;

    /**
     * Path to the developer snapshot file.
     * Cannot be a class constant because WB_PATH is a runtime value.
     */
    private static function cacheFile(): string
    {
        return WB_PATH . '/var/sys_constants_snapshot.php';
    }
    
    /**
     * Set or update a global setting.
     *
     * @param string $name      Setting name (will be converted to lowercase)
     * @param mixed  $value     Value to store (arrays and objects are serialized)
     * @param bool   $overwrite If false, existing settings will not be overwritten
     * @return bool|string      false on success, error message on failure
     */
    public static function set(string $name, $value, bool $overwrite = true)
    {
        global $database;

        if (empty($name) || !preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
            return "Setting name may only contain a-z, A-Z, 0-9 and underscore (_)";
        }

        $name = strtolower($name);

        if (is_bool($value)) {
            $value = $value ? 'btrueb' : 'bfalseb';
        } elseif (is_array($value)) {
            $value = '!!SARRAY!!' . serialize($value);
        } elseif (is_object($value)) {
            $value = '!!SOBJECT!!' . serialize($value);
        } elseif (is_resource($value)) {
            return "Resources cannot be stored as settings";
        }

        $exists = self::exists($name);

        if (!$exists) {
            // Insert new setting
            $database->insertRow('{TP}settings', [
                'name'  => $name,
                'value' => $value
            ]);
        } else {
            if (!$overwrite) {
                return "Setting already exists and overwrite is disabled";
            }

            // Update existing setting
            // Update — explicit UPDATE (no UNIQUE constraint on 'name')
            $database->query(
                "UPDATE `{TP}settings` SET `value` = ? WHERE `name` = ?",
                [$value, $name]
            );
        }

        // Check for DB error after write
        if ($database->hasError()) {
            return 'DB error in Settings::set(): ' . $database->getError();
        }

        // Update cache
        self::$cache[$name] = $value;
        self::$aSettings[$name] = self::deserialize($value);

        return false;
    }

    /**
     * Get a setting (preferred method - uses cache).
     */
    public static function get(string $name, $default = false)
    {
        $name = strtolower($name);

        if (isset(self::$cache[$name])) {
            return self::deserialize(self::$cache[$name]);
        }


        // Cache miss: query DB, populate cache, avoid silent failures.
        $raw = self::_getFromDbRaw($name);
        if ($raw !== null) {
            self::$cache[$name]     = $raw;
            self::$aSettings[$name] = self::deserialize($raw);
            return self::deserialize($raw);
        }

        return $default;
    }

    /**
     * Check if a setting exists.
     */
    public static function exists(string $name): bool
    {
        $name = strtolower($name);

        // During installation, bypass the cache and always verify against the DB.
        // Module install.php scripts run after Settings::setup() populated the cache,
        // but those module settings don't exist in cache yet. Without this bypass,
        // a stale cache could cause INSERT to be skipped.
        if (!defined('WB_INSTALL_PROCESS') || !WB_INSTALL_PROCESS) {
            if (isset(self::$cache[$name])) return true;
        }

        $raw = self::_getFromDbRaw($name);
        if ($raw !== null) {
            self::$cache[$name]     = $raw;
            self::$aSettings[$name] = self::deserialize($raw);
            return true;
        }
        return false;
    }

    /**
     * Get a setting directly from the database (bypasses cache).
     *
     * Returns $default when the row does not exist — not '' (fetchValue()
     * cannot tell a missing row from an empty value, _getFromDbRaw() can),
     * and also when the database is not available yet (installer boot).
     */
    public static function getFromDb(string $name, $default = false)
    {
        $raw = self::_getFromDbRaw($name);

        return ($raw !== null) ? self::deserialize($raw) : $default;
    }

    /**
     * Get all settings with a given prefix.
     */
    /**
     * Return raw DB value or null — no deserialize, no side effects.
     * Guards against DB not ready (installer boot).
     */
    private static function _getFromDbRaw(string $name): ?string
    {
        global $database;
        if (!isset($database) || !is_object($database)
            || !method_exists($database, 'query')) {
            return null;
        }

        // We use query() + fetchRow() instead of fetchValue() because
        // fetchValue() returns '' for both "not found" and "found empty value".
        // We need to distinguish: null = row missing, '' = row exists but empty.
        $result = $database->query(
            'SELECT `value` FROM `{TP}settings` WHERE `name` = ?',
            [strtolower($name)]
        );

        if ($database->hasError() || !$result) {
            return null;
        }

        $row = $result->fetchRow();
        if ($row === false || $row === null) {
            return null; // row does not exist
        }

        return (string)($row['value'] ?? $row[0] ?? '');
    }

    public static function getByPrefix(string $prefix, $default = false): array|false
    {
        $prefix = strtolower(trim($prefix, '_')) . '_';

        $result = [];
        foreach (self::$cache as $key => $value) {
            if (str_starts_with($key, $prefix)) {
                $result[$key] = self::deserialize($value);
            }
        }

        return !empty($result) ? $result : $default;
    }

    /**
     * Delete a setting.
     */
    public static function delete(string $name)
    {
        global $database;

        $name = strtolower($name);

        if (!isset(self::$cache[$name]) && !self::exists($name)) {
            return "Setting does not exist";
        }

        unset(self::$cache[$name], self::$aSettings[$name]);
        $database->deleteRow('{TP}settings', 'name', $name);

        return false;
    }

    /**
     * Deserialize special values (booleans, arrays, objects).
     *
     * Handles three boolean formats in order of precedence:
     *   'btrueb'/'bfalseb' — current internal format
     *   'true'/'false'     — plain strings stored by WBCE 1.x (still in DB)
     */
    public static function deserialize($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        // Internal boolean markers
        if ($value === 'btrueb')  return true;
        if ($value === 'bfalseb') return false;

        // Plain string booleans — stored by WBCE 1.x, still present in existing DBs
        if ($value === 'true')  return true;
        if ($value === 'false') return false;

        // Serialized arrays and objects
        if (str_starts_with($value, '!!SARRAY!!')) {
            return unserialize(substr($value, 10), ['allowed_classes' => false]);
        }
        if (str_starts_with($value, '!!SOBJECT!!')) {
            return unserialize(substr($value, 11), ['allowed_classes' => false]);
        }

        return $value;
    }

    /**
     * Create the file-based settings file from the bundled template if it does
     * not yet exist. Called once during Settings::setup() — covers both fresh
     * installs and upgrades where the file is still missing.
     *
     * No-op when the file already exists, so existing user entries are safe.
     */
    public static function initFileBasedSettings(): void
    {
        $file = defined('WBCE_FILE_BASED_SETTINGS') ? WBCE_FILE_BASED_SETTINGS : null;
        if (!$file || file_exists($file)) return;

        if (!defined('WB_PATH')) return;

        // Resolve installation language.
        // DEFAULT_LANGUAGE is not yet a constant at this point in setup() —
        // the DB loop that defines it runs after this call. Query directly.
        $lang = 'EN';
        if (defined('DEFAULT_LANGUAGE')) {
            $lang = strtoupper(DEFAULT_LANGUAGE);
        } else {
            global $database;
            if (isset($database) && is_object($database)) {
                $raw = $database->fetchValue(
                    "SELECT `value` FROM `{TP}settings` WHERE `name` = 'default_language'"
                );
                if ($raw) $lang = strtoupper((string)$raw);
            }
        }

        // Template lookup: requested language → EN fallback
        $tplDir  = WB_PATH . '/admin/interface/config_constants';
        $tpl     = $tplDir . '/' . $lang . '.ini.php';
        if (!file_exists($tpl)) {
            $tpl = $tplDir . '/EN.ini.php';
        }
        if (!file_exists($tpl)) return;

        $targetDir = dirname($file);
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        copy($tpl, $file);
    }

    /**
     * Setup all settings as constants and fill the internal cache.
     * This method is called during system initialization.
     *
     * The internal cache stores raw DB values. Deserialization happens
     * on demand in get() and showConstants() — this keeps the cache
     * consistent regardless of whether a setting was loaded via setup()
     * or written via set().
     *
     * Note: exportSnapshot() is NOT called here. Call it explicitly at
     * the end of initialize.php so all constants (ADMIN_URL, THEME_PATH,
     * TIMEZONE, ...) are already defined when the snapshot is written.
     */
    public static function setup(): bool
    {
        self::initFileBasedSettings(); // Create var/config_constants.ini.php from template if missing

        global $database;

        self::$cache = [];

        $rows = $database->fetchAll('SELECT `name`, `value` FROM `{TP}settings`');

        foreach ($rows as $row) {
            $constName = strtoupper($row['name']);
            $rawValue  = $row['value'];

            // default_timezone stores a zone name since 1.7.0. DEFAULT_TIMEZONE
            // keeps its meaning — the offset in seconds, now for this moment —
            // so the many `$ts + DEFAULT_TIMEZONE` callers work on; the name
            // is DEFAULT_TIMEZONE_NAME. An old number (not yet upgraded) is
            // read as the zone with that offset.
            if ($constName === 'DEFAULT_TIMEZONE' && !defined('DEFAULT_TIMEZONE')) {
                $zone = trim((string) $rawValue);
                if ($zone === '' || preg_match('/^-?\d+$/', $zone) || !DateTimeFormat::isZone($zone)) {
                    $zone = DateTimeFormat::zoneFromOffset((int) $zone);
                }
                define('DEFAULT_TIMEZONE_NAME', $zone);
                define('DEFAULT_TIMEZONE', DateTimeFormat::offsetSeconds($zone));
            }

            if (!defined($constName)) {
                define($constName, self::deserialize($rawValue));
            }

            // Store raw value — get() and showConstants() deserialize on demand
            self::$cache[strtolower($constName)] = $rawValue;
            self::$aSettings[strtolower($constName)] = self::deserialize($rawValue);
        }

        return false;
    }

    /**
     * Returns all current settings as a structured associative array with three sections:
     *
     *   'from_db'            — constants originating from the settings table
     *   'from_code'          — other user-defined PHP constants (WB_PATH, ADMIN_URL, etc.)
     *   'file_based_settings'— constants loaded from /var/file_based_settings.php
     *
     * Both DB and code sections use UPPERCASE keys with fully deserialized values.
     * Always reflects the current in-memory state — never reads from file.
     */
    public static function showConstants(): array
    {
        $data = self::collectConstants();
        // Secrets are shown in clear text to the SuperAdmin (user id 1) only;
        // everyone else, and CLI/cron without a session, gets them masked.
        return (int) ($_SESSION['USER_ID'] ?? 0) === 1 ? $data : self::maskSecrets($data);
    }

    /** The unmasked data behind showConstants(). Never hand it to a caller directly. */
    private static function collectConstants(): array
    {
        // Section 1: constants from settings table
        $fromDb = [];
        foreach (self::$cache as $lowerName => $rawValue) {
            $fromDb[strtoupper($lowerName)] = self::deserialize($rawValue);
        }

        // Section 2: file-based settings (loaded early in bootstrap)
        $fileBased = [];
        $fbFile    = defined('WBCE_FILE_BASED_SETTINGS') ? WBCE_FILE_BASED_SETTINGS : null;
        if ($fbFile && file_exists($fbFile)) {
            $loaded = parse_ini_file($fbFile, false, INI_SCANNER_TYPED);
            if (is_array($loaded)) {
                $fileBased = $loaded;
            }
        }

        // Section 3: all other user-defined constants
        // Excludes: already in from_db, file_based, and per-request dynamic constants
        $dynamic = [
            'ORG_REFERER', 'LANGUAGE', 'PAGE_ID', 'PAGE_TITLE', 'MENU_TITLE',
            'PARENT', 'ROOT_PARENT', 'LEVEL', 'VISIBILITY', 'PAGE_DESCRIPTION',
            'TEMPLATE', 'TEMPLATE_DIR',
        ];

        $userConstants = get_defined_constants(true)['user'] ?? [];
        $fromCode = [];
        foreach ($userConstants as $name => $value) {
            if (isset($fromDb[$name])) continue;
            if (isset($fileBased[$name])) continue;
            if (in_array($name, $dynamic, true)) continue;
            $fromCode[$name] = $value;
        }
        ksort($fromCode);

        return [
            'from_db'             => $fromDb,
            'file_based_settings' => $fileBased,
            'from_code'           => $fromCode,
        ];
    }

    /**
     * Export current settings as a readable PHP file for developers.
     *
     * Skips writing if the file already exists and is younger than CACHE_TTL
     * seconds — unless $force is true (used by refreshSnapshot()).
     *
     * The file has two clearly separated sections:
     *   from_db   — what comes from the settings table (db-driven)
     *   from_code — all other user-defined constants (code-driven)
     *
     * Call this at the end of initialize.php so all constants are defined:
     *   Settings::exportSnapshot();
     *
     * FOR DEVELOPER REFERENCE ONLY — the system always reads from the database.
     * Writes atomically via a temp file and rename() to prevent partial reads.
     *
     * @param bool $force  Skip TTL check and always regenerate (default false)
     */
    public static function exportSnapshot(bool $force = false): bool
    {
        $cacheFile = self::cacheFile();

        // Respect TTL unless a forced refresh was requested
        if (!$force && file_exists($cacheFile) && (time() - filemtime($cacheFile) <= self::CACHE_TTL)) {
            return true;
        }

        $data       = self::maskSecrets(self::collectConstants());
        $fromDb     = $data['from_db'];
        $fileBased  = $data['file_based_settings'];
        $fromCode   = $data['from_code'];

        $lines   = [];
        $lines[] = "<?php\r\n";
        $lines[] = "/**\r\n";
        $lines[] = " * WBCE CMS — System Constants Snapshot\r\n";
        $lines[] = " *\r\n";
        $lines[] = " * Generated : " . date('Y-m-d H:i:s') . "\r\n";
        $lines[] = " * DB source : {TP}settings table\r\n";
        $lines[] = " *\r\n";
        $lines[] = " * FOR DEVELOPER REFERENCE ONLY.\r\n";
        $lines[] = " * Passwords, keys and tokens are shown as " . self::SECRET_MASK . " - never written here.\r\n";
        $lines[] = " * The system always reads from the database — this file has no\r\n";
        $lines[] = " * effect on runtime behaviour. Use it to inspect which constants\r\n";
        $lines[] = " * are available and as an IDE hint source.\r\n";
        $lines[] = " *\r\n";
        $lines[] = " * Sections:\r\n";
        $lines[] = " *   from_db            — constants from the settings table\r\n";
        $lines[] = " *   file_based_settings — constants from /var/file_based_settings.php\r\n";
        $lines[] = " *   from_code          — other user-defined constants (WB_PATH, ADMIN_URL, ...)\r\n";
        $lines[] = " *\r\n";
        $lines[] = " * Regenerated automatically every " . self::CACHE_TTL . " seconds\r\n";
        $lines[] = " * or on demand via Settings::refreshSnapshot().\r\n";
        $lines[] = " */\r\n";
        $lines[] = "\r\n";
        $lines[] = "defined('WB_PATH') or die('No direct access');\r\n";
        $lines[] = "\r\n";
        $lines[] = "return [\r\n";
        $lines[] = "\r\n";
        $lines[] = "    // ── From database (settings table) " . str_repeat('─', 41) . "\r\n";
        $lines[] = "\r\n";
        $lines[] = "    'from_db' => " . str_replace("\n", "\n    ", var_export($fromDb, true)) . ",\r\n";
        $lines[] = "\r\n";
        $lines[] = "    // ── File-based settings (/var/config_constants.ini.php) " . str_repeat('─', 20) . "\r\n";
        $lines[] = "\r\n";
        $lines[] = "    'file_based_settings' => " . str_replace("\n", "\n    ", var_export($fileBased, true)) . ",\r\n";
        $lines[] = "\r\n";
        $lines[] = "    // ── From code (config.php / initialize.php) " . str_repeat('─', 32) . "\r\n";
        $lines[] = "\r\n";
        $lines[] = "    'from_code' => " . str_replace("\n", "\n    ", var_export($fromCode, true)) . ",\r\n";
        $lines[] = "\r\n";
        $lines[] = "];\r\n";

        $content   = implode('', $lines);
        $cacheFile = self::cacheFile();
        $dir       = dirname($cacheFile);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Atomic write: write to temp file first, then rename.
        // rename() is atomic on all OS — no partial reads possible.
        $tmp = $cacheFile . '.tmp';
        if (file_put_contents($tmp, $content, LOCK_EX) === false) {
            return false;
        }

        return rename($tmp, $cacheFile);
    }

    /** Shown instead of a secret's value in the snapshot. */
    private const SECRET_MASK = '*****';

    /**
     * Names (of constants or of keys inside a JSON setting) whose value is a
     * secret: passwords, secrets, tokens, HMAC/API/private keys, salts, and
     * the database / SMTP login names. SECRETTIME and TOKENNAME are plain
     * options, not secrets.
     */
    private const SECRET_NAME = '/(PASS(WORD)?($|_)|SECRET(?!TIME)|TOKEN(?!NAME)|HMAC|API_?KEY|PRIVATE_?KEY|_KEY$|SALT|(DB|SMTP)_USER(NAME)?$)/i';

    /**
     * Replaces the value of every secret by "*****" (empty values stay empty,
     * so "not set" remains visible). Looks at constant names and, inside JSON
     * strings and arrays, at their keys.
     *
     * @param  array<mixed> $data
     * @return array<mixed>
     */
    private static function maskSecrets(array $data): array
    {
        foreach ($data as $name => $value) {
            if (is_string($name) && preg_match(self::SECRET_NAME, $name)) {
                if (is_string($value) ? $value !== '' : (is_scalar($value) && !is_bool($value))) {
                    $data[$name] = self::SECRET_MASK;
                    continue;
                }
            }
            if (is_array($value)) {
                $data[$name] = self::maskSecrets($value);
            } elseif (is_string($value) && $value !== '' && ($value[0] === '{' || $value[0] === '[')) {
                $decoded = json_decode($value, true);
                if (is_array($decoded)) {
                    $masked = self::maskSecrets($decoded);
                    if ($masked !== $decoded) {
                        $data[$name] = json_encode($masked, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    }
                }
            }
        }
        return $data;
    }

    /**
     * Force regeneration of the snapshot file, ignoring the TTL.
     * Useful for a "Refresh" button in the admin backend.
     */
    public static function refreshSnapshot(): bool
    {
        return self::exportSnapshot(true);
    }

    /**
     * Debug method: Display all current settings (from DB and cache).
     */
    public static function info(): string
    {
        global $database;

        $out = "<h3>Settings Overview</h3>";

        foreach (self::$cache as $name => $cachedValue) {
            $dbValue = $database->fetchValue(
                'SELECT `value` FROM `{TP}settings` WHERE `name` = ?',
                [$name]
            );

            $out .= "<br><strong>" . strtoupper($name) . "</strong><br>";
            $out .= "Database : " . htmlentities((string)$dbValue) . "<br>";
            $out .= "Cache    : " . htmlentities(var_export($cachedValue, true)) . "<br>";
        }

        return $out;
    }
    
    /**
     * Write or update a file-based setting.
     *
     * File-based settings live in /var/file_based_settings.php and are loaded
     * as constants very early in the bootstrap — before the DB and autoloader.
     * Use for values that must be available before Settings::setup() runs.
     *
     * Keys must be UPPER_SNAKE_CASE (A-Z, 0-9, underscore, must start with a letter).
     * Only scalar values are supported (no arrays, objects, or resources).
     *
     * @param string $key    Constant name, e.g. 'WBCE_DEBUG'
     * @param mixed  $value  Scalar value only
     * @return bool|string   false on success, error message on failure
     */
    public static function setFileBasedSetting(string $key, $value): bool|string
    {
        if (!preg_match('/^[A-Z][A-Z0-9_]*$/', $key)) {
            return "Invalid key '{$key}' — use UPPER_SNAKE_CASE (e.g. WBCE_DEBUG)";
        }
        if (!is_scalar($value)) {
            return "File-based settings only support scalar values (string, int, float, bool)";
        }

        $file     = defined('WBCE_FILE_BASED_SETTINGS') ? WBCE_FILE_BASED_SETTINGS : null;
        if (!$file) return "WBCE_FILE_BASED_SETTINGS constant is not defined";

        $settings = (file_exists($file) && is_array($loaded = parse_ini_file($file, false, INI_SCANNER_TYPED))) ? $loaded : [];
        $settings[$key] = $value;

        return self::_writeFileBasedSettings($file, $settings);
    }

    /**
     * Remove a file-based setting.
     *
     * @param string $key  Constant name to remove
     * @return bool|string false on success, error message on failure
     */
    public static function deleteFileBasedSetting(string $key): bool|string
    {
        $file = defined('WBCE_FILE_BASED_SETTINGS') ? WBCE_FILE_BASED_SETTINGS : null;
        if (!$file) return "WBCE_FILE_BASED_SETTINGS constant is not defined";

        if (!file_exists($file)) return false;

        $settings = parse_ini_file($file, false, INI_SCANNER_TYPED);
        if (!is_array($settings) || !array_key_exists($key, $settings)) return false;

        unset($settings[$key]);
        return self::_writeFileBasedSettings($file, $settings);
    }

    /**
     * Atomically write the file-based settings to disk in INI format.
     *
     * Comment-preserving strategy:
     *   - Reads the existing file line by line.
     *   - Lines that match an active KEY = value pattern are updated in place
     *     or removed (if the key was deleted from $settings).
     *   - All other lines (comments, blank lines) are kept untouched.
     *   - Keys that are new (not yet in the file) are appended at the end.
     *   - If the file does not exist yet, the bundled template is used as the
     *     starting point so the user always gets the documented header.
     *
     * Uses a temp file + rename() to prevent partial writes on crash.
     */
    private static function _writeFileBasedSettings(string $file, array $settings): bool|string
    {
        // Load existing lines, or fall back to the bundled template
        $lines = file_exists($file) ? (file($file) ?: []) : [];

        if (empty($lines)) {
            $tpl = defined('WB_PATH')
                ? WB_PATH . '/admin/interface/config_constants.template.ini.php'
                : null;
            $lines = ($tpl && file_exists($tpl)) ? (file($tpl) ?: []) : [];
            if (empty($lines)) {
                $lines = [";<?php die(); ?>\n", "\n"];
            }
        }

        // Walk existing lines: update in-place or drop deleted keys
        $handled  = [];
        $newLines = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Active setting line: KEY = value (not a comment, not blank)
            if ($trimmed !== ''
                && !str_starts_with($trimmed, ';')
                && !str_starts_with($trimmed, '#')
                && preg_match('/^([A-Z][A-Z0-9_]*)\s*=/', $trimmed, $m)
            ) {
                $key = $m[1];
                if (array_key_exists($key, $settings)) {
                    $newLines[]    = $key . ' = ' . self::_iniExportValue($settings[$key]) . "\n";
                    $handled[$key] = true;
                }
                // Key absent from $settings → was deleted → skip line
                continue;
            }

            $newLines[] = $line; // comment, blank line — always keep
        }

        // Append keys that are new (not yet present in the file)
        $newKeys = array_diff_key($settings, $handled);
        if (!empty($newKeys)) {
            $last = end($newLines);
            if ($last !== false && trim((string)$last) !== '') {
                $newLines[] = "\n";
            }
            foreach ($newKeys as $key => $value) {
                $newLines[] = $key . ' = ' . self::_iniExportValue($value) . "\n";
            }
        }

        // Atomic write
        $content = implode('', $newLines);
        $tmp     = $file . '.tmp';
        if (file_put_contents($tmp, $content, LOCK_EX) === false) {
            return "File-based Settings: could not write to '{$tmp}'";
        }
        if (!rename($tmp, $file)) {
            @unlink($tmp);
            return "File-based Settings: atomic rename failed for '{$file}'";
        }
        return false;
    }

    /**
     * Format a scalar value for writing into an INI file.
     *
     * Strings containing INI special characters (;  #  =  newlines  quotes
     * or curly braces used in JSON) are wrapped in double quotes with internal
     * quotes and backslashes escaped. This makes json_encode() output safe to
     * round-trip through parse_ini_file(INI_SCANNER_TYPED).
     */
    private static function _iniExportValue(mixed $value): string
    {
        if (is_bool($value))  return $value ? 'true' : 'false';
        if (is_int($value))   return (string)$value;
        if (is_float($value)) return (string)$value;

        $str = (string)$value;
        // Quote strings that contain INI special characters, whitespace padding,
        // double quotes (e.g. JSON), or curly braces
        if ($str !== ltrim($str) || $str !== rtrim($str)
            || preg_match('/[;#=\n\r"{}]/', $str)
        ) {
            return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $str) . '"';
        }
        return $str;
    }
    /**
     * Check whether a constant originates from the file-based settings store.
     *
     * Returns true  — key exists in /var/config_constants.php.
     * Returns false — key absent from file, or file unreadable, or
     *                 constant was hardcoded elsewhere (e.g. config.php).
     *
     * Use this to distinguish "hardcoded" from "file-managed" before
     * showing a toggle UI — a hardcoded constant should be locked/readonly.
     *
     * @param  string $key  Constant name, e.g. 'SQL_DEBUG'
     * @return bool
     */
    public static function fileBasedSettingExists(string $key): bool
    {
       $file = defined('WBCE_FILE_BASED_SETTINGS') ? WBCE_FILE_BASED_SETTINGS : null;
       if (!$file || !is_readable($file)) {
           return false;
       }

       $settings = parse_ini_file($file, false, INI_SCANNER_TYPED);
       return is_array($settings) && array_key_exists($key, $settings);
    }

    /**
     * Magic static call to maintain full backward 
     * compatibility with old method names.
     */
    public static function __callStatic(string $name, array $arguments)
    {
        $mapping = [
            'Set'             => 'set',
            'Get'             => 'get',
            'GetDb'           => 'getFromDb',
            'GetPrefix'       => 'getByPrefix',
            'Del'             => 'delete',
            'DeSerialize'     => 'deserialize',
            'Setup'           => 'setup',
            'Info'            => 'info'
        ];

        if (isset($mapping[$name])) {
            return self::{$mapping[$name]}(...$arguments);
        }

        trigger_error("Call to undefined static method Settings::$name()", E_USER_ERROR);
        return null;
    }

}