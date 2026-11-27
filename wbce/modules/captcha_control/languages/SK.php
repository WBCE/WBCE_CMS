<?php
/**
 * captcha_control — SK.php
 *
 * @copyright WBCE Project (2015-)
 * @license   GNU GPL2 (or any later version)
 */

$module_name        = 'Captcha &amp; Ochrana pred spamom';
$module_description = 'Administrátorský nástroj na konfiguráciu ALTCHA captcha';

// ── General ──────────────────────────────────────────────────────────────────
$CAPTCHA['HEADING']            = 'Captcha &amp; Ochrana pred spamom';
$CAPTCHA['HOWTO']              = 'Nakonfigurujte ALTCHA proof-of-work captcha a Honeypot filter spamu. Obe chránia formuláre na celej stránke bez akéjko&ľvek záťaže pre používate&ľov.';
$CAPTCHA['CAPTCHA_TYPE']       = 'Typ captcha';
$CAPTCHA['CAPTCHA_EXP']        = 'ALTCHA je vlastne hostovaná, ochranu súkromia rešpektujúca proof-of-work captcha. Nevyžaduje žiadne externé služby.';
$CAPTCHA['USE_SIGNUP_CAPTCHA'] = 'Aktivovať captcha pre registrácie';

// ── Advanced Spam Protection ──────────────────────────────────────────────────
$CAPTCHA['ASP_LABEL']             = 'Pokročilá ochrana pred spamom (Honeypot)';
$CAPTCHA['ASP_DESCRIPTION']       = 'Skryté pole odhalí botov, ktorí automaticky vypĺńajú všetky vstupné polia. Nevyžaduje žiadnu akciu od používate&ľa. Funguje nezávisle od captcha vyššie.';
$CAPTCHA['MODULES_SETTINGS_INFO'] = '<b>DÔLEŽITÉ:</b> Jednotlivé moduly ako <i>MiniForm</i>, <i>Guestbook</i> atď. majú vlastné nastavenia pre použitie Captcha vo formulári modulu. <br><b>Skontrolujte nastavenia príslušných modulov</b>.';

// ── Widget customization ──────────────────────────────────────────────────────
$CAPTCHA['WIDGET_HEADING']     = 'Prispôsobenie widgetu';
$CAPTCHA['AUTO_LABEL']         = 'Režim spustenia';
$CAPTCHA['AUTO_OFF']           = 'Ručne (klik)';
$CAPTCHA['AUTO_ONLOAD']        = 'Automaticky';
$CAPTCHA['AUTO_ONSUBMIT']      = 'Pri odoslaní formulára';
$CAPTCHA['DELAY_LABEL']        = 'Oneskorenie';
$CAPTCHA['DELAY_HINT']         = 'ms pauzy pred spustením PoW — sťažuje automatizované útoky';
$CAPTCHA['HIDEFOOTER']         = 'Skryť pätu "Powered by ALTCHA"';
$CAPTCHA['HIDELOGO']           = 'Skryť logo ALTCHA';
$CAPTCHA['COLOR_BRAND']        = 'Farba zvýraznenia';
$CAPTCHA['COLOR_BRAND_HINT']   = 'Spinner &amp; rámeček';
$CAPTCHA['COLOR_SUCCESS']      = 'Farba zaškrtnutia';
$CAPTCHA['COLOR_BASE']         = 'Pozadie widgetu';
$CAPTCHA['COLOR_CHECKBOX']     = 'Pozadie zaškrtávacieho políčka';
$CAPTCHA['COLOR_TEXT']         = 'Farba textu';
$CAPTCHA['BORDER_RADIUS']      = 'Zaoblenie rohov';
$CAPTCHA['COLOR_DEFAULT']      = 'Predvolené';
$CAPTCHA['CORNER_SQUARE']      = 'Hrnatý';
$CAPTCHA['CORNER_LIGHT']       = 'Mierne';
$CAPTCHA['CORNER_ROUND']       = 'Okrúhly';
$CAPTCHA['PREVIEW']            = 'Náh&ľad';
$CAPTCHA['WIDGET_FOOTER_TEXT'] = 'Chránené ALTCHA';

// ── No HTTPS fallback ────────────────────────────────────────────────────────
$CAPTCHA['NO_HTTPS_HEADING']       = 'Žiadne nastavenia k dispozícii — vyžaduje sa HTTPS';
$CAPTCHA['NO_HTTPS_INFO']          = 'ALTCHA využíva funkciu prehliadača (Web Crypto), ktorá funguje iba na stránkach s HTTPS. Táto stránka je momentálne dostupná iba cez bežné HTTP, preto by widget nikdy nedokázal dokončiť overenie — nie je tu teda čo nastavovať, kým nebude nainštalovaný SSL certifikát a stránka nebude prepnutá na HTTPS.';
$CAPTCHA['NO_HTTPS_FALLBACK']      = 'Medzitým sa automaticky používa jednoduchá matematická captcha (napr. „3 + 5 = ?"), aby formuláre zostali chránené.';
$CAPTCHA['VERIFICATION_INFO_RES']  = 'Vyriešte prosím výpočet na potvrdenie, že nie ste robot.';
