<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * Known problems of addons with this WBCE version, and recommended addon
 * updates — the list behind the update advisories
 * (admin/interface/update_functions.php).
 *
 * Shown in three places, for every entry whose installed version is older
 * than 'fixed':
 *   - install/update.php, BEFORE the update: entries with 'breaks' in a list
 *     the administrator has to confirm before the update starts; the others
 *     as "recommended module updates" (nothing to confirm)
 *   - install/update.php, after the update
 *   - the backend start page, to administrators, until the addon is updated
 * A recommendation ('bugfix', 'recommended') can be hidden there for good
 * ("do not show again", setting 'advisories_dismissed'); it then shows up
 * nowhere — until a new entry for the module names a higher 'fixed'.
 *
 * What belongs here — the list ships with WBCE and is not updated between
 * releases, so it has to stay short enough to be read:
 *   - modules that stop working with this version ('breaks')
 *   - known security holes
 *   - bugs that damage or lose data
 *   - errors under PHP 8.x / WBCE 1.7 that do not stop the site (warnings,
 *     wrong output)
 * NOT a new version that only adds features.
 *
 * One entry per module, keyed by its directory:
 *
 *   fixed     first version without the problem; older ones are affected
 *   current   version to recommend
 *   url       where to get it
 *   breaks    what goes wrong with an affected version after the update:
 *               'site'     the site or the backend stops working (blank page,
 *                          fatal error) — the update can deactivate the
 *                          module until a fixed version is installed
 *               'feature'  the module (or a part of it) stops working
 *   reason    instead of 'breaks' (an entry has exactly one of the two) —
 *             why an update is recommended:
 *               'security'     a known security hole; critical while its
 *                              code runs on the site
 *               'bugfix'       a version that corrects a bug (data, PHP 8.x
 *                              / WBCE 1.7 errors that do not stop the site)
 *               'recommended'  anything else worth the update
 *             the generic headline depends on it, so an entry usually needs
 *             only 'dropped'
 *   marker    optional — what a template/droplet/filter contains when it runs
 *             the module's code on every page (searched to find where it is
 *             wired in)
 *   running   optional: true = the module's code runs on every page while it
 *             is active (snippets, initialize.php) — an affected version is
 *             critical
 *   activity  optional: fn(): ?int — timestamp of the last recorded activity
 *   quiet     optional: true = no 'info' line once the version is current
 *             (for addons WBCE still ships or never shipped)
 *   texts     per language (EN required), only the keys that differ from the
 *             generic texts in wbceAdvisoryText(); usually just 'dropped':
 *             what is wrong and what the fixed version does. Headlines:
 *             title_critical / title_warn (breaks, security), title_notice
 *             (bugfix, recommended), title_info (up to date). Placeholders:
 *             {name} {installed} {fixed} {current}
 *
 * Read only — never include()d by anything but wbceAdvisoryList().
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

defined('WB_PATH') or die('No direct access allowed');

