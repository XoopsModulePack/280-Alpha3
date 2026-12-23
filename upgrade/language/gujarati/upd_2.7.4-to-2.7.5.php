<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s અપડેટ કરવામાં આવી જેથી Apache 2.4 પણ Apache 2.2 ની જેમ તેની ઍક્સેસ નકારે');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s લખી શકાઈ નથી. તે હજુ Apache 2.2 સિન્ટેક્સ વાપરે છે, જેના પર Apache 2.4 ઍક્સેસ નકારવાને બદલે સર્વર ભૂલ આપે છે. તેને આ રિલીઝની xoops_data/.htaccess થી બદલો.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'જૂની એસેટ %s દૂર કરી શકાઈ નથી. તેને જાતે દૂર કરો અથવા તેની ડિરેક્ટરી પરવાનગીઓ સુધારીને ફરી પ્રયાસ કરો.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s ની તપાસ કરી શકાઈ નથી. ફાઇલ અને ડિરેક્ટરી પરવાનગીઓ તપાસો અને ફરી પ્રયાસ કરો.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'ન વપરાતી થીમ Bootstrap ફાઇલોનું આર્કાઇવ કરો');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'xBootstrap5 અને xSwatch5 માટે વૈકલ્પિક સફાઈ. આ ત્યારે જ પસંદ કરો જ્યારે તમારા ટેમ્પ્લેટ્સ અને કસ્ટમ પેજ હવે તેમના થીમ ફોલ્ડરોમાંથી Bootstrap લોડ કરતા ન હોય. ઓળખાયેલી સ્ટોક ફાઇલો xoops_data હેઠળના રિકવરી ફોલ્ડરમાં ખસેડાશે. તેમને જેમ છે તેમ રાખવા માટે આગળ વધો.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'રિકવરી ફોલ્ડર: %s. આર્કાઇવ કરેલી ફાઇલ પાછી મેળવવા માટે, તેને તેના મેળ ખાતા થીમ પાથમાં પાછી કૉપિ કરો.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s નું સુરક્ષિત રીતે આર્કાઇવ કરી શકાયું નથી. તપાસો કે xoops_data અને થીમ ડિરેક્ટરી લખી શકાય તેવી છે અને એક જ ફાઇલસિસ્ટમ પર હાર્ડ લિંક્સને સપોર્ટ કરે છે.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '%s ની સફાઈ પૂર્ણ થઈ શકી નથી. તેને જાતે પાછી મેળવતા પહેલાં %s પર સાચવેલી એન્ટ્રીની સમીક્ષા કરો.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'information_schema માંથી %1$s ના ઇન્ડેક્સ વાંચી શકાયા નથી, તેથી સમય સમાપ્ત થયેલ સાઇન-ઇન ટોકન્સ દૂર કરવા માટેનો ઇન્ડેક્સ તપાસી કે ઉમેરી શકાયો નથી. ડેટાબેઝ ભૂલ લોગ તપાસો અને ખાતરી કરો કે ડેટાબેઝ વપરાશકર્તા પાસે તે ટેબલ પર વિશેષાધિકારો છે, પછી ફરી પ્રયાસ કરો; ભલે તમે ઇન્ડેક્સ જાતે ઉમેરો (%2$s), જ્યાં સુધી ઇન્ડેક્સ વાંચી ન શકાય ત્યાં સુધી અપગ્રેડ પૂર્ણ થઈ શકતું નથી.');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '%1$s માં સમય સમાપ્ત થયેલ સાઇન-ઇન ટોકન્સ દૂર કરવા માટેનો ઇન્ડેક્સ ઉમેરી શકાયો નથી. તેને જાતે ઉમેરો અને ફરી પ્રયાસ કરો: %2$s');
