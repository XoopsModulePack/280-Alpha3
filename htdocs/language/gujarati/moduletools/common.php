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

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD લાઇબ્રેરી સપોર્ટ: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD લાઇબ્રેરી આવૃત્તિ: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>બંધ</span> (થંબનેલ ઉપલબ્ધ નથી)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>ચાલુ</span> (થંબનેલ ઉપલબ્ધ છે)');
$define('_CO_MTOOLS_IMAGEINFO', 'સર્વરની સ્થિતિ');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'માન્ય મહત્તમ પોસ્ટ કદ (php.ini માં post_max_size ડિરેક્ટિવ): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'માન્ય મહત્તમ અપલોડ કદ (php.ini માં upload_max_filesize ડિરેક્ટિવ): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'મેમરી મર્યાદા (php.ini માં memory_limit ડિરેક્ટિવ): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>ડાઉનલોડ્સ મેટા આવૃત્તિ:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>બંધ</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ચાલુ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS રૂટ સુધીનો સર્વર પાથ: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'સર્વર અપલોડની સ્થિતિ: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>PHP ini ફાઇલમાંથી લીધેલી માહિતી:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'નોંધ. અપલોડ પાથમાં તમારા અપલોડ ફોલ્ડરનો સંપૂર્ણ સર્વર પાથ હોવો *જ જોઈએ*.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>છાપો</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF બનાવો</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'અપડેટ નિષ્ફળ - ફીલ્ડ \'%s\' નું નામ બદલી શકાયું નથી');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'અપડેટ નિષ્ફળ - નવા ફીલ્ડ ઉમેરી શકાયા નથી');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'અપડેટ નિષ્ફળ - ટેબલ \'%s\' નું નામ બદલી શકાયું નથી');
$define('_CO_MTOOLS_ERROR_COLUMN', 'ડેટાબેઝમાં કૉલમ બનાવી શકાઈ નથી : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'આ મોડ્યુલને XOOPS %s+ જરૂરી છે (%s ઇન્સ્ટોલ કરેલ છે)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'આ મોડ્યુલને PHP આવૃત્તિ %s+ જરૂરી છે (%s ઇન્સ્ટોલ કરેલ છે)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'ટૅગ મોડ્યુલમાંથી ટૅગ્સ દૂર કરી શકાયા નથી');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'અપલોડ ફોલ્ડર્સ કાઢી નાખવામાં આવ્યા છે');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '%s ડિરેક્ટરી કાઢી શકાઈ નથી');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s કાઢી શકાયું નથી');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'પ્લગઇન લોડ કરી શકાયું નથી');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'સંચાલન પર પાછા જાઓ: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'ઝાંખી');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'અસ્વીકરણ');
$define('_CO_MTOOLS_' . 'LICENSE', 'લાઇસન્સ');
$define('_CO_MTOOLS_' . 'SUPPORT', 'સપોર્ટ');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'પરીક્ષણ ડેટા બનાવો');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'રેકોર્ડની સંખ્યા');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'ભાષા');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'રેન્ડમ સીડ (વૈકલ્પિક)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'ઉમેરો');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'બદલો');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'આ ભાષા માટે કોઈ ટેક્સ્ટ જનરેટર નથી');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'અમાન્ય જનરેશન વિકલ્પો.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'અમાન્ય અથવા સમાપ્ત થયેલ ફોર્મ. ફોર્મ ફરીથી ખોલો.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'બદલવાથી આ ટેબલ્સની બધી હાલની પંક્તિઓ કાઢી નાખવામાં આવે છે.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'આ લખાણ પાછું ફેરવી શકાતું નથી.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'બદલવાની પુષ્ટિ કરો');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d પંક્તિઓ બનાવી, સીડ %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'કોઈ પંક્તિ બદલાઈ નથી. નમૂના અપલોડ %s માં કૉપિ કરી શકાયા નથી.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'પૂર્ણ થયેલા આ ફાઇલ લખાણને આયાત પહેલાંના તમારા બૅકઅપ સાથે તપાસો અને જરૂર હોય તો પુનઃસ્થાપિત કરો: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'ડેટા સેટ');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'પંક્તિઓ');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'નમૂના ડેટા આયાત કરો');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'ટેબલ્સને YAML માં નિકાસ કરો');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'નિકાસ મોડ્યુલના સાર્વજનિક ફોલ્ડરમાં સંગ્રહાય છે અને તેમાં ફક્ત નમૂના ડેટા હોવો જોઈએ.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'નિકાસ લેબલ (વૈકલ્પિક)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'આ ડેટા સેટ કાઢી નાખો');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'અમાન્ય અથવા સમાપ્ત થયેલ ફોર્મ. ફોર્મ ફરીથી ખોલો.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'ફક્ત સ્થાનિક નિકાસ જ કાઢી શકાય છે.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s અને તેના પોતાના અપલોડ કાઢી નાખવા છે?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s આયાત કરવું છે? આ મોડ્યુલનો હાલનો તમામ ડેટા કાઢી નાખે છે. MyISAM ફેરફારો પાછા ફેરવી શકાતા નથી.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'નમૂનો મોડ્યુલ આવૃત્તિ %s વાપરે છે. ઇન્સ્ટોલ કરેલી આવૃત્તિ %s છે.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'આ સેટમાં કોઈ અપલોડ નથી. સંદર્ભિત ફાઇલો ગુમ હોઈ શકે છે.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'પુષ્ટિ કરો');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'ડેટા સેટ દૂર કર્યો.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'ફરીથી કાઢવાનો પ્રયાસ કરો:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'નમૂના ડેટા આયાત કરો (હાલનો તમામ ડેટા કાઢી નાખશે)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'શું તમે ખરેખર નમૂના ડેટા આયાત કરવા માંગો છો? (તે હાલનો તમામ ડેટા કાઢી નાખશે)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'નમૂના ડેટા સફળતાપૂર્વક આયાત થયો');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'નમૂના ડેટાની પંક્તિઓ આયાત થઈ, પરંતુ આ ફોલ્ડર્સ કૉપિ કરી શકાયા નથી (ફાઇલો કૉપિ કરવા માટે વેબમાસ્ટર જરૂરી છે): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'ટેબલ્સને YAML માં નિકાસ કરો');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'ટેબલ્સ સફળતાપૂર્વક YAML માં નિકાસ થયા');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'નમૂના ડેટા સાફ કરો');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'નમૂના ડેટા સાફ કરવામાં આવ્યો છે');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'શું તમે ખરેખર નમૂના ડેટા સાફ કરવા માંગો છો? (તે હાલનો તમામ ડેટા કાઢી નાખશે)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'DB સ્કીમા YAML માં નિકાસ કરો');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'DB સ્કીમાની YAML માં નિકાસ સફળ રહી');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ભૂલ: DB સ્કીમાની YAML માં નિકાસ નિષ્ફળ');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'નમૂના બટન બતાવવું છે?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'જો હા, તો એડમિનને "નમૂના ડેટા ઉમેરો" બટન દેખાશે. પ્રથમ ઇન્સ્ટોલેશન માટે મૂળભૂત રીતે હા છે.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'આયાત બટનો છુપાવો');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'આયાત બટનો બતાવો');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'નમૂના ડેટાની આયાત નિષ્ફળ');

