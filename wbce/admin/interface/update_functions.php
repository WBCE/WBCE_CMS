<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * Update advisories: notes about installed addons that WBCE no longer ships
 * or that are installed in a version with a known problem. Listed before the
 * update starts (entries with 'breaks'), at the end of install/update.php and
 * to administrators on the backend start page.
 *
 * The list itself — one entry per addon, with its texts — is the data file
 * module_advisories.php next to this one; the generic texts most entries
 * fall back on are in wbceAdvisoryText().
 *
 * Loaded by framework/functions.php.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

defined('WB_PATH') or die('No direct access allowed');

/**
 * The addons WBCE has something to say about (module_advisories.php, which
 * documents the fields).
 *
 * @return array<string, array>  keyed by module directory
 */
function wbceAdvisoryList(): array
{
    static $list = null;
    return $list ??= (array) require __DIR__ . '/module_advisories.php';
}

/**
 * Version of a module as its info.php on disk says — read, not executed.
 * Comes before the version in the database: whoever uploads the fixed
 * version before running the update has the new code on disk while the
 * database still names the old one.
 */
function wbceModuleVersionOnDisk(string $dir): ?string
{
    $file = WB_PATH . '/modules/' . $dir . '/info.php';
    if (!is_readable($file)) {
        return null;
    }
    $v = AddonService::readInfoVars(['module_version'], (string) file_get_contents($file))['module_version'];
    return is_string($v) && $v !== '' ? $v : null;
}

/**
 * The listed modules that are installed here, in a version older than
 * 'fixed' unless $all.
 *
 * @return array<string, array>  keyed by directory; each: name, installed, active
 */
function wbceAdvisoryInstalled(bool $all = false): array
{
    global $database;
    $result = [];

    foreach (wbceAdvisoryList() as $dir => $def) {
        $row = $database->fetchRow(
            "SELECT `name`, `version`, `type` FROM `{TP}addons` WHERE `directory` = ? AND `type` IN ('module', 'module_off')",
            [$dir]
        );
        if ($row === null) {
            continue;
        }
        $installed = wbceModuleVersionOnDisk($dir) ?? (string) $row['version'];
        if (!$all && !version_compare($installed, $def['fixed'], '<')) {
            continue;
        }
        $result[$dir] = [
            'name'      => (string) $row['name'],
            'installed' => $installed,
            'active'    => $row['type'] === 'module',
        ];
    }

    return $result;
}

/**
 * Modules whose code install/update.php must not load (framework/initialize.php
 * skips their preinit/initialize files while WB_UPGRADE_SCRIPT is set): an
 * affected version of an entry with breaks 'site' — its init file would stop
 * the update script itself, before the notice could be shown.
 *
 * @return string[]  directories
 */
function wbceAdvisoryBlockedInit(): array
{
    $list = wbceAdvisoryList();
    return array_keys(array_filter(
        wbceAdvisoryInstalled(),
        fn(string $dir): bool => ($list[$dir]['breaks'] ?? '') === 'site',
        ARRAY_FILTER_USE_KEY
    ));
}

/**
 * Advisories for the addons installed here.
 *
 * Levels:
 *   critical  version with a known problem, and its code runs on the site
 *             (active and running on every page, wired in somewhere, or
 *             activity within the last 30 days)
 *   warn      version with a known problem, not running anywhere we can see
 *   info      problem fixed, but no longer shipped with WBCE (only with
 *             $withInfo — worth a line after an update, not a lasting warning)
 *
 * @param  bool $withInfo  include 'info' advisories
 * @return array[]  each: addon, name, installed, active, breaks, level,
 *                  references[], last_activity
 */
function wbceAdvisories(bool $withInfo = false): array
{
    $list   = wbceAdvisoryList();
    $result = [];

    foreach (wbceAdvisoryInstalled($withInfo) as $dir => $mod) {
        $def      = $list[$dir];
        $outdated = version_compare($mod['installed'], $def['fixed'], '<');
        if (!$outdated && !empty($def['quiet'])) {
            continue;
        }

        $references   = [];
        $lastActivity = null;
        if ($outdated) {
            $references   = !empty($def['marker']) ? wbceAdvisoryReferences($def['marker']) : [];
            $lastActivity = isset($def['activity']) ? ($def['activity'])() : null;
        }
        $running = ($mod['active'] && !empty($def['running'])) || $references !== []
                || ($lastActivity !== null && $lastActivity > time() - 30 * 86400);

        $result[] = [
            'addon'         => $dir,
            'name'          => $mod['name'],
            'installed'     => $mod['installed'],
            'active'        => $mod['active'],
            'breaks'        => $outdated ? (string) ($def['breaks'] ?? '') : '',
            'level'         => !$outdated ? 'info' : ($running ? 'critical' : 'warn'),
            'references'    => $references,
            'last_activity' => $lastActivity,
        ];
    }

    return $result;
}

