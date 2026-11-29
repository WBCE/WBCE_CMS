<?php
/**
 * captcha_control — FR.php
 *
 * @copyright WBCE Project (2015-)
 * @license   GNU GPL2 (or any later version)
 */

$module_name        = 'Captcha &amp; Protection anti-spam';
$module_description = 'Outil d\'administration pour configurer le captcha ALTCHA';

// ── General ──────────────────────────────────────────────────────────────────
$CAPTCHA['HEADING']            = 'Captcha &amp; Protection anti-spam';
$CAPTCHA['HOWTO']              = 'Configurez le captcha ALTCHA proof-of-work et le filtre anti-spam Honeypot. Les deux protègent les formulaires sur l\'ensemble du site sans aucune friction pour l\'utilisateur.';
$CAPTCHA['CAPTCHA_TYPE']       = 'Type de captcha';
$CAPTCHA['CAPTCHA_EXP']        = 'ALTCHA est un captcha proof-of-work auto-hébergé et respectueux de la vie privée. Aucun service tiers requis.';
$CAPTCHA['USE_SIGNUP_CAPTCHA'] = 'Activer le captcha pour les inscriptions';

// ── Advanced Spam Protection ──────────────────────────────────────────────────
$CAPTCHA['ASP_LABEL']             = 'Protection avancée anti-spam (Honeypot)';
$CAPTCHA['ASP_DESCRIPTION']       = 'Un champ caché détecte les bots qui remplissent automatiquement tous les champs. Aucune action requise de l\'utilisateur. Fonctionne indépendamment du captcha ci-dessus.';
$CAPTCHA['MODULES_SETTINGS_INFO'] = '<b>IMPORTANT&nbsp;:</b> Les modules individuels tels que <i>MiniForm</i>, <i>Guestbook</i>, etc. possèdent leurs propres paramètres concernant l&apos;utilisation du Captcha dans le formulaire du module. <br><b>Veuillez vérifier les paramètres des modules concernés</b>.';

// ── Widget customization ──────────────────────────────────────────────────────
$CAPTCHA['WIDGET_HEADING']     = 'Personnalisation du widget';
$CAPTCHA['AUTO_LABEL']         = 'Mode de démarrage';
$CAPTCHA['AUTO_OFF']           = 'Manuel (clic)';
$CAPTCHA['AUTO_ONLOAD']        = 'Automatique';
$CAPTCHA['AUTO_ONSUBMIT']      = 'À la soumission du formulaire';
$CAPTCHA['DELAY_LABEL']        = 'Délai';
$CAPTCHA['DELAY_HINT']         = 'ms de pause avant le démarrage du PoW — rend les attaques automatisées plus difficiles';
$CAPTCHA['HIDEFOOTER']         = 'Masquer le pied de page «&nbsp;Powered by ALTCHA&nbsp;»';
$CAPTCHA['HIDELOGO']           = 'Masquer le logo ALTCHA';
$CAPTCHA['COLOR_BRAND']        = 'Couleur d\'accentuation';
$CAPTCHA['COLOR_BRAND_HINT']   = 'Spinner &amp; bordure';
$CAPTCHA['COLOR_SUCCESS']      = 'Couleur de validation';
$CAPTCHA['COLOR_BASE']         = 'Arrière-plan du widget';
$CAPTCHA['COLOR_CHECKBOX']     = 'Arrière-plan de la case à cocher';
$CAPTCHA['COLOR_TEXT']         = 'Couleur du texte';
$CAPTCHA['BORDER_RADIUS']      = 'Arrondi des coins';
$CAPTCHA['COLOR_DEFAULT']      = 'Par défaut';
$CAPTCHA['CORNER_SQUARE']      = 'Carré';
$CAPTCHA['CORNER_LIGHT']       = 'Léger';
$CAPTCHA['CORNER_ROUND']       = 'Rond';
$CAPTCHA['PREVIEW']            = 'Aperçu';
$CAPTCHA['WIDGET_FOOTER_TEXT'] = 'Protégé par ALTCHA';

// ── No HTTPS fallback ────────────────────────────────────────────────────────
$CAPTCHA['NO_HTTPS_HEADING']       = 'Aucun réglage disponible — HTTPS requis';
$CAPTCHA['NO_HTTPS_INFO']          = 'ALTCHA repose sur une fonctionnalité du navigateur (Web Crypto) qui ne fonctionne que sur les sites HTTPS. Ce site est actuellement accessible uniquement en HTTP simple, ce qui empêcherait le widget de terminer sa vérification — il n&#39;y a donc rien à configurer ici tant qu&#39;un certificat SSL n&#39;est pas installé et que le site n&#39;est pas basculé en HTTPS.';
$CAPTCHA['NO_HTTPS_FALLBACK']      = 'En attendant, un simple captcha de calcul (par ex. « 3 + 5 = ? ») est utilisé automatiquement à la place, afin que les formulaires restent protégés.';
$CAPTCHA['VERIFICATION_INFO_RES']  = 'Veuillez résoudre le calcul pour confirmer que vous n&#39;êtes pas un robot.';
