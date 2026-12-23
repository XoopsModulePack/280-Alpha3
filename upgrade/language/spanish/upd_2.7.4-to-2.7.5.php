<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Se actualizó %s para que Apache 2.4 deniegue el acceso a él igual que lo hace Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'No se pudo escribir %s. Todavía usa la sintaxis de Apache 2.2, a la que Apache 2.4 responde con un error del servidor en lugar de denegar el acceso. Reemplácelo por xoops_data/.htaccess de esta versión.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'No se pudo eliminar el recurso obsoleto %s. Elimínelo manualmente o corrija los permisos de su directorio y vuelva a intentarlo.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'No se pudo inspeccionar %s. Compruebe los permisos de archivos y directorios y vuelva a intentarlo.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Archivar los archivos Bootstrap no utilizados de los temas');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Limpieza opcional para xBootstrap5 y xSwatch5. Elija esta opción solo si sus plantillas y páginas personalizadas ya no cargan Bootstrap desde las carpetas de su tema. Los archivos originales reconocidos se moverán a una carpeta de recuperación dentro de xoops_data. Pulse Continuar para mantenerlos en su lugar.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Carpeta de recuperación: %s. Para restaurar un archivo archivado, cópielo de nuevo a la ruta de tema correspondiente.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'No se pudo archivar %s de forma segura. Compruebe que xoops_data y el directorio del tema tengan permiso de escritura y admitan enlaces físicos en el mismo sistema de archivos.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'No se pudo completar la limpieza de %s. Revise la entrada conservada en %s antes de restaurarla manualmente.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'No se pudieron leer los índices de %1$s desde information_schema, por lo que no se pudo comprobar ni añadir el índice para eliminar los tokens de inicio de sesión caducados. Revise el registro de errores de la base de datos y que el usuario de la base de datos tenga privilegios sobre esa tabla, y vuelva a intentarlo; la actualización no puede finalizar hasta que pueda leer los índices, aunque añada usted mismo el índice (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'No se pudo añadir a %1$s el índice para eliminar los tokens de inicio de sesión caducados. Añádalo usted mismo y vuelva a intentarlo: %2$s');