/**
 * Where $marker is wired in: template files, droplets, Code2 sections and
 * output filters. 'guarded' tells whether a file_exists() check precedes it
 * (a heuristic — without one, removing the addon breaks the page).
 *
 * @return array[]  each: where (string), guarded (bool)
 */
function wbceAdvisoryReferences(string $marker): array
{
    global $database;
    $found   = [];
    // file_exists() within 300 characters before or after the marker: both
    // "if (file_exists('…/count.php'))" and "$f = '…/count.php'; if (file_exists($f))"
    $guarded = function (string $code) use ($marker): bool {
        $pos = stripos($code, $marker);
        return $pos !== false
            && stripos(substr($code, max(0, $pos - 300), 600 + strlen($marker)), 'file_exists') !== false;
    };

    $templates = WB_PATH . '/templates';
    if (is_dir($templates)) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($templates, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($files as $file) {
            if (!preg_match('/\.(php|htt|twig|inc|html?)$/i', $file->getFilename())) {
                continue;
            }
            $code = (string) @file_get_contents($file->getPathname());
            if (stripos($code, $marker) !== false) {
                $found[] = [
                    'where'   => str_replace('\\', '/', substr($file->getPathname(), strlen(WB_PATH))),
                    'guarded' => $guarded($code),
                ];
            }
        }
    }

    // code stored in the database: [table, label column, code column, label prefix]
    foreach ([
        ['{TP}mod_droplets',               'name',       'code',    'Droplet '],
        ['{TP}mod_code2',                  'section_id', 'content', 'Code2, section '],
        ['{TP}mod_outputfilter_dashboard', 'name',       'func',    'Output filter '],
    ] as [$table, $label, $column, $prefix]) {
        if (!$database->tableExists($table)) {
            continue;
        }
        foreach ($database->fetchAll(
            "SELECT `{$label}` AS `label`, `{$column}` AS `code` FROM `{$table}` WHERE `{$column}` LIKE ?",
            ['%' . $marker . '%']
        ) as $rec) {
            $found[] = ['where' => $prefix . $rec['label'], 'guarded' => $guarded((string) $rec['code'])];
        }
    }

    return $found;
}

/**
 * The advisory as HTML (escaped), in the given language.
 *
 * @param array  $advisory  one entry of wbceAdvisories()
 * @param string $lang      'DE', 'EN', 'NL' …; empty = LANGUAGE, else EN
 */
function wbceAdvisoryHtml(array $advisory, string $lang = ''): string
{
    $def = wbceAdvisoryList()[$advisory['addon']];
    $e   = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $v   = wbceAdvisoryVars($advisory);
    $t   = fn(string $key, array $vars = []): string
        => $e(strtr(wbceAdvisoryText($advisory['addon'], $key, $lang), $vars + $v));

    $html = '<strong>' . $t('title_' . $advisory['level']) . '</strong>';
    if ($t('dropped') !== '') {
        $html .= '<br>' . $t('dropped');
    }
    if ($advisory['level'] === 'info') {
        return $html . ' <a href="' . $e($def['url']) . '" target="_blank" rel="noopener">' . $t('aor') . '</a>';
    }

    if (!$advisory['active']) {
        $html .= '<br>' . $t('deactivated');
    }
    if ($advisory['last_activity'] !== null) {
        $html .= '<br>' . $t('last_activity', ['{date}' => date('Y-m-d', $advisory['last_activity'])]);
    }
    if ($advisory['references'] !== []) {
        $html .= '<br>' . $t('references') . '<ul>';
        foreach ($advisory['references'] as $ref) {
            $html .= '<li><code>' . $e($ref['where']) . '</code>' . ($ref['guarded'] ? '' : ' — ' . $t('unguarded')) . '</li>';
        }
        $html .= '</ul>';
    }

    // an addon may leave out "switch to another addon" (empty text)
    $switch = $t('option_switch');
    $html .= ($advisory['references'] === [] ? '<br>' : '') . $t('options') . '<ul>'
           . '<li><a href="' . $e($def['url']) . '" target="_blank" rel="noopener">' . $t('option_update') . '</a></li>'
           . ($switch !== '' ? '<li><a href="https://addons.wbce.org/" target="_blank" rel="noopener">' . $switch . '</a></li>' : '')
           . '<li>' . $t(in_array(false, array_column($advisory['references'], 'guarded'), true) ? 'option_remove_refs' : 'option_remove') . '</li>'
           . '</ul>';

    return $html;
}

/**
 * The advisory as one short HTML block (escaped) for the list before the
 * update starts: what is wrong, and the link to the fixed version.
 */
function wbceAdvisoryShortHtml(array $advisory, string $lang = ''): string
{
    $def = wbceAdvisoryList()[$advisory['addon']];
    $e   = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $v   = wbceAdvisoryVars($advisory);
    $t   = fn(string $key): string => $e(strtr(wbceAdvisoryText($advisory['addon'], $key, $lang), $v));

    return '<strong>' . $t('title_warn') . '</strong>'
         . ($t('dropped') !== '' ? '<br>' . $t('dropped') : '')
         . '<br><a href="' . $e($def['url']) . '" target="_blank" rel="noopener">' . $t('option_update') . '</a>';
}

