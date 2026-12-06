<?php
/**
 * Internationalization — Lang
 * 
 * @file      framework/i18n/init.php
 * @package   Framework i18n
 * @author    Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright Copyright (c) 2025-2026 Christian M. Stefan
 * @copyright Copyright (c) 2026 WBCE CMS Project
 * @license   GNU/GPL v2 https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @note      _wbe_lang_include() must remain a standalone function (not a
 *            class method) so that get_defined_vars() correctly captures
 *            all variables assigned by included language files.
 *
 * Global translation functions adopted for use in WBCE CMS.
 * Provides L_() for string translation and Ln_() for plural-aware
 * translation, along with internal helpers for token parsing and
 * language file inclusion. 
 *  -----------------------------------------------------------------------------
 *
 * ── SYNTAX ───────────────────────────────────────────────────────────────────
 *
 * All of the following forms are equivalent and resolve identically:
 *
 *   MENU['MEDIA']   ← recommended: copy-paste directly from language file
 *   MENU["MEDIA"]   ← double-quoted variant
 *   MENU[MEDIA]     ← unquoted bracket
 *   MENU:MEDIA      ← colon
 *   {MENU:MEDIA}    ← brace-colon
 *
 * ── L_() ─────────────────────────────────────────────────────────────────────
 *
 *   L_("TEXT['SAVE']")                                  → 'Speichern'
 *   L_("TEXT['DELETE'] TEXT['PAGE']")                   → 'Löschen Seite'
 *   L_("TEXT['MISSING']||Default text")                 → 'Default text' if absent
 *   L_("TEXT['DELETE_RECORD']", 'My Page')              → 'My Page löschen'
 *   L_("TEXT['DELETE_RECORD']", "TEXT['PAGE']", 'Page') → arg as key, 'Page' fallback
 *   L_("MSG['CREATED_BY']", 'Alice', '2026-03-07')      → positional %1$s %2$s
 *
 * ── Ln_() ────────────────────────────────────────────────────────────────────
 *
 *   Ln_("TEXT['PAGE_COUNT']", 5)                        → '5 Seiten'
 *   Ln_("TEXT['PAGE_COUNT']||%d pages", 5)              → fallback if key absent
 */

// Prevent  this  file  from  being  accessed  directly
defined('WB_PATH') or die('No direct access allowed');

