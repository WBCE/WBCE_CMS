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
$module_name = 'Фильтр вывода e-mail';
$module_description = 'A tool to configure the basic output filter of WB(CE)';

// Headings and text outputs
$OPF['HEADING'] = 'Настройки: Output Filter';
$OPF['HOWTO'] = 'Вы можете настроить фильтрацию, используя настройки ниже.<p style="line-height:1.5em;"><strong>Важно: </strong>Mailto ссылки могут быть скрыты от спамеров с помощью Javascript. Чтобы использовать эту возможность, добав
ьте следующий PHP код <code style="background:#FFA;color:#900;">&lt;?php register_frontend_modfiles(\'js\');?&gt;</code> в &lt;head&gt; секцию index.php файла вашего шаблона. Иначе только символ @ будет заменен в mailto ссылках.</p>';
$OPF['WARNING'] = '';

// Text and captions of form elements
$OPF['BASIC_CONF'] = 'Основные настройки Email';
$OPF['SYS_REL'] = 'Frontendoutput with relative Urls';
$OPF['EMAIL_FILTER'] = 'Скрывать Email адреса в тексте';
$OPF['MAILTO_FILTER'] = 'Скрывать Email адреса в mailto ссылках';
$OPF['ENABLED'] = 'Включено';
$OPF['DISABLED'] = 'Выключено';

$OPF['REPLACEMENT_CONF']= 'Замены в адресах Email';
$OPF['AT_REPLACEMENT'] = 'Заменять "@" на';
$OPF['DOT_REPLACEMENT'] = 'Заменять "." на';

$OPF['ALL_ON_OFF'] = 'Enable/Disable all old Outputfilter';
$OPF['DROPLETS'] = 'Droplets filter';
$OPF['WBLINK'] = 'WB-Link Filter';
$OPF['INSERT'] = 'CSS, JS, Meta Insert Filter';
$OPF['JS_MAILTO'] = 'Use Javascript on Mailtofilter';
$OPF['JS_TEXT'] = 'Javascript для видимых адресов';
$OPF['JS_TEXT_HINT'] = 'Адрес отсутствует в коде и вставляется браузером. <strong>Без JavaScript он не виден</strong>. Это касается и адресов в тексте ссылки; для ссылок включите также JavaScript для фильтра mailto, иначе адрес останется в цели ссылки.';
$OPF['REPLACEMENT_HINT'] = '<strong>Leave both fields empty</strong> for the recommended variant without JavaScript: the address is encoded character by character as HTML entities, with <code>@</code> and <code>.</code> additionally wrapped in <code>&lt;span&gt;</code>. Visitors read <code>max@example.com</code>. This stops simple harvesters, but entities are easy to decode — only the JavaScript mode keeps the address out of the source.';
$OPF['SHORT_URL'] = 'Use short url filter';
$OPF['CSS_TO_HEAD'] = 'Use CSS to head';