/** Placeholders of the advisory texts. */
function wbceAdvisoryVars(array $advisory): array
{
    $def = wbceAdvisoryList()[$advisory['addon']];
    return [
        '{name}'      => $advisory['name'],
        '{installed}' => $advisory['installed'],
        '{fixed}'     => $def['fixed'],
        '{current}'   => $def['current'],
    ];
}

/**
 * Text of an advisory in the given language: the addon's own text
 * (module_advisories.php), else the generic one — each in the language,
 * else in EN.
 */
function wbceAdvisoryText(string $addon, string $key, string $lang = ''): string
{
    static $generic = [
        'EN' => [
            'title_critical'     => '{name} {installed} does not work with WBCE 1.7, and it is active on this site.',
            'title_warn'         => '{name} {installed} does not work with WBCE 1.7.',
            'title_info'         => '{name} {installed} is up to date.',
            'dropped'            => '',
            'aor'                => 'Add-on Repository',
            'deactivated'        => 'The module is deactivated: its code does not run. Installing version {fixed} or later activates it again.',
            'last_activity'      => 'Last activity: {date}',
            'references'         => 'The module is included here:',
            'unguarded'          => 'without a file_exists() check',
            'options'            => 'What you can do:',
            'option_update'      => 'Install {name} {current} (Add-on Repository) — upload it under Add-ons → Modules.',
            'option_switch'      => '',
            'option_remove'      => 'No longer needed? Remove the module (Add-ons → Modules).',
            'option_remove_refs' => 'Remove the module (Add-ons → Modules) — first take the includes listed above out of the template, or the pages without a file_exists() check stop working.',
        ],
        'DE' => [
            'title_critical'     => '{name} {installed} funktioniert mit WBCE 1.7 nicht und ist auf dieser Website aktiv.',
            'title_warn'         => '{name} {installed} funktioniert mit WBCE 1.7 nicht.',
            'title_info'         => '{name} {installed} ist aktuell.',
            'aor'                => 'Add-on-Repository',
            'deactivated'        => 'Das Modul ist deaktiviert: Sein Code läuft nicht. Mit Version {fixed} oder neuer wird es wieder aktiv.',
            'last_activity'      => 'Letzte Aktivität: {date}',
            'references'         => 'Das Modul wird hier eingebunden:',
            'unguarded'          => 'ohne file_exists()-Prüfung',
            'options'            => 'Was Sie tun können:',
            'option_update'      => '{name} {current} installieren (Add-on-Repository) — hochladen unter Erweiterungen → Module.',
            'option_remove'      => 'Nicht mehr gebraucht? Das Modul entfernen (Erweiterungen → Module).',
            'option_remove_refs' => 'Das Modul entfernen (Erweiterungen → Module) — vorher die oben genannten Einbindungen aus dem Template nehmen, sonst funktionieren die Seiten ohne file_exists()-Prüfung nicht mehr.',
        ],
        'NL' => [
            'title_critical'     => '{name} {installed} werkt niet met WBCE 1.7 en is actief op deze website.',
            'title_warn'         => '{name} {installed} werkt niet met WBCE 1.7.',
            'title_info'         => '{name} {installed} is actueel.',
            'aor'                => 'Add-on Repository',
            'deactivated'        => 'De module is gedeactiveerd: de code wordt niet uitgevoerd. Met versie {fixed} of nieuwer wordt de module weer actief.',
            'last_activity'      => 'Laatste activiteit: {date}',
            'references'         => 'De module wordt hier ingevoegd:',
            'unguarded'          => 'zonder file_exists()-controle',
            'options'            => 'Wat u kunt doen:',
            'option_update'      => '{name} {current} installeren (Add-on Repository) — uploaden onder Extra’s → Modules.',
            'option_remove'      => 'Niet meer nodig? Verwijder de module (Extra’s → Modules).',
            'option_remove_refs' => 'Verwijder de module (Extra’s → Modules) — haal eerst de hierboven genoemde invoegingen uit de template, anders werken de pagina\'s zonder file_exists()-controle niet meer.',
        ],
    ];

    $lang  = strtoupper($lang !== '' ? $lang : (defined('LANGUAGE') ? LANGUAGE : 'EN'));
    $own   = wbceAdvisoryList()[$addon]['texts'] ?? [];
    return $own[$lang][$key] ?? $generic[$lang][$key] ?? $own['EN'][$key] ?? $generic['EN'][$key] ?? $key;
}

/**
 * Module init files that threw while framework/initialize.php loaded them
 * during install/update.php (where it catches instead of failing).
 *
 * @return array<string, array>  keyed by directory; each: file, message
 */
function wbceInitFailures(): array
{
    return $GLOBALS['wbce_init_failures'] ?? [];
}