return [

    'frontend_final_css' => [
        'fixed'   => '1.0.1',   // 0.4.x: CSS in var/ (closed since 1.7.0), editor needs the removed EditArea
        'current' => '1.0.1',
        'url'     => 'https://addons.wbce.org/pages/addons.php?do=item&item=136',
        'breaks'  => 'feature',
        'running' => true,
        'quiet'   => true,
        'texts'   => [
            'EN' => [
                'title_critical' => '{name} {installed} does not work with WBCE 1.7: its stylesheet is no longer loaded, so the site may look different.',
                'dropped'        => 'Version {installed} keeps its CSS file in var/, which WBCE 1.7 closes for web access, and its editor needs EditArea, which WBCE 1.7 no longer ships. Version {current} takes the existing CSS over automatically.',
                'option_update'  => 'Install Frontend Final CSS {current} (Add-on Repository) — upload it under Add-ons → Modules.',
                'option_remove'  => 'No longer needed? Remove the module (Add-ons → Modules).',
            ],
            'DE' => [
                'title_critical' => '{name} {installed} funktioniert mit WBCE 1.7 nicht: Sein Stylesheet wird nicht mehr geladen, die Website kann daher anders aussehen.',
                'dropped'        => 'Version {installed} legt ihre CSS-Datei in var/ ab, das WBCE 1.7 für Zugriffe aus dem Web sperrt, und ihr Editor braucht EditArea, das WBCE 1.7 nicht mehr mitliefert. Version {current} übernimmt das vorhandene CSS automatisch.',
                'option_update'  => 'Frontend Final CSS {current} installieren (Add-on-Repository) — hochladen unter Erweiterungen → Module.',
                'option_remove'  => 'Nicht mehr gebraucht? Das Modul entfernen (Erweiterungen → Module).',
            ],
            'NL' => [
                'title_critical' => '{name} {installed} werkt niet met WBCE 1.7: de stylesheet wordt niet meer geladen, de website kan er daardoor anders uitzien.',
                'dropped'        => 'Versie {installed} bewaart het CSS-bestand in var/, dat WBCE 1.7 afsluit voor toegang via het web, en de editor heeft EditArea nodig, dat WBCE 1.7 niet meer meelevert. Versie {current} neemt de bestaande CSS automatisch over.',
                'option_update'  => 'Frontend Final CSS {current} installeren (Add-on Repository) — uploaden onder Extra’s → Modules.',
                'option_remove'  => 'Niet meer nodig? Verwijder de module (Extra’s → Modules).',
            ],
        ],
    ],

    'rss_feed_all' => [
        'fixed'   => '0.4.5',   // up to 0.4.4: include.php requires framework/class.frontend.php (gone in 1.7)
        'current' => '0.4.5',
        'url'     => 'https://addons.wbce.org/pages/addons.php?do=item&item=104',
        'breaks'  => 'site',
        'running' => true,      // a snippet: include.php is loaded on every frontend page
        'texts'   => [
            'EN' => ['dropped' => 'Up to version 0.4.4 the module loads a core file WBCE 1.7 no longer ships (framework/class.frontend.php). As it runs on every page, the whole website stays blank; the backend still works. Version {fixed} is adapted to WBCE 1.7.'],
            'DE' => ['dropped' => 'Bis Version 0.4.4 lädt das Modul eine Kerndatei, die WBCE 1.7 nicht mehr mitliefert (framework/class.frontend.php). Weil es auf jeder Seite läuft, bleibt die ganze Website leer; das Backend funktioniert weiter. Version {fixed} ist an WBCE 1.7 angepasst.'],
            'NL' => ['dropped' => 'Tot en met versie 0.4.4 laadt de module een kernbestand dat WBCE 1.7 niet meer meelevert (framework/class.frontend.php). Omdat ze op elke pagina draait, blijft de hele website leeg; de backend werkt nog. Versie {fixed} is aangepast aan WBCE 1.7.'],
        ],
    ],

    'wbstats' => [
        'fixed'    => '0.2.5.11',   // SQL injection in class.count.php (getUTM()) closed
        'current'  => '0.2.5.12',
        'url'      => 'https://addons.wbce.org/pages/addons.php?do=item&item=85',
        'reason'   => 'security',
        'marker'   => 'wbstats/count.php',
        'activity' => function (): ?int {
            global $database;
            if (!$database->tableExists('{TP}mod_wbstats_day')) {
                return null;
            }
            $day = (string) $database->fetchValue("SELECT MAX(`day`) FROM `{TP}mod_wbstats_day`");
            $ts  = preg_match('/^\d{8}$/', $day) ? strtotime($day) : false;
            return $ts === false ? null : $ts;
        },
        'texts'    => [
            'EN' => [
                'title_critical'     => '{name} {installed} has a known security hole, and its visitor counter is running on this site.',
                'title_warn'         => '{name} {installed} is outdated and has a known security hole.',
                'title_info'         => '{name} {installed} is no longer shipped with WBCE.',
                'dropped'            => 'WBCE no longer ships wbstats: the installed module stays, but it is no longer updated with WBCE.',
                'aor'                => 'Future versions: Add-on Repository',
                'last_activity'      => 'Last visit counted: {date}',
                'references'         => 'The counter is included here:',
                'option_update'      => 'Update to wbstats {current} (Add-on Repository)',
                'option_switch'      => 'Switch to another statistics module (Add-on Repository)',
                'option_remove'      => 'Remove wbstats (Add-ons → Modules).',
                'option_remove_refs' => 'Remove wbstats (Add-ons → Modules) — first take the includes listed above out of the template, or the pages without a file_exists() check stop working.',
            ],
            'DE' => [
                'title_critical'     => '{name} {installed} hat eine bekannte Sicherheitslücke, und der Besucherzähler läuft auf dieser Website.',
                'title_warn'         => '{name} {installed} ist veraltet und hat eine bekannte Sicherheitslücke.',
                'title_info'         => '{name} {installed} wird nicht mehr mit WBCE ausgeliefert.',
                'dropped'            => 'WBCE liefert wbstats nicht mehr mit: Das installierte Modul bleibt erhalten, wird mit WBCE aber nicht mehr aktualisiert.',
                'aor'                => 'Neue Versionen: Add-on-Repository',
                'last_activity'      => 'Zuletzt gezählter Besuch: {date}',
                'references'         => 'Der Zähler wird hier eingebunden:',
                'option_update'      => 'Auf wbstats {current} aktualisieren (Add-on-Repository)',
                'option_switch'      => 'Auf ein anderes Statistik-Modul umsteigen (Add-on-Repository)',
                'option_remove'      => 'wbstats entfernen (Erweiterungen → Module).',
                'option_remove_refs' => 'wbstats entfernen (Erweiterungen → Module) — vorher die oben genannten Einbindungen aus dem Template nehmen, sonst funktionieren die Seiten ohne file_exists()-Prüfung nicht mehr.',
            ],
            'NL' => [
                'title_critical'     => '{name} {installed} heeft een bekend beveiligingslek, en de bezoekersteller draait op deze website.',
                'title_warn'         => '{name} {installed} is verouderd en heeft een bekend beveiligingslek.',
                'title_info'         => '{name} {installed} wordt niet meer met WBCE meegeleverd.',
                'dropped'            => 'WBCE levert wbstats niet meer mee: de geïnstalleerde module blijft staan, maar wordt niet meer met WBCE bijgewerkt.',
                'aor'                => 'Nieuwe versies: Add-on Repository',
                'last_activity'      => 'Laatst getelde bezoek: {date}',
                'references'         => 'De teller wordt hier ingevoegd:',
                'option_update'      => 'Bijwerken naar wbstats {current} (Add-on Repository)',
                'option_switch'      => 'Overstappen op een andere statistiekmodule (Add-on Repository)',
                'option_remove'      => 'wbstats verwijderen (Extra’s → Modules).',
                'option_remove_refs' => 'wbstats verwijderen (Extra’s → Modules) — haal eerst de hierboven genoemde invoegingen uit de template, anders werken de pagina\'s zonder file_exists()-controle niet meer.',
            ],
        ],
    ],

];
