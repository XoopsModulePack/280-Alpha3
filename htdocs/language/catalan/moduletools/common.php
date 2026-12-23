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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Compatibilitat amb la biblioteca GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versió de la biblioteca GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Desactivada</span> (No hi ha miniatures disponibles)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Activada</span> (Miniatures disponibles)');
$define('_CO_MTOOLS_IMAGEINFO', 'Estat del servidor');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Mida màxima d\'enviament permesa (directiva post_max_size a php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Mida màxima de pujada permesa (directiva upload_max_filesize a php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Límit de memòria (directiva memory_limit a php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versió de les metadades de baixades:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DESACTIVAT</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ACTIVAT</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Camí al servidor fins a l\'arrel de XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Estat de les pujades al servidor: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informació extreta del fitxer ini de PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Nota. El camí de pujada *HA DE* contenir el camí complet al servidor de la vostra carpeta de pujada.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Imprimeix</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Crea un PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'L\'actualització ha fallat - no s\'ha pogut canviar el nom del camp \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'L\'actualització ha fallat - no s\'han pogut afegir els camps nous');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'L\'actualització ha fallat - no s\'ha pogut canviar el nom de la taula \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'No s\'ha pogut crear la columna a la base de dades : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Aquest mòdul requereix XOOPS %s+ (versió instal·lada: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Aquest mòdul requereix PHP versió %s+ (versió instal·lada: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'No s\'han pogut eliminar les etiquetes del mòdul Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'S\'han eliminat les carpetes de pujada');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'No s\'ha pogut eliminar el directori %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'No s\'ha pogut eliminar %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'No s\'ha pogut carregar el connector');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Torna a l\'administració de ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Visió general');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Exempció de responsabilitat');
$define('_CO_MTOOLS_' . 'LICENSE', 'Llicència');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Suport');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Genera dades de prova');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Nombre de registres');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Idioma');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Llavor (opcional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Afegeix');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Substitueix');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'no hi ha generador de text per a aquest idioma');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opcions de generació no vàlides.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulari no vàlid o caducat. Torneu a obrir el formulari.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'La substitució elimina totes les files existents d\'aquestes taules.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Aquestes escriptures no es poden desfer.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmeu la substitució');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'S\'han generat %d files amb la llavor %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'No s\'ha canviat cap fila. No s\'han pogut copiar els fitxers d\'exemple a %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Compareu aquestes escriptures de fitxers completades amb la còpia de seguretat anterior a la importació i restaureu-les si cal: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Conjunt de dades');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'files');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importa les dades d\'exemple');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exporta les taules a YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Les exportacions es desen en una carpeta pública del mòdul i només haurien de contenir dades d\'exemple.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etiqueta de l\'exportació (opcional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Elimina aquest conjunt de dades');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulari no vàlid o caducat. Torneu a obrir el formulari.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Només es pot eliminar una exportació local.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Voleu eliminar %s i els seus fitxers pujats?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Voleu importar %s? Això elimina TOTES les dades actuals del mòdul. Els canvis en MyISAM no es poden desfer.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'L\'exemple fa servir la versió %s del mòdul. La versió instal·lada és la %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Aquest conjunt no té fitxers pujats. Pot ser que faltin fitxers referenciats.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirma');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'S\'ha suprimit el conjunt de dades.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Torna a provar l\'eliminació de');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importa les dades d\'exemple (eliminarà TOTES les dades actuals)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Segur que voleu importar les dades d\'exemple? (S\'eliminaran TOTES les dades actuals)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Les dades d\'exemple s\'han importat correctament');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'S\'han importat les files de dades d\'exemple, però no s\'han pogut copiar aquestes carpetes (per copiar fitxers cal un webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exporta les taules a YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Les taules s\'han exportat a YAML correctament');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Buida les dades d\'exemple');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'S\'han buidat les dades d\'exemple');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Segur que voleu buidar les dades d\'exemple? (S\'eliminaran TOTES les dades actuals)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exporta l\'esquema de la BD a YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'L\'esquema de la BD s\'ha exportat a YAML correctament');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERROR: Ha fallat l\'exportació de l\'esquema de la BD a YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Voleu mostrar el botó de dades d\'exemple?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Si trieu Sí, l\'administrador veurà el botó "Afegeix dades d\'exemple". En la primera instal·lació, el valor per defecte és Sí.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Amaga els botons d\'importació');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Mostra els botons d\'importació');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Ha fallat la importació de les dades d\'exemple');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirma');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Explora els elements alfabèticament</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Altres');
$define('_CO_MTOOLS_' . 'ALL', 'Tots');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Drets d\'accés');
$define('_CO_MTOOLS_' . 'ACTION', 'Acció');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Drets actius');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administració de blocs');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descripció');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centre al mig');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centre esquerra');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centre dreta');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Esquerra');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Dreta');
$define('_CO_MTOOLS_' . 'SIDE', 'Alineació');
$define('_CO_MTOOLS_' . 'TITLE', 'Títol');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Visible');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Visible a');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Pes');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Permisos');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administració de blocs');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administració de blocs/grups');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gestiona');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Afegeix un bloc nou');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Edita un bloc');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clona un bloc');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grups d\'administradors');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Temps de memòria cau');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administració de blocs');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Actualització correcta');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gestió de plantilles');
$define('_CO_MTOOLS_' . 'GENERATE', 'Genera');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nom del fitxer');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migració');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'La carpeta "%s" existeix');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'La carpeta "%s" no existeix. Creeu la carpeta especificada amb CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Voleu mostrar el botó de les eines de desenvolupament?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Si trieu Sí, l\'administrador veurà la pestanya "Migració" i altres eines de desenvolupament.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Comentaris');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'La base de dades s\'ha migrat a l\'esquema actual.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Atenció! Això està pensat només per a desenvolupadors. Confirmeu l\'escriptura del fitxer d\'esquema a partir de la base de dades actual.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'S\'ha escrit el fitxer de l\'esquema actual');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Versió nova: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponible</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>No disponible</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Hauria de tenir el permís ( %d ), però té ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Crea la carpeta');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Estableix el permís');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'S\'ha creat el directori');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'No es pot crear el directori');
$define('_CO_MTOOLS_' . 'PERMSET', 'S\'ha establert el permís');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'No es pot establir el permís');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'S\'ha copiat el fitxer');
$define('_CO_MTOOLS_FILENOTCOPIED', 'No es pot copiar el fitxer');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuració d\'imatges EXTERNES');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Amplada de visualització de la imatge');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Amplada amb què es mostra la imatge');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Alçada de visualització de la imatge');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Alçada amb què es mostra la imatge');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuració d\'imatges EXTERNES ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Camí de pujada d\'imatges');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Camí on es pugen les imatges');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Mida del fitxer d\'imatge (en bytes)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','La mida màxima del fitxer d\'imatge (en bytes)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Estadístiques del mòdul');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categories:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elements');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'No publicats');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicats');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Rebutjats');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Pendents de revisió');

