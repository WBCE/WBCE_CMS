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

// Module description

// Module description
$module_name = 'Filtr wyjścia e-mail';
$module_description = 'Narzędzie do konfiguracji podstawowego filtra wyjścia WB(CE)';

// Headings and text outputs
$OPF['HEADING'] = 'Opcje: filtrowanie wyjścia';
$OPF['HOWTO'] = 'Poniższe opcje pozwalają skonfigurować filtrowanie wyjścia.';
$OPF['WARNING'] = '';

// Text and captions of form elements
$OPF['BASIC_CONF'] = 'Podstawowa konfiguracja e-mail';
$OPF['SYS_REL'] = 'Wyjście frontendu ze względnymi adresami URL';
$OPF['EMAIL_FILTER'] = 'Filtruj adresy e-mail w tekście';
$OPF['MAILTO_FILTER'] = 'Filtruj adresy e-mail w linkach mailto';
$OPF['ENABLED'] = 'Włączone';
$OPF['DISABLED'] = 'Wyłączone';

$OPF['REPLACEMENT_CONF']= 'Zamienniki w adresach e-mail';
$OPF['AT_REPLACEMENT']  = 'Zastąp "@" przez';
$OPF['DOT_REPLACEMENT'] = 'Zastąp "." przez';

$OPF['ALL_ON_OFF'] = 'Włącz/wyłącz wszystkie stare filtry wyjścia';
$OPF['DROPLETS'] = 'Filtr Droplets';
$OPF['WBLINK'] = 'Filtr WB-Link';
$OPF['INSERT'] = 'Filtr wstawiania CSS, JS i Meta';
$OPF['JS_MAILTO'] = 'Użyj JavaScriptu w filtrze mailto';
$OPF['JS_TEXT'] = 'JavaScript dla widocznych adresów';
$OPF['JS_TEXT_HINT'] = 'Adres w ogóle nie występuje wtedy w kodzie źródłowym, lecz jest wstawiany dopiero w przeglądarce. <strong>Bez JavaScriptu nie jest widoczny</strong> – celowo nie ma tekstu zastępczego. Dotyczy to także adresów jako tekstu linku; dla linków włącz też JavaScript w filtrze mailto, w przeciwnym razie adres pozostaje w celu linku.';
$OPF['REPLACEMENT_HINT'] = '<strong>Pozostaw oba pola puste</strong>, aby użyć zalecanego wariantu bez JavaScriptu: adres jest kodowany znak po znaku jako encje HTML, a <code>@</code> i <code>.</code> są dodatkowo ujęte w <code>&lt;span&gt;</code>. Odwiedzający widzą <code>max@example.com</code>. To zatrzymuje proste roboty, ale encje łatwo zdekodować – całkowicie usuwa adres z kodu źródłowego tylko tryb JavaScript.';
$OPF['SHORT_URL'] = 'Użyj filtra krótkich adresów URL';
$OPF['CSS_TO_HEAD'] = 'Użyj CSS w nagłówku';
