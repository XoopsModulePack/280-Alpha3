<?php
/**
 * Two-factor management strings.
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

define('_US_2FAM_TITLE', 'Autenticación de dos factores');
define('_US_2FAM_PASSWORD', 'Tu contraseña actual');
define('_US_2FAM_ENABLE', 'Configurar una aplicación de autenticación');
define('_US_2FAM_CONFIRM', 'Confirmar aplicación de autenticación');
define('_US_2FAM_CHOOSE', 'Elige cómo quieres recibir tu segundo paso: una aplicación de autenticación o un código por correo electrónico.');
define('_US_2FAM_ENABLE_EMAIL', 'Usar códigos por correo electrónico');
define('_US_2FAM_EMAIL_HELP', 'Códigos por correo electrónico: se envía un código de seis dígitos a %s cada vez que inicias sesión. Menos seguro que una aplicación de autenticación, porque cualquiera que pueda leer tu correo puede superar este paso.');
define('_US_2FAM_EMAIL_STEP', 'Hemos enviado un código de seis dígitos a %s. Introdúcelo a continuación para confirmar. Es válido durante diez minutos.');
define('_US_2FAM_CONFIRM_EMAIL', 'Confirmar códigos por correo electrónico');
define('_US_2FAM_CODE_HELP_EMAIL', 'El código de seis dígitos del correo electrónico que acabamos de enviarte.');
define('_US_2FAM_ENABLED_EMAIL', 'Los códigos por correo electrónico están habilitados. Para hacer un cambio, introduce tu contraseña actual y el código que te enviamos por correo, o un código de recuperación. Usa el botón de abajo para solicitar un código.');
define('_US_2FAM_SEND', 'Enviarme un código');
define('_US_2FAM_MANUAL', 'Clave de configuración manual');
define('_US_2FAM_SCAN', 'Código QR para tu aplicación de autenticación');
define('_US_2FAM_STEP_APP', 'Necesitas una aplicación de autenticación: cualquier app o gestor de contraseñas que genere códigos de un solo uso basados en el tiempo (TOTP) funcionará, en tu teléfono u ordenador. Si aún no tienes una, instala primero la que prefieras (por ejemplo, Google Authenticator, Microsoft Authenticator, Aegis o FreeOTP).');
define('_US_2FAM_STEP_ADD', 'En la aplicación, añade una cuenta: escanea este código QR, o elige la entrada manual e introduce la clave de configuración que se muestra debajo.');
define('_US_2FAM_STEP_CODE', 'La aplicación ahora muestra un código de seis dígitos que cambia cada 30 segundos. Escribe el código que se muestra en este momento en el campo de abajo y confirma.');
define('_US_2FAM_CODE_HELP', 'El código de seis dígitos que muestra tu aplicación de autenticación en este momento.');
define('_US_2FAM_HTTP', 'Esta conexión usa HTTP sin cifrar. Tu contraseña, sesión, clave de configuración y códigos de recuperación pueden ser interceptados. Usa HTTPS siempre que sea posible.');
define('_US_2FAM_CODES', 'Guarda estos códigos de recuperación ahora');
define('_US_2FAM_CODES_HELP', 'Cada código funciona una sola vez. Estos códigos no se volverán a mostrar. Guárdalos en un lugar seguro, separado de esta cuenta.');
define('_US_2FAM_DISABLE', 'Desactivar la autenticación de dos factores');
define('_US_2FAM_REGENERATE', 'Reemplazar códigos de recuperación');
define('_US_2FAM_ENABLED', 'Hay una aplicación de autenticación configurada. Introduce tu contraseña actual y un código de autenticación o de recuperación para hacer un cambio.');
define('_US_2FAM_DISABLED', 'La autenticación de dos factores está desactivada.');
define('_US_2FAM_PAUSED', 'El sitio ha pausado las verificaciones de dos factores. Tu factor se conserva, y la opción de recordar la sesión sigue sin estar disponible para las cuentas habilitadas.');
define('_US_2FAM_UNAVAILABLE', 'La configuración o gestión de la autenticación de dos factores no está disponible. Contacta con el administrador del sitio.');
define('_US_2FAM_STARTAGAIN', 'La configuración caducó o la cuenta cambió. Introduce tu contraseña para volver a empezar la configuración.');
define('_US_2FAM_BADPASSWORD', 'Tu contraseña actual no fue aceptada.');
define('_US_2FAM_RESET', 'Restablecer la autenticación de dos factores de este usuario');
define('_US_2FAM_STATUS_NONE', 'No configurada');
define('_US_2FAM_STATUS_TOTP', 'Aplicación de autenticación configurada');
define('_US_2FAM_STATUS_EMAIL', 'Códigos por correo electrónico configurados');
define('_US_2FAM_STATUS_UNAVAILABLE', 'Estado no disponible');
define('_US_2FAM_RESET_HELP', 'Esto desactiva el segundo factor del usuario, sea cual sea el método configurado, y revoca sus códigos de recuperación y cookies de sesión recordada. Las sesiones ya iniciadas permanecen activas. Introduce tu propia contraseña de administrador para confirmar.');
define('_US_2FAM_RESET_DONE', 'Se restableció la autenticación de dos factores del usuario.');
define('_US_2FAM_BACK', 'Volver a la cuenta');
define('_US_2FAM_DONE', 'La autenticación de dos factores está activada.');
define('_US_2FAM_REPLACED', 'Los códigos de recuperación anteriores han sido revocados.');
define('_US_2FAM_NOTICE_SUBJECT', '%s: se modificó la autenticación de dos factores');
define('_US_2FAM_NOTICE_BODY', 'La autenticación de dos factores o los códigos de recuperación de tu cuenta en %s se modificaron desde %s. Si no fuiste tú, contacta con el administrador del sitio.');
define('_US_2FAM_RESET_SUBJECT', '%s: un administrador restableció tu autenticación de dos factores');
define('_US_2FAM_RESET_BODY', 'Un administrador desactivó tu segundo factor y revocó sus códigos de recuperación en %s desde %s. Las sesiones ya iniciadas permanecen activas. Inicia sesión y configura de nuevo la autenticación de dos factores. Contacta con el administrador del sitio si esto fue inesperado.');