if (!function_exists('L_')) {
    
require_once __DIR__.'/Lang.php';        // Load class Lang independently of WbAuto
require_once __DIR__.'/LangPlural.php';  // Load plural rules independently of WbAuto
    
function L_(string $str, mixed ...$args): string
{
    $resolved = _wbe_resolve($str);

    // No args provided — if the resolved string still has %s placeholders,
    // fill them with the translator hint from the key ('record|Delete %s' → 'record').
    // This makes L_("TEXT['DELETE_RECORD']") render as "Delete record" rather
    // than leaving a bare %s or an empty gap in the output.
    if (empty($args)) {
        if (str_contains($resolved, '%s') || str_contains($resolved, '%d')) {
            [$ns, $key] = _wbe_parse_key($str);
            $hint = ($ns && $key) ? Lang::getHint($ns, $key) : '';
            if ($hint !== '') {
                return _wbe_sprintf($resolved, [$hint]);
            }
        }
        return $resolved;
    }

    // Process args — if an arg looks like a translation key, resolve it.
    // On miss: consume next plain-string arg as fallback, or use hint, or auto-generate.
    $processed = [];
    $i         = 0;
    $count     = count($args);

    while ($i < $count) {
        $arg = $args[$i];

        if (is_string($arg) && _wbe_is_arg_key($arg)) {
            [$ns, $key] = _wbe_parse_key($arg);

            if (!Lang::has($ns, $key)) {
                // 1. Next plain-string arg as explicit fallback
                $next = $args[$i + 1] ?? null;
                if ($next !== null && is_string($next) && !_wbe_is_arg_key($next)) {
                    $processed[] = $next;
                    $i += 2;
                    continue;
                }
                // 2. Hint from the main string key ('record|Delete %s' → 'record')
                [$mns, $mkey] = _wbe_parse_key($str);
                $hint         = ($mns && $mkey) ? Lang::getHint($mns, $mkey) : '';
                $processed[]  = $hint !== '' ? $hint : ucfirst(strtolower(str_replace('_', ' ', $key)));
            } else {
                $processed[] = Lang::get($ns, $key);
            }
        } else {
            $processed[] = (string)$arg;
        }

        $i++;
    }

    return _wbe_sprintf($resolved, $processed);
}

function Ln_(string|array $str, int $n): string
{
    // Raw variable usage: Ln_($TEXT['USERS_AMOUNT'], 5)
    // The value is already the plural array or a plain format string —
    // no registry lookup needed, resolve directly.
    if (is_array($str)) {
        return sprintf(LangPlural::select($str, Lang::getLocale(), $n), $n);
    }

    // A plain string value (not a key): Ln_('%d items', 5) → '5 items'
    if (!str_contains($str, '[') && !str_contains($str, ':')) {
        return sprintf($str, $n);
    }

    // Key string usage: Ln_("TEXT['USERS_AMOUNT']", 5)
    $fallback = '';
    if (str_contains($str, '||')) {
        [$str, $fallback] = explode('||', $str, 2);
    }
    [$ns, $key] = _wbe_parse_key(trim($str));
    if (!$ns) {
        return $fallback !== '' ? sprintf($fallback, $n) : sprintf($str, $n);
    }
    return Lang::getPlural($ns, $key, $n, $fallback);
}

// ── Internal helpers ──────────────────────────────────────────────────────────

/**
 * Does a string look like a translation key?
 * Accepts all supported syntaxes after stripping optional quotes.
 */
function _wbe_is_key(string $s): bool
{
    $s = _wbe_strip_quotes($s);
    return (bool)preg_match(
        '/^\{?[A-Z][A-Z0-9_]*(?::[A-Z0-9_]+|\[[A-Z0-9_]+\])\}?$/i',
        $s
    );
}

/**
 * Is an ARGUMENT of L_() a translation key?
 *
 * Arguments are data as often as keys: 'Zeile:12', '12:30', 'Name:Max' have the
 * shape NS:KEY. It counts as a key only when NS is a namespace that is loaded
 * (TEXT, MENU, MOD_BACKUP, …); a missing KEY of a known namespace still takes the
 * fallback / hint route, text of any other kind is inserted as it is.
 */
function _wbe_is_arg_key(string $s): bool
{
    if (!_wbe_is_key($s)) {
        return false;
    }
    [$ns] = _wbe_parse_key($s);
    return $ns !== '' && isset(Lang::getRegistry()[$ns]);
}

/**
 * Parse any supported key syntax into [namespace, key].
 * Returns ['', ''] if not a valid key.
 *
 * Handles:
 *   MENU['MEDIA']   MENU["MEDIA"]   MENU[MEDIA]
 *   MENU:MEDIA      {MENU:MEDIA}
 *
 * Quote stripping is done before the regex so the patterns stay simple.
 */
function _wbe_parse_key(string $s): array
{
    $s = _wbe_strip_quotes($s);
    $s = trim($s, '{}');

    // Bracket syntax: NS[KEY]
    if (preg_match('/^([A-Z][A-Z0-9_]*)\[([A-Z0-9_]+)\]$/i', $s, $m)) {
        return [$m[1], $m[2]];
    }
    // Colon syntax: NS:KEY
    if (preg_match('/^([A-Z][A-Z0-9_]*):([A-Z0-9_]+)$/i', $s, $m)) {
        return [$m[1], $m[2]];
    }
    return ['', ''];
}

/**
 * Strip optional surrounding quotes from bracket keys.
 * MENU['MEDIA']  →  MENU[MEDIA]
 * MENU["MEDIA"]  →  MENU[MEDIA]
 * TEXT:SAVE      →  TEXT:SAVE   (unchanged — no brackets)
 */
function _wbe_strip_quotes(string $s): string
{
    // Remove quotes immediately inside brackets: NS['KEY'] or NS["KEY"]
    return preg_replace('/\[([\'"]?)([A-Z0-9_]+)\1\]/i', '[$2]', $s);
}

/**
 * Resolve all translation tokens in a string, including || fallback.
 *
 * Resolves all supported syntaxes — quotes stripped before lookup.
 * Supports multiple tokens in one string: "TEXT['DELETE'] TEXT['PAGE']"
 */
function _wbe_resolve(string $input): string
{
    // Split off || fallback before any processing
    $fallback = null;
    if (str_contains($input, '||')) {
        [$input, $fallback] = explode('||', $input, 2);
        $input = trim($input);
    }

    // Normalise: strip quotes from all bracket tokens so the token-matching
    // regex stays simple — no quoting ambiguity in the pattern itself.
    $input = _wbe_strip_quotes($input);

    // Find all tokens: NS[KEY]  {NS:KEY}  NS:KEY
    if (!preg_match_all(
        '/\{[A-Z][A-Z0-9_]*:[A-Z0-9_]+\}|[A-Z][A-Z0-9_]*\[[A-Z0-9_]+\]|[A-Z][A-Z0-9_]*:[A-Z0-9_]+/i',
        $input, $matches
    )) {
        return $fallback ?? $input;
    }

    $anyHit = false;

    foreach ($matches[0] as $token) {
        [$ns, $key] = _wbe_parse_key($token);
        if (!$ns) continue;

        if (Lang::has($ns, $key)) {
            $input  = str_replace($token, Lang::get($ns, $key), $input);
            $anyHit = true;
        } else {
            if (Lang::isTracking()) {
                // [0] = the call of _wbe_resolve() inside L_(),
                // [1] = the call of L_() — that file/line is what to log
                $trace  = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
                $caller = $trace[1] ?? $trace[0];
                Lang::recordMiss($ns, $key, $caller['file'] ?? '', (int)($caller['line'] ?? 0));
            }
            $replacement = $fallback ?? ucfirst(strtolower(str_replace('_', ' ', $key)));
            $input = str_replace($token, $replacement, $input);
        }
    }

    if (!$anyHit && $fallback !== null) return $fallback;
    return $input;
}

/**
 * Apply %s / %d and positional %1$s / %2$d substitutions.
 *
 * One pass with a callback: the arguments are inserted literally — a value
 * such as 'costs $1' or 'C:\1' is no back-reference — and %d is filled as
 * well (as an integer). "%%" stays as it is, a placeholder without an argument
 * left stays in the text.
 */
function _wbe_sprintf(string $str, array $args): string
{
    if (empty($args) || !str_contains($str, '%')) return $str;

    $next = 0;   // sequential placeholders count on their own, as in sprintf()
    return preg_replace_callback(
        '/%%|%(?:([1-9]\d*)\$)?([sd])/',
        static function (array $m) use ($args, &$next): string {
            if ($m[0] === '%%') {
                return '%%';
            }
            if (($m[1] ?? '') !== '') {
                $i = (int)$m[1] - 1;
                if (!array_key_exists($i, $args)) return '';
            } else {
                $i = $next;
                if (!array_key_exists($i, $args)) return $m[0];
                $next++;
            }
            return $m[2] === 'd' ? (string)(int)$args[$i] : (string)$args[$i];
        },
        $str
    );
}

} // end function_exists guard


/**
 * Standalone include helper for language files.
 *
 * MUST be a plain function, not a class method — files included inside a
 * method run in method scope, so variables they assign ($TEXT, $MENU etc.)
 * become method-locals and are lost on return. Inside a plain function,
 * get_defined_vars() captures everything the included file assigned.
 */
function _wbe_lang_include(string $file): array
{
    $_wbe_ret = (include $file);
    $vars = get_defined_vars();
    $vars['_wbe_returned'] = $_wbe_ret;
    return $vars;
}
