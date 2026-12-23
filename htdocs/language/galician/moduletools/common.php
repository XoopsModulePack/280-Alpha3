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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Compatibilidade coa biblioteca GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versión da biblioteca GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Desactivada</span> (Non hai miniaturas dispoñibles)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Activada</span> (Miniaturas dispoñibles)');
$define('_CO_MTOOLS_IMAGEINFO', 'Estado do servidor');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Tamaño máximo de POST permitido (directiva post_max_size en php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Tamaño máximo de subida permitido (directiva upload_max_filesize en php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Límite de memoria (directiva memory_limit en php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versión dos metadatos de Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DESACTIVADO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ACTIVADO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Ruta do servidor ata a raíz de XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Estado das subidas ao servidor: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Información tomada do ficheiro ini de PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Nota. A ruta de subida *DEBE* conter a ruta completa no servidor do seu cartafol de subidas.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Imprimir</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Crear PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Fallou a actualización: non se puido renomear o campo \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Fallou a actualización: non se puideron engadir os novos campos');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Fallou a actualización: non se puido renomear a táboa \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Non se puido crear a columna na base de datos: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Este módulo require XOOPS %s+ (%s instalado)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Este módulo require a versión de PHP %s+ (%s instalada)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Non se puideron eliminar as etiquetas do módulo Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Elimináronse os cartafoles de subidas');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Non se puido eliminar o directorio %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Non se puido eliminar %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Non se puido cargar o complemento');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Volver á administración de ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Visión xeral');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Exención de responsabilidade');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licenza');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Soporte');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Xerar datos de proba');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Número de rexistros');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Idioma');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Semente (opcional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Engadir');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Substituír');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'non hai xerador de texto para este idioma');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opcións de xeración non válidas.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulario non válido ou caducado. Abra o formulario de novo.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Substituír elimina todas as filas existentes nestas táboas.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Estas escrituras non se poden desfacer.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmar a substitución');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Xeráronse %d filas coa semente %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Non se modificou ningunha fila. Non se puideron copiar os ficheiros de exemplo a %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Comprobe estas escrituras de ficheiros completadas coa súa copia de seguranza anterior á importación e restáureas se é necesario: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Conxunto de datos');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'filas');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importar datos de exemplo');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportar táboas a YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'As exportacións gárdanse nun cartafol público do módulo e deberían conter só datos de exemplo.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etiqueta da exportación (opcional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Eliminar este conxunto de datos');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulario non válido ou caducado. Abra o formulario de novo.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Só se pode eliminar unha exportación local.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Eliminar %s e os seus ficheiros subidos?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importar %s? Isto elimina TODOS os datos actuais do módulo. Os cambios en MyISAM non se poden desfacer.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'O exemplo usa a versión %s do módulo. A versión instalada é a %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Este conxunto non ten ficheiros subidos. Poden faltar ficheiros aos que se fai referencia.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirmar');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Eliminouse o conxunto de datos.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Tentar de novo a eliminación de');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importar datos de exemplo (eliminará TODOS os datos actuais)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Está seguro de que quere importar os datos de exemplo? (Eliminaranse TODOS os datos actuais)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Os datos de exemplo importáronse correctamente');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Importáronse as filas dos datos de exemplo, pero non se puideron copiar estes cartafoles (copiar ficheiros require un webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportar táboas a YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'As táboas exportáronse a YAML correctamente');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Borrar datos de exemplo');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Borráronse os datos de exemplo');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Está seguro de que quere borrar os datos de exemplo? (Eliminaranse TODOS os datos actuais)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportar o esquema da base de datos a YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'O esquema da base de datos exportouse a YAML correctamente');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERRO: fallou a exportación do esquema da base de datos a YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Mostrar o botón de exemplos?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Se é si, o botón "Engadir datos de exemplo" estará visible para o administrador. Na primeira instalación o valor predeterminado é Si.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ocultar os botóns de importación');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Mostrar os botóns de importación');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Fallou a importación dos datos de exemplo');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirmar');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Explorar os elementos por orde alfabética</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Outro');
$define('_CO_MTOOLS_' . 'ALL', 'Todo');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Dereitos de acceso');
$define('_CO_MTOOLS_' . 'ACTION', 'Acción');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Dereitos activos');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administración de bloques');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descrición');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centro medio');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centro esquerda');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centro dereita');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Esquerda');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Dereita');
$define('_CO_MTOOLS_' . 'SIDE', 'Aliñamento');
$define('_CO_MTOOLS_' . 'TITLE', 'Título');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Visible');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Visible en');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Peso');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Permisos');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administración de bloques');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administración de bloques e grupos');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Xestionar');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Engadir un novo bloque');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Editar un bloque');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clonar un bloque');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grupos de administración');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Tempo de caché');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administración de bloques');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Actualización correcta');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Xestión de modelos');
$define('_CO_MTOOLS_' . 'GENERATE', 'Xerar');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nome do ficheiro');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrar');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'O cartafol "%s" existe');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'O cartafol "%s" non existe. Cree o cartafol indicado con CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Mostrar o botón de ferramentas de desenvolvemento?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Se é si, a lapela "Migrar" e outras ferramentas de desenvolvemento estarán visibles para o administrador.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Comentarios');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'A base de datos migrouse ao esquema actual.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Aviso! Isto está destinado só a desenvolvedores. Confirme a escritura do ficheiro de esquema a partir da base de datos actual.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Escribiuse o ficheiro do esquema actual');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nova versión: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Dispoñible</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Non dispoñible</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Debería ter o permiso ( %d ), pero ten ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Crear cartafol');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Establecer o permiso');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Creouse o directorio');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Non se pode crear o directorio');
$define('_CO_MTOOLS_' . 'PERMSET', 'Estableceuse o permiso');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Non se pode establecer o permiso');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Copiouse o ficheiro');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Non se pode copiar o ficheiro');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuración de imaxes EXTERNAS');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Largura de visualización da imaxe');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Largura coa que se mostra a imaxe');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Altura de visualización da imaxe');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Altura coa que se mostra a imaxe');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuración de imaxes EXTERNAS ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Ruta de subida de imaxes');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Ruta para subir imaxes');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Tamaño do ficheiro de imaxe (en bytes)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Tamaño máximo do ficheiro de imaxe (en bytes)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Estatísticas do módulo');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorías:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elementos');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Non publicados');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicados');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Rexeitados');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Enviados');

