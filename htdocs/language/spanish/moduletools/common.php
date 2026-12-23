<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Compatibilidad con la biblioteca GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versión de la biblioteca GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Desactivada</span> (no hay miniaturas disponibles)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Activada</span> (miniaturas disponibles)');
$define('_CO_MTOOLS_IMAGEINFO', 'Estado del servidor');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Tamaño máximo de POST permitido (directiva post_max_size en php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Tamaño máximo de subida permitido (directiva upload_max_filesize en php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Límite de memoria (directiva memory_limit en php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versión meta de Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DESACTIVADO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ACTIVADO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Ruta en el servidor hasta la raíz de XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Estado de las subidas al servidor: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Información tomada del archivo ini de PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Nota. La ruta de subida *DEBE* contener la ruta completa en el servidor de su carpeta de subidas.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Imprimir</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Crear PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Error en la actualización: no se pudo cambiar el nombre del campo \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Error en la actualización: no se pudieron añadir los campos nuevos');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Error en la actualización: no se pudo cambiar el nombre de la tabla \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'No se pudo crear la columna en la base de datos : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Este módulo requiere XOOPS %s+ (instalada: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Este módulo requiere PHP versión %s+ (instalada: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'No se pudieron quitar las etiquetas del módulo Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Se han eliminado las carpetas de subidas');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'No se pudo eliminar el directorio %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'No se pudo eliminar %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'No se pudo cargar el plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Volver a la administración de ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Resumen');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Descargo de responsabilidad');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licencia');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Soporte');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generar datos de prueba');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Número de registros');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Idioma');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Semilla (opcional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Añadir');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Reemplazar');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'no hay generador de texto para este idioma');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opciones de generación no válidas.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulario no válido o caducado. Abra el formulario de nuevo.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Reemplazar elimina todas las filas existentes en estas tablas.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Estas escrituras no se pueden deshacer.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmar reemplazo');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Se generaron %d filas con la semilla %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'No se modificó ninguna fila. No se pudieron copiar los archivos de ejemplo en %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Compare estas escrituras de archivos completadas con la copia de seguridad previa a la importación y restáurelas si es necesario: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Conjunto de datos');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'filas');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importar datos de ejemplo');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportar tablas a YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Las exportaciones se guardan en una carpeta pública del módulo y solo deben contener datos de ejemplo.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etiqueta de exportación (opcional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Eliminar este conjunto de datos');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulario no válido o caducado. Abra el formulario de nuevo.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Solo se puede eliminar una exportación local.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '¿Eliminar %s y sus archivos subidos?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '¿Importar %s? Esto elimina TODOS los datos actuales del módulo. Los cambios en MyISAM no se pueden deshacer.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'El ejemplo usa la versión %s del módulo. La versión instalada es la %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Este conjunto no tiene archivos subidos. Puede que falten los archivos referenciados.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirmar');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Conjunto de datos eliminado.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Reintentar la eliminación de');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importar datos de ejemplo (se eliminarán TODOS los datos actuales)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', '¿Seguro que desea importar los datos de ejemplo? (Se eliminarán TODOS los datos actuales)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Los datos de ejemplo se importaron correctamente');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Las filas de datos de ejemplo se importaron, pero no se pudieron copiar estas carpetas (para copiar archivos se necesita un webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportar tablas a YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Las tablas se exportaron a YAML correctamente');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Borrar datos de ejemplo');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Se han borrado los datos de ejemplo');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', '¿Seguro que desea borrar los datos de ejemplo? (Se eliminarán TODOS los datos actuales)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportar el esquema de la base de datos a YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'El esquema de la base de datos se exportó a YAML correctamente');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERROR: falló la exportación del esquema de la base de datos a YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', '¿Mostrar el botón de ejemplo?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Si elige Sí, el administrador verá el botón "Añadir datos de ejemplo". En la primera instalación el valor predeterminado es Sí.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ocultar los botones de importación');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Mostrar los botones de importación');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Falló la importación de los datos de ejemplo');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirmar');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Explorar los elementos alfabéticamente</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Otros');
$define('_CO_MTOOLS_' . 'ALL', 'Todos');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Derechos de acceso');
$define('_CO_MTOOLS_' . 'ACTION', 'Acción');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Derechos activos');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administración de bloques');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descripción');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centro en el medio');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centro a la izquierda');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centro a la derecha');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Izquierda');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Derecha');
$define('_CO_MTOOLS_' . 'SIDE', 'Alineación');
$define('_CO_MTOOLS_' . 'TITLE', 'Título');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Visible');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Visible en');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Peso');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Permisos');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administración de bloques');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administración de bloques y grupos');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gestionar');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Añadir un bloque nuevo');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Editar un bloque');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clonar un bloque');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grupos de administradores');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Tiempo de caché');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administración de bloques');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Actualización correcta');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gestión de plantillas');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generar');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nombre del archivo');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrar');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'La carpeta "%s" existe');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'La carpeta "%s" no existe. Cree la carpeta indicada con CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', '¿Mostrar el botón de herramientas de desarrollo?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Si elige Sí, el administrador verá la pestaña "Migrar" y otras herramientas de desarrollo.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Comentarios');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'La base de datos se ha migrado al esquema actual.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', '¡Atención! Esto está destinado solo a desarrolladores. Confirme la escritura del archivo de esquema a partir de la base de datos actual.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Se ha escrito el archivo del esquema actual');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nueva versión: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponible</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>No disponible</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Debería tener el permiso ( %d ), pero tiene ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Crear carpeta');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Establecer el permiso');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Se ha creado el directorio');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'No se puede crear el directorio');
$define('_CO_MTOOLS_' . 'PERMSET', 'Se ha establecido el permiso');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'No se puede establecer el permiso');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'El archivo se ha copiado');
$define('_CO_MTOOLS_FILENOTCOPIED', 'No se puede copiar el archivo');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuración de imágenes EXTERNAS');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Ancho de visualización de la imagen');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Ancho con el que se muestra la imagen');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Alto de visualización de la imagen');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Alto con el que se muestra la imagen');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuración de imágenes EXTERNAS ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Ruta de subida de imágenes');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Ruta para subir imágenes');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Tamaño del archivo de imagen (en bytes)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Tamaño máximo del archivo de imagen (en bytes)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Estadísticas del módulo');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorías:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elementos');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'No publicados');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicados');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Rechazados');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Pendientes de revisión');

