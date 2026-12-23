<?php
/**
 * Second-factor challenge strings.
 *
 * A file of their own, apart from user.php: xoops_loadLanguage() falls back
 * to English for a missing file but never fills gaps in a present one, so
 * a language pack that predates the challenge renders it in English rather
 * than failing on an undefined constant.
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             core
 * @since               2.7.4
 */

// XOOPS 2.7.4: two-factor challenge
define('_US_2FA_TITLE', 'Segundo paso');
define('_US_2FA_PROMPT', 'Introduce el código de tu aplicación de autenticación');
define('_US_2FA_CODE', 'Código de autenticación');
define('_US_2FA_PROMPT_EMAIL', 'Hemos enviado un código de seis dígitos a %s. Introdúcelo a continuación.');
define('_US_2FA_CODE_EMAIL', 'Código recibido por correo electrónico');
define('_US_2FA_SEND', 'Enviar un nuevo código');
define('_US_2FA_SENT', 'Se ha enviado un nuevo código a %s. Es válido durante diez minutos.');
define('_US_2FA_SEND_WAIT', 'Se envió un código hace menos de un minuto. Revisa tu bandeja de entrada y la carpeta de spam antes de solicitar otro.');
define('_US_2FA_SEND_FAILED', 'El código no se pudo enviar en este momento. Inténtalo de nuevo en un momento, o usa un código de recuperación.');
define('_US_2FA_EMAIL_SUBJECT', '%s: tu código de inicio de sesión');
define('_US_2FA_EMAIL_BODY', 'Tu código de inicio de sesión para %s es:

%s

Es válido durante %d minutos y funciona una sola vez. Si no lo solicitaste, ignora este mensaje y considera cambiar tu contraseña.');
define('_US_2FA_RECOVERY', 'Usar un código de recuperación en su lugar');
define('_US_2FA_RECOVERY_HINT', 'Cada código de recuperación funciona una sola vez. Al usarlo se te envía un correo electrónico.');
define('_US_2FA_SUBMIT', 'Continuar');
define('_US_2FA_STARTAGAIN', 'Este inicio de sesión ha caducado o se interrumpió. Vuelve a empezar.');
define('_US_2FA_BACKTOLOGIN', 'Volver al formulario de inicio de sesión');
define('_US_2FA_BADCODE', 'Ese código no fue aceptado.');
define('_US_2FA_LOCKED', 'Demasiados intentos. El segundo paso está bloqueado durante quince minutos; un código de recuperación sigue funcionando.');
define('_US_2FA_UNAVAILABLE', 'El segundo paso no está disponible en este momento. Un código de recuperación sigue funcionando, o contacta con el administrador del sitio.');
define('_US_2FA_REQUIRED', 'Esta cuenta tiene activada la autenticación de dos factores. Inicia sesión a través de la página de inicio de sesión del sitio.');
define('_US_2FA_HTTP_LOGIN', 'Esta ventana emergente no puede completar un inicio de sesión de dos factores por HTTP porque tu contraseña se enviaría sin cifrar. Usa el inicio de sesión del sitio en su lugar, o pide al administrador que active HTTPS para el sitio.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: segundo paso bloqueado');
define('_US_2FA_LOCKED_MAIL_BODY', 'Se introdujeron cinco códigos incorrectos del segundo paso para tu cuenta en %s desde %s. El segundo paso está bloqueado durante quince minutos. Si no fuiste tú, cambia tu contraseña.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: se usó un código de recuperación');
define('_US_2FA_RECOVERY_MAIL_BODY', 'Se usó un código de recuperación para iniciar sesión en tu cuenta en %s desde %s. Ese código ya no funciona. Si no fuiste tú, cambia tu contraseña y restablece tus códigos de recuperación.');
