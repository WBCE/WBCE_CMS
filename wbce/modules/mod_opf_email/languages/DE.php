<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright    Ryan Djurovich (2004-2009)
 * @copyright    WebsiteBaker Org. e.V. (2009-2015)
 * @copyright    WBCE Project (2015-)
 * @category     tool
 * @package      OPF E-Mail
 * @version      1.1.7
 * @authors      Martin Hecht (mrbaseman)
 * @link         https://forum.wbce.org/viewtopic.php?id=176
 * @license      GNU GPL2 (or any later version)
 * @platform     WBCE 1.x
 * @requirements OutputFilter Dashboard 1.5.x and PHP 5.4 or higher
 *
 **/

/* -------------------------------------------------------- */
// Must include code to stop this file being accessed directly
if (!defined('WB_PATH')) {
    // Stop this file being access directly
    if (!headers_sent()) {
        header("Location: ../index.php", true, 301);
    }
    die('<head><title>Access denied</title></head><body><h2 style="color:red;margin:3em auto;text-align:center;">Cannot access this file directly</h2></body></html>');
}
/* -------------------------------------------------------- */

// Modulbeschreibung
$module_name = 'E-Mail-Ausgabefilter';
$module_description = 'Dieses Modul erlaubt die Filterung von Inhalten vor der Anzeige im Frontend.';

// Ueberschriften und Textausgaben
$OPF['HEADING'] = 'Optionen: Ausgabefilterung';
$OPF['HOWTO'] = 'Über nachfolgende Optionen kann die Ausgabefilterung konfiguriert werden.';
$OPF['WARNING'] = '';

// Text von Form Elementen
$OPF['BASIC_CONF'] = 'Grundeinstellungen';
$OPF['SYS_REL'] = 'Frontendausgabe mit relativen URLs';
$OPF['EMAIL_FILTER'] = 'Filtere E-Mail Adressen im Text';
$OPF['MAILTO_FILTER'] = 'Filtere E-Mail Adressen in mailto-Links';
$OPF['ENABLED'] = 'Aktiviert';
$OPF['DISABLED'] = 'Deaktiviert';

$OPF['REPLACEMENT_CONF'] = 'E-Mail-Ersetzungen';
$OPF['AT_REPLACEMENT'] = 'Ersetze "@" durch';
$OPF['DOT_REPLACEMENT'] = 'Ersetze "." durch';

$OPF['ALL_ON_OFF'] = 'Alle Filter aktivieren/deaktivieren';
$OPF['DROPLETS'] = 'Droplets-Filter';
$OPF['WBLINK'] = 'wblink-Filter';
$OPF['INSERT'] = 'CSS-, JS-, Meta-Insert-Filter';
$OPF['JS_MAILTO'] = 'Javascript für Mailto-Filter';
$OPF['JS_TEXT'] = 'Javascript für sichtbare Adressen';
$OPF['JS_TEXT_HINT'] = 'Die Adresse steht dann gar nicht mehr im Quelltext, sondern wird erst im Browser eingesetzt. <strong>Ohne JavaScript ist sie nicht sichtbar</strong> – es gibt bewusst keinen Ersatztext. Das gilt auch für Adressen als Linktext; für Links zusätzlich „Javascript für Mailto-Filter“ einschalten, sonst bleibt die Adresse im Linkziel stehen.';
$OPF['REPLACEMENT_HINT'] = '<strong>Beide Felder leer lassen</strong> für die empfohlene Variante ohne JavaScript: Die Adresse wird zeichenweise als HTML-Entity kodiert, <code>@</code> und <code>.</code> zusätzlich in <code>&lt;span&gt;</code> gekapselt. Besucher lesen <code>max@example.com</code>. Das hält einfache Sammler ab, Entities lassen sich aber leicht dekodieren – ganz aus dem Quelltext heraus hält die Adresse nur der JavaScript-Modus.';
$OPF['SHORT_URL'] = 'Short Url Filter(kein /pages/, kein .php)';
$OPF['CSS_TO_HEAD'] = 'CSS in den Head transferieren';