$define('_CO_MTOOLS_ERROR403', '¡No tiene permiso para ver esta página!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Número de caracteres al que se recorta el campo de texto largo');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Establezca el número máximo de caracteres al que se recortan los campos de texto largo');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', '¿Seguro que desea eliminar este bloque?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clonar');
$define('_CO_MTOOLS_CLONE_DSC', '¡Clonar un módulo nunca ha sido tan fácil! Solo escriba el nombre que desea darle y pulse el botón de envío.');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clonar %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Elija un nombre para el módulo nuevo');
$define('_CO_MTOOLS_CLONE_NAME_DSC', '¡No use caracteres especiales! <br>¡No elija un nombre de directorio de módulo ni un nombre de tabla de la base de datos que ya existan!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERROR: nombre de módulo no válido, pruebe con otro.');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERROR: el nombre de módulo ya está en uso, pruebe con otro.');
$define('_CO_MTOOLS_CLONE_CONGRAT', '¡Enhorabuena! ¡%s se creó correctamente!<br>Quizá quiera hacer cambios en los archivos de idioma.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Atención: no se pudo crear el logotipo del módulo nuevo. ¡Considere modificar assets/images/logo_module.png manualmente!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Lo sentimos, no se pudo crear el clon nuevo. Quizá deba dar temporalmente permisos de escritura (CHMOD 777) a la carpeta \'modules\' e intentarlo de nuevo.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generar marcado Schema mediante JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Marque su módulo con datos estructurados para ayudar a los buscadores a entender mejor el contenido de su página web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'No se encontró el repositorio: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'No se encontró la versión publicada: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'No se pudo cambiar el nombre de la carpeta de subidas, cámbielo manualmente');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF para XOOPS no está instalado en /class/libraries/vendor/tecnickcom/tcpdf/ <br> Lea /docs/readme.txt o haga clic en la pestaña Ayuda para saber cómo obtenerlo.');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'La exportación falló y no se exportó nada: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'La exportación del esquema de la base de datos no está disponible.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'No se pudieron guardar los permisos del bloque ni restaurar los permisos anteriores. Compruebe los permisos del bloque.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'No se pudieron guardar los permisos del bloque; se conservaron los permisos anteriores.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Tablas confirmadas: %s. Escrituras de archivos completadas: %s. Vuelva a intentar copiar las carpetas que fallaron, o restaure los datos y archivos indicados desde la copia de seguridad previa a la importación. Elimine los archivos recién creados.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'El módulo no tiene un archivo de ejemplo de permisos; sus permisos no se modificaron.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Filas de permisos no válidas omitidas: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Las tablas se modificaron sin transacción, porque %s: un fallo no se habría podido deshacer.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'El archivo de ejemplo de permisos contiene concesiones de más de un módulo, por lo que se omitió; los permisos del módulo no se modificaron.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'No se pudieron leer por completo las claves foráneas que hacen referencia a %s. Compruebe si la eliminación de filas afectó a otras tablas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'El archivo de ejemplo de permisos no contiene ninguna concesión válida, por lo que se omitió; los permisos del módulo no se modificaron.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Algunos permisos de bloques se guardaron y otros no se pudieron guardar; esos bloques conservaron sus permisos anteriores. Compruebe los permisos de los bloques.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'El bloque se eliminó, pero no se pudieron quitar sus permisos. Compruebe los permisos del bloque.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Un webmaster debe exportar el archivo referenciado %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'El nombre o la extensión del archivo en %s no está permitido. Corrija la referencia antes de exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Falta el archivo en %s. Coloque el archivo allí o elimine el registro que hace referencia a él y vuelva a exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'El archivo %s apunta fuera de la carpeta de subidas del módulo. Colóquelo dentro de esa carpeta.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'El archivo o la carpeta de subidas de %s es un enlace. Use un archivo y una carpeta normales.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'El destino de exportación de %s no es seguro. Compruebe el directorio de ejemplos y sus enlaces.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'No se puede crear la carpeta de exportación para %s. Compruebe los permisos del directorio y el espacio disponible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'No se puede leer ni copiar %s. Compruebe los permisos del archivo y el espacio disponible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'La suma de comprobación de %s cambió durante la exportación. Espere a que terminen las actualizaciones del archivo e inténtelo de nuevo.');