$define('_CO_MTOOLS_' . 'CONFIRM', 'પુષ્ટિ કરો');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>આઇટમ્સ કક્કાવાર જુઓ</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'અન્ય');
$define('_CO_MTOOLS_' . 'ALL', 'બધા');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'પ્રવેશ અધિકારો');
$define('_CO_MTOOLS_' . 'ACTION', 'ક્રિયા');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'સક્રિય અધિકારો');
$define('_CO_MTOOLS_' . 'BADMIN', 'બ્લોક સંચાલન');
$define('_CO_MTOOLS_' . 'BLKDESC', 'વર્ણન');
$define('_CO_MTOOLS_' . 'CBCENTER', 'કેન્દ્ર મધ્ય');
$define('_CO_MTOOLS_' . 'CBLEFT', 'કેન્દ્ર ડાબે');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'કેન્દ્ર જમણે');
$define('_CO_MTOOLS_' . 'SBLEFT', 'ડાબે');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'જમણે');
$define('_CO_MTOOLS_' . 'SIDE', 'ગોઠવણી');
$define('_CO_MTOOLS_' . 'TITLE', 'શીર્ષક');
$define('_CO_MTOOLS_' . 'VISIBLE', 'દૃશ્યમાન');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'આમાં દૃશ્યમાન');
$define('_CO_MTOOLS_' . 'WEIGHT', 'વજન');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'પરવાનગીઓ');
$define('_CO_MTOOLS_' . 'BLOCKS', 'બ્લોક્સ સંચાલન');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'બ્લોક્સ/જૂથ સંચાલન');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'મેનેજ કરો');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'નવો બ્લોક ઉમેરો');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'બ્લોક સંપાદિત કરો');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'બ્લોક ક્લોન કરો');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'એડમિન જૂથો');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'કેશ સમય');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'બ્લોક્સ સંચાલન');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'અપડેટ સફળ');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'ટેમ્પલેટ સંચાલન');
$define('_CO_MTOOLS_' . 'GENERATE', 'બનાવો');
$define('_CO_MTOOLS_' . 'FILENAME', 'ફાઇલનું નામ');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'માઇગ્રેટ');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'ફોલ્ડર "%s" અસ્તિત્વમાં છે');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'ફોલ્ડર "%s" અસ્તિત્વમાં નથી. CHMOD 777 સાથે જણાવેલ ફોલ્ડર બનાવો.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'ડેવલપમેન્ટ ટૂલ્સ બટન બતાવવું છે?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'જો હા, તો એડમિનને "માઇગ્રેટ" ટૅબ અને અન્ય ડેવલપમેન્ટ ટૂલ્સ દેખાશે.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'પ્રતિસાદ');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'ડેટાબેઝ હાલની સ્કીમા પર માઇગ્રેટ થયો.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'ચેતવણી! આ ફક્ત ડેવલપર્સ માટે છે. હાલના ડેટાબેઝમાંથી સ્કીમા ફાઇલ લખવાની પુષ્ટિ કરો.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'હાલની સ્કીમા ફાઇલ લખાઈ');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'નવી આવૃત્તિ: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>ઉપલબ્ધ</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>ઉપલબ્ધ નથી</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>પરવાનગી ( %d ) હોવી જોઈએ, પરંતુ ( %d ) છે</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'ફોલ્ડર બનાવો');
$define('_CO_MTOOLS_' . 'SETMPERM', 'પરવાનગી સેટ કરો');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'ડિરેક્ટરી બનાવવામાં આવી છે');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'ડિરેક્ટરી બનાવી શકાતી નથી');
$define('_CO_MTOOLS_' . 'PERMSET', 'પરવાનગી સેટ કરવામાં આવી છે');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'પરવાનગી સેટ કરી શકાતી નથી');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'ફાઇલ કૉપિ કરવામાં આવી છે');
$define('_CO_MTOOLS_FILENOTCOPIED', 'ફાઇલ કૉપિ કરી શકાતી નથી');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'બાહ્ય ઇમેજ કન્ફિગરેશન');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'ઇમેજ પ્રદર્શન પહોળાઈ');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'ઇમેજ માટે પ્રદર્શન પહોળાઈ');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'ઇમેજ પ્રદર્શન ઊંચાઈ');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'ઇમેજ માટે પ્રદર્શન ઊંચાઈ');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- બાહ્ય ઇમેજ કન્ફિગરેશન ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'ઇમેજ અપલોડ પાથ');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'ઇમેજ અપલોડ કરવા માટેનો પાથ');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'ઇમેજ ફાઇલનું કદ (બાઇટમાં)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','ઇમેજ ફાઇલનું મહત્તમ કદ (બાઇટમાં)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'મોડ્યુલના આંકડા');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'શ્રેણીઓ:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'આઇટમ્સ');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'અપ્રકાશિત');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'પ્રકાશિત');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'નકારેલ');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'સબમિટ કરેલ');

