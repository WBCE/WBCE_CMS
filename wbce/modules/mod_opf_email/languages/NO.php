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
$module_name = 'E-post-utdatafilter';
$module_description = 'A tool to configure the basic output filter of WB(CE)';

// Headings and text outputs
$OPF['HEADING'] = 'Valg: Filtrering av ut data';
$OPF['HOWTO'] = 'Du kan gjøre innstillinger for utdatafitreringen i valgene nedenfor.'; 
$OPF['WARNING'] = '';

// Text and captions of form elements
$OPF['BASIC_CONF'] = 'Enkel Epost konfigurasjon';
$OPF['SYS_REL'] = 'Frontendoutput with relative Urls';
$OPF['EMAIL_FILTER'] = 'Filtrer Epost adresser i tekst';
$OPF['MAILTO_FILTER'] = 'Filtrer Epost adresser i mailto linker';
$OPF['ENABLED'] = 'Påslått';
$OPF['DISABLED'] = 'Avslått';

$OPF['REPLACEMENT_CONF']= 'Endringe i Epost adresser';
$OPF['AT_REPLACEMENT']  = 'Bytt "@" med';
$OPF['DOT_REPLACEMENT'] = 'Bytt "." med';

$OPF['ALL_ON_OFF'] = 'Enable/Disable all old Outputfilter';
$OPF['DROPLETS'] = 'Droplets filter';
$OPF['WBLINK'] = 'WB-Link Filter';
$OPF['INSERT'] = 'CSS, JS, Meta Insert Filter';
$OPF['JS_MAILTO'] = 'Use Javascript on Mailtofilter';
$OPF['JS_TEXT'] = 'Javascript for synlige adresser';
$OPF['JS_TEXT_HINT'] = 'Adressen finnes da ikke i kildekoden, men settes inn av nettleseren. <strong>Uten JavaScript er den ikke synlig</strong> – det finnes bevisst ingen reservetekst. Dette gjelder også adresser som lenketekst; for lenker må JavaScript for mailto-filteret også slås på, ellers blir adressen stående i lenkemålet.';
$OPF['REPLACEMENT_HINT'] = '<strong>Leave both fields empty</strong> for the recommended variant without JavaScript: the address is encoded character by character as HTML entities, with <code>@</code> and <code>.</code> additionally wrapped in <code>&lt;span&gt;</code>. Visitors read <code>max@example.com</code>. This stops simple harvesters, but entities are easy to decode — only the JavaScript mode keeps the address out of the source.';
$OPF['SHORT_URL'] = 'Use short url filter';
$OPF['CSS_TO_HEAD'] = 'Use CSS to head';