$define('_CO_MTOOLS_ERROR403', 'Non ten permiso para ver esta páxina!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Número de caracteres ao que truncar o campo de texto longo');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Estableza o número máximo de caracteres ao que truncar os campos de texto longo');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Está seguro de que quere eliminar este bloque?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clonar');
$define('_CO_MTOOLS_CLONE_DSC', 'Clonar un módulo nunca foi tan doado! Só ten que escribir o nome que queira darlle e premer o botón de enviar!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clonar %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Escolla un nome para o novo módulo');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Non use caracteres especiais! <br>Non escolla un nome de directorio de módulo nin un nome de táboa da base de datos que xa existan!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERRO: nome de módulo non válido, probe con outro!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERRO: ese nome de módulo xa está en uso, probe con outro!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Parabéns! %s creouse correctamente!<br>Quizais queira facer cambios nos ficheiros de idioma.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Atención, non se puido crear o logotipo do novo módulo. Considere modificar assets/images/logo_module.png manualmente!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Sentímolo, non se puido crear o novo clon. Quizais necesite conceder temporalmente permisos de escritura (CHMOD 777) ao cartafol \'modules\' e tentalo de novo.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Xerar o marcado Schema mediante JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Marque o seu módulo con datos estruturados para axudar os buscadores a comprender mellor o contido da súa páxina web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Non se atopou o repositorio: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Non se atopou a versión publicada: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Non se puido renomear o cartafol de subidas, renoméeo manualmente');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS non está instalado en /class/libraries/vendor/tecnickcom/tcpdf/ <br> Lea /docs/readme.txt ou prema na lapela Axuda para saber como obtelo!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Fallou a exportación e non se exportou nada: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'A exportación do esquema da base de datos non está dispoñible.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Non se puideron gardar os permisos do bloque nin restaurar os permisos anteriores. Comprobe os permisos do bloque.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Non se puideron gardar os permisos do bloque; conserváronse os permisos anteriores.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Táboas confirmadas: %s. Escrituras de ficheiros completadas: %s. Tente copiar de novo os cartafoles que fallaron ou restaure os datos e ficheiros indicados desde a súa copia de seguranza anterior á importación. Elimine os ficheiros creados de novo.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'O módulo non ten ningún ficheiro de exemplo de permisos; os seus permisos quedaron sen cambios.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Filas de permisos non válidas omitidas: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'As táboas modificáronse sen unha transacción, porque %s: un fallo non se podería ter desfeito.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'O ficheiro de exemplo de permisos contén concesións de máis dun módulo, polo que se omitiu; os permisos do módulo quedaron sen cambios.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Non se puideron ler por completo as chaves alleas que fan referencia a %s. Comprobe se a eliminación de filas afectou a outras táboas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'O ficheiro de exemplo de permisos non contén ningunha concesión válida, polo que se omitiu; os permisos do módulo quedaron sen cambios.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Gardáronse algúns permisos de bloques e outros non se puideron gardar; eses bloques conservaron os permisos anteriores. Comprobe os permisos dos bloques.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Eliminouse o bloque, pero non se puideron retirar os seus permisos. Comprobe os permisos dos bloques.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Un webmaster debe exportar o ficheiro referenciado %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'O nome ou a extensión do ficheiro en %s non está permitido. Corrixa a referencia antes de exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Falta o ficheiro en %s. Poña o ficheiro alí ou elimine o rexistro que fai referencia a el e despois exporte de novo.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'O ficheiro %s apunta fóra do cartafol de subidas do módulo. Póñao dentro dese cartafol.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'O ficheiro ou o cartafol de subidas de %s é unha ligazón. Use un ficheiro e un cartafol normais.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'O destino da exportación de %s non é seguro. Comprobe o directorio de exemplos e as súas ligazóns.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Non se pode crear o cartafol de exportación para %s. Comprobe os permisos do directorio e o espazo dispoñible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Non se pode ler nin copiar %s. Comprobe os permisos do ficheiro e o espazo dispoñible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'A suma de comprobación de %s cambiou durante a exportación. Agarde a que rematen as actualizacións de ficheiros e ténteo de novo.');