$define('_CO_MTOOLS_ERROR403', 'તમને આ પૃષ્ઠ જોવાની પરવાનગી નથી!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'લાંબા ટેક્સ્ટ ફીલ્ડને ટૂંકાવવા માટે અક્ષરોની સંખ્યા');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'લાંબા ટેક્સ્ટ ફીલ્ડને ટૂંકાવવા માટે અક્ષરોની મહત્તમ સંખ્યા સેટ કરો');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'શું તમે ખરેખર આ બ્લોક કાઢી નાખવા માંગો છો?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'ક્લોન');
$define('_CO_MTOOLS_CLONE_DSC', 'મોડ્યુલ ક્લોન કરવું ક્યારેય આટલું સરળ નહોતું! બસ તમને જોઈતું નામ લખો અને સબમિટ બટન દબાવો!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s ક્લોન કરો');
$define('_CO_MTOOLS_CLONE_NAME', 'નવા મોડ્યુલ માટે નામ પસંદ કરો');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'ખાસ અક્ષરો વાપરશો નહીં! <br>હાલના મોડ્યુલ ડિરેક્ટરી નામ અથવા ડેટાબેઝ ટેબલ નામ પસંદ કરશો નહીં!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ભૂલ: અમાન્ય મોડ્યુલ નામ, કૃપા કરીને બીજું અજમાવો!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ભૂલ: મોડ્યુલ નામ પહેલેથી લેવાયેલું છે, કૃપા કરીને બીજું અજમાવો!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'અભિનંદન! %s સફળતાપૂર્વક બનાવવામાં આવ્યું!<br>તમે ભાષા ફાઇલોમાં ફેરફાર કરવા માંગી શકો છો.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'ધ્યાન આપો, નવા મોડ્યુલનો લોગો બનાવી શકાયો નથી. કૃપા કરીને assets/images/logo_module.png જાતે બદલવાનું વિચારો!');
$define('_CO_MTOOLS_CLONE_FAIL', 'માફ કરશો, નવો ક્લોન બનાવવામાં નિષ્ફળ રહ્યા. કદાચ તમારે \'modules\' ફોલ્ડર પર અસ્થાયી રૂપે લખવાની પરવાનગી (CHMOD 777) સેટ કરીને ફરી પ્રયાસ કરવો પડે.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'JSON LD દ્વારા સ્કીમા માર્કઅપ બનાવો');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'સર્ચ એન્જિન તમારા વેબ પૃષ્ઠની સામગ્રી વધુ સારી રીતે સમજી શકે તે માટે તમારા મોડ્યુલમાં સ્ટ્રક્ચર્ડ ડેટા ઉમેરો');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'રિપોઝિટરી મળી નથી: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'પ્રકાશિત આવૃત્તિ મળી નથી: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'અપલોડ ફોલ્ડરનું નામ બદલી શકાયું નથી, કૃપા કરીને જાતે નામ બદલો');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'XOOPS માટે TCPDF /class/libraries/vendor/tecnickcom/tcpdf/ માં ઇન્સ્ટોલ કરેલ નથી <br> તે કેવી રીતે મેળવવું તે જાણવા કૃપા કરીને /docs/readme.txt વાંચો અથવા મદદ ટૅબ પર ક્લિક કરો!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'નિકાસ નિષ્ફળ રહી, અને કંઈ નિકાસ થયું નથી: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'ડેટાબેઝ સ્કીમાની નિકાસ ઉપલબ્ધ નથી.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'બ્લોક પરવાનગીઓ સાચવી શકાઈ નથી, અને અગાઉની પરવાનગીઓ પુનઃસ્થાપિત કરી શકાઈ નથી. બ્લોક પરવાનગીઓ તપાસો.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'બ્લોક પરવાનગીઓ સાચવી શકાઈ નથી; અગાઉની પરવાનગીઓ જાળવી રાખવામાં આવી.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'કમિટ થયેલા ટેબલ્સ: %s. પૂર્ણ થયેલા ફાઇલ લખાણ: %s. નિષ્ફળ ફોલ્ડર્સ ફરીથી કૉપિ કરવાનો પ્રયાસ કરો, અથવા આયાત પહેલાંના તમારા બૅકઅપમાંથી જણાવેલ ડેટા અને ફાઇલો પુનઃસ્થાપિત કરો. નવી બનેલી ફાઇલો દૂર કરો.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'મોડ્યુલમાં પરવાનગીની કોઈ નમૂના ફાઇલ નથી; તેની પરવાનગીઓ યથાવત રાખવામાં આવી.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'અમાન્ય પરવાનગી પંક્તિઓ છોડી દીધી: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'ટેબલ્સ ટ્રાન્ઝેક્શન વિના બદલાયા હતા, કારણ કે %s: નિષ્ફળતાને પાછી ફેરવી શકાઈ ન હોત.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'પરવાનગીની નમૂના ફાઇલમાં એક કરતાં વધુ મોડ્યુલની મંજૂરીઓ છે, તેથી તે છોડી દેવામાં આવી; મોડ્યુલની પરવાનગીઓ યથાવત રાખવામાં આવી.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '%s નો સંદર્ભ આપતી ફોરેન કી પૂરેપૂરી વાંચી શકાઈ નથી. પંક્તિઓ કાઢવાથી અન્ય ટેબલ્સ પર અસર થઈ છે કે નહીં તે તપાસો.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'પરવાનગીની નમૂના ફાઇલમાં કોઈ માન્ય મંજૂરી નથી, તેથી તે છોડી દેવામાં આવી; મોડ્યુલની પરવાનગીઓ યથાવત રાખવામાં આવી.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'કેટલીક બ્લોક પરવાનગીઓ સાચવાઈ અને અન્ય સાચવી શકાઈ નથી; તે બ્લોક્સની અગાઉની પરવાનગીઓ જળવાઈ રહી. બ્લોક પરવાનગીઓ તપાસો.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'બ્લોક કાઢી નાખ્યો, પરંતુ તેની પરવાનગીઓ દૂર કરી શકાઈ નથી. બ્લોક પરવાનગીઓ તપાસો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'સંદર્ભિત ફાઇલ %s ની નિકાસ વેબમાસ્ટરે કરવી પડશે.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s માંના ફાઇલ નામ અથવા એક્સટેન્શનની મંજૂરી નથી. નિકાસ પહેલાં સંદર્ભ સુધારો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', '%s પર ફાઇલ ગુમ છે. ત્યાં ફાઇલ મૂકો અથવા તેનો સંદર્ભ આપતો રેકોર્ડ કાઢી નાખો, પછી ફરીથી નિકાસ કરો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'ફાઇલ %s મોડ્યુલ અપલોડ ફોલ્ડરની બહાર દોરી જાય છે. તેને તે ફોલ્ડરની અંદર મૂકો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s માટેની ફાઇલ અથવા અપલોડ ફોલ્ડર એક લિંક છે. સામાન્ય ફાઇલ અને ફોલ્ડર વાપરો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s માટેનું નિકાસ ગંતવ્ય અસુરક્ષિત છે. નમૂના ડિરેક્ટરી અને તેની લિંક્સ તપાસો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '%s માટે નિકાસ ફોલ્ડર બનાવી શકાતું નથી. ડિરેક્ટરી પરવાનગીઓ અને ઉપલબ્ધ જગ્યા તપાસો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s વાંચી અથવા કૉપિ કરી શકાતી નથી. ફાઇલ પરવાનગીઓ અને ઉપલબ્ધ જગ્યા તપાસો.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'નિકાસ દરમિયાન %s નો ચેકસમ બદલાયો. ફાઇલ અપડેટ પૂર્ણ થાય ત્યાં સુધી રાહ જુઓ અને ફરી પ્રયાસ કરો.');
