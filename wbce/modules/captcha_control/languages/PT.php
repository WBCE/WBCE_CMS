<?php
/**
 * captcha_control — PT.php
 *
 * @copyright WBCE Project (2015-)
 * @license   GNU GPL2 (or any later version)
 */

$module_name        = 'Captcha &amp; Proteção anti-spam';
$module_description = 'Ferramenta de administração para configurar o captcha ALTCHA';

// ── General ──────────────────────────────────────────────────────────────────
$CAPTCHA['HEADING']            = 'Captcha &amp; Proteção anti-spam';
$CAPTCHA['HOWTO']              = 'Configure o captcha ALTCHA proof-of-work e o filtro anti-spam Honeypot. Ambos protegem formulários em todo o site sem qualquer atrito para o utilizador.';
$CAPTCHA['CAPTCHA_TYPE']       = 'Tipo de captcha';
$CAPTCHA['CAPTCHA_EXP']        = 'ALTCHA é um captcha proof-of-work auto-hospedado e respeitador da privacidade. Não requer serviços de terceiros.';
$CAPTCHA['USE_SIGNUP_CAPTCHA'] = 'Ativar captcha para registos';

// ── Advanced Spam Protection ──────────────────────────────────────────────────
$CAPTCHA['ASP_LABEL']             = 'Proteção avançada anti-spam (Honeypot)';
$CAPTCHA['ASP_DESCRIPTION']       = 'Um campo oculto deteta bots que preenchem automaticamente todos os campos de entrada. Não requer ação do utilizador. Funciona independentemente do captcha acima.';
$CAPTCHA['MODULES_SETTINGS_INFO'] = '<b>IMPORTANTE:</b> Módulos individuais como <i>MiniForm</i>, <i>Guestbook</i>, etc. têm suas próprias configurações para o uso do Captcha no formulário do módulo. <br><b>Verifique as configurações dos respectivos módulos</b>.';

// ── Widget customization ──────────────────────────────────────────────────────
$CAPTCHA['WIDGET_HEADING']     = 'Personalização do widget';
$CAPTCHA['AUTO_LABEL']         = 'Modo de início';
$CAPTCHA['AUTO_OFF']           = 'Manual (clique)';
$CAPTCHA['AUTO_ONLOAD']        = 'Automático';
$CAPTCHA['AUTO_ONSUBMIT']      = 'Ao enviar o formulário';
$CAPTCHA['DELAY_LABEL']        = 'Atraso';
$CAPTCHA['DELAY_HINT']         = 'ms de pausa antes do PoW iniciar — dificulta ataques automatizados';
$CAPTCHA['HIDEFOOTER']         = 'Ocultar rodapé "Powered by ALTCHA"';
$CAPTCHA['HIDELOGO']           = 'Ocultar logótipo ALTCHA';
$CAPTCHA['COLOR_BRAND']        = 'Cor de destaque';
$CAPTCHA['COLOR_BRAND_HINT']   = 'Spinner &amp; borda';
$CAPTCHA['COLOR_SUCCESS']      = 'Cor de validação';
$CAPTCHA['COLOR_BASE']         = 'Fundo do widget';
$CAPTCHA['COLOR_CHECKBOX']     = 'Fundo da caixa de verificação';
$CAPTCHA['COLOR_TEXT']         = 'Cor do texto';
$CAPTCHA['BORDER_RADIUS']      = 'Raio dos cantos';
$CAPTCHA['COLOR_DEFAULT']      = 'Padrão';
$CAPTCHA['CORNER_SQUARE']      = 'Quadrado';
$CAPTCHA['CORNER_LIGHT']       = 'Leve';
$CAPTCHA['CORNER_ROUND']       = 'Redondo';
$CAPTCHA['PREVIEW']            = 'Pré-visualização';
$CAPTCHA['WIDGET_FOOTER_TEXT'] = 'Protegido por ALTCHA';

// ── No HTTPS fallback ────────────────────────────────────────────────────────
$CAPTCHA['NO_HTTPS_HEADING']       = 'Nenhuma configuração disponível — HTTPS necessário';
$CAPTCHA['NO_HTTPS_INFO']          = 'O ALTCHA depende de um recurso do navegador (Web Crypto) que só funciona em sites HTTPS. Este site está atualmente acessível apenas por HTTP simples, o que impediria o widget de concluir a sua verificação — por isso não há nada a configurar aqui até que um certificado SSL seja instalado e o site seja alterado para HTTPS.';
$CAPTCHA['NO_HTTPS_FALLBACK']      = 'Enquanto isso, um simples captcha de cálculo (por ex. "3 + 5 = ?") é usado automaticamente, para que os formulários permaneçam protegidos.';
$CAPTCHA['VERIFICATION_INFO_RES']  = 'Por favor, resolva o cálculo para confirmar que você não é um robô.';