$define('_CO_MTOOLS_ERROR403', 'No teniu permís per veure aquesta pàgina!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Nombre de caràcters a què es trunca el camp de text llarg');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Definiu el nombre màxim de caràcters a què es trunquen els camps de text llarg');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Segur que voleu eliminar aquest bloc?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clona');
$define('_CO_MTOOLS_CLONE_DSC', 'Clonar un mòdul mai no havia estat tan fàcil! Només cal que escriviu el nom que vulgueu i premeu el botó d\'enviar!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clona %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Trieu un nom per al mòdul nou');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'No feu servir caràcters especials! <br>No trieu un nom de directori de mòdul o de taula de la base de dades que ja existeixi!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERROR: El nom del mòdul no és vàlid, proveu-ne un altre!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERROR: El nom del mòdul ja està en ús, proveu-ne un altre!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Enhorabona! %s s\'ha creat correctament!<br>Potser voldreu fer canvis als fitxers d\'idioma.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Atenció, no hem pogut crear el logotip del mòdul nou. Considereu modificar manualment assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Ho sentim, no hem pogut crear el clon nou. Potser cal que doneu temporalment permisos d\'escriptura (CHMOD 777) a la carpeta \'modules\' i ho torneu a provar.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Genera el marcatge Schema mitjançant JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Marqueu el vostre mòdul amb dades estructurades per ajudar els motors de cerca a entendre millor el contingut de la vostra pàgina web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'No s\'ha trobat el repositori: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'No s\'ha trobat la versió publicada: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'No s\'ha pogut canviar el nom de la carpeta de pujada, canvieu-lo manualment');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS no està instal·lat a /class/libraries/vendor/tecnickcom/tcpdf/ <br> Llegiu /docs/readme.txt o feu clic a la pestanya Ajuda per saber com obtenir-lo!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'L\'exportació ha fallat i no s\'ha exportat res: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'L\'exportació de l\'esquema de la base de dades no està disponible.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'No s\'han pogut desar els permisos del bloc ni restaurar els permisos anteriors. Comproveu els permisos del bloc.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'No s\'han pogut desar els permisos del bloc; s\'han conservat els permisos anteriors.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Taules confirmades: %s. Escriptures de fitxers completades: %s. Torneu a provar de copiar les carpetes que han fallat o restaureu les dades i els fitxers indicats a partir de la còpia de seguretat anterior a la importació. Elimineu els fitxers creats de nou.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'El mòdul no té cap fitxer d\'exemple de permisos; els seus permisos no s\'han modificat.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Files de permisos no vàlides omeses: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Les taules s\'han modificat sense cap transacció, perquè %s: una fallada no s\'hauria pogut desfer.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'El fitxer d\'exemple de permisos conté concessions de més d\'un mòdul, per això s\'ha omès; els permisos del mòdul no s\'han modificat.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'No s\'han pogut llegir completament les claus foranes que fan referència a %s. Comproveu si l\'eliminació de files ha afectat altres taules.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'El fitxer d\'exemple de permisos no conté cap concessió vàlida, per això s\'ha omès; els permisos del mòdul no s\'han modificat.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'S\'han desat alguns permisos de blocs i d\'altres no s\'han pogut desar; aquests blocs han conservat els permisos anteriors. Comproveu els permisos dels blocs.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'S\'ha eliminat el bloc, però no s\'han pogut suprimir els seus permisos. Comproveu els permisos del bloc.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Un webmaster ha d\'exportar el fitxer referenciat %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'El nom o l\'extensió del fitxer a %s no estan permesos. Corregiu la referència abans d\'exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Falta un fitxer a %s. Poseu-hi el fitxer o elimineu el registre que hi fa referència i torneu a exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'El fitxer %s apunta fora de la carpeta de pujada del mòdul. Poseu-lo dins d\'aquesta carpeta.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'El fitxer o la carpeta de pujada de %s és un enllaç. Feu servir un fitxer i una carpeta normals.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'La destinació de l\'exportació de %s no és segura. Comproveu el directori d\'exemples i els seus enllaços.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'No es pot crear la carpeta d\'exportació per a %s. Comproveu els permisos del directori i l\'espai disponible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'No es pot llegir ni copiar %s. Comproveu els permisos del fitxer i l\'espai disponible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'La suma de verificació de %s ha canviat durant l\'exportació. Espereu que acabin les actualitzacions dels fitxers i torneu-ho a provar.');
