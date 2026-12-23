<?php
/**
 * Installer main english strings declaration file
 *
 * @copyright    (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license          GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package          installer
 * @since            2.3.0
 * @author           Haruki Setoyama  <haruki@planewave.org>
 * @author           Kazumi Ono <webmaster@myweb.ne.jp>
 * @author           Skalpa Keo <skalpa@xoops.org>
 * @author           Taiwen Jiang <phppp@users.sourceforge.net>
 * @author           dugris <dugris@frxoops.org>
 */
// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team
define('SHOW_HIDE_HELP', 'સહાય લખાણ બતાવો/છુપાવો');
// License
//define('LICENSE_NOT_WRITEABLE', 'License file "%s" is NOT writable!');
//define('LICENSE_IS_WRITEABLE', '%s License is writable.');
// Configuration check page
define('SERVER_API', 'સર્વર API');
define('PHP_EXTENSION', '%s એક્સ્ટેન્શન');
define('CHAR_ENCODING', 'કેરેક્ટર એન્કોડિંગ');
define('XML_PARSING', 'XML પાર્સિંગ');
define('REQUIREMENTS', 'આવશ્યકતાઓ');
define('_PHP_VERSION', 'PHP સંસ્કરણ');
define('RECOMMENDED_SETTINGS', 'ભલામણ કરેલ સેટિંગ્સ');
define('RECOMMENDED_EXTENSIONS', 'ભલામણ કરેલ એક્સ્ટેન્શન');
define('SETTING_NAME', 'સેટિંગનું નામ');
define('RECOMMENDED', 'ભલામણ કરેલ');
define('CURRENT', 'વર્તમાન');
define('RECOMMENDED_EXTENSIONS_MSG', 'આ એક્સ્ટેન્શન સામાન્ય ઉપયોગ માટે જરૂરી નથી, પરંતુ કેટલીક ચોક્કસ સુવિધાઓ (જેમ કે બહુભાષી અથવા RSS સપોર્ટ)
    ચકાસવા માટે જરૂરી હોઈ શકે છે. તેથી તેમને ઇન્સ્ટોલ કરેલા રાખવાની ભલામણ કરવામાં આવે છે.');
define('NONE', 'કંઈ નહીં');
define('SUCCESS', 'સફળ');
define('WARNING', 'ચેતવણી');
define('FAILED', 'નિષ્ફળ');
// Titles (main and pages)
define('XOOPS_INSTALL_WIZARD', 'XOOPS ઇન્સ્ટોલેશન વિઝાર્ડ');
define('LANGUAGE_SELECTION', 'ભાષા પસંદગી');
define('LANGUAGE_SELECTION_TITLE', 'તમારી ભાષા પસંદ કરો');
define('INTRODUCTION', 'પરિચય');
define('INTRODUCTION_TITLE', 'XOOPS ઇન્સ્ટોલેશન વિઝાર્ડમાં આપનું સ્વાગત છે');
define('CONFIGURATION_CHECK', 'રૂપરેખાંકન તપાસ');
define('CONFIGURATION_CHECK_TITLE', 'તમારા સર્વર રૂપરેખાંકનની તપાસ');
define('PATHS_SETTINGS', 'પાથ સેટિંગ્સ');
define('PATHS_SETTINGS_TITLE', 'પાથ સેટિંગ્સ');
define('DATABASE_CONNECTION', 'ડેટાબેઝ કનેક્શન');
define('DATABASE_CONNECTION_TITLE', 'ડેટાબેઝ કનેક્શન');
define('DATABASE_CONFIG', 'ડેટાબેઝ રૂપરેખાંકન');
define('DATABASE_CONFIG_TITLE', 'ડેટાબેઝ રૂપરેખાંકન');
define('CONFIG_SAVE', 'રૂપરેખાંકન સાચવો');
define('CONFIG_SAVE_TITLE', 'તમારા સિસ્ટમ રૂપરેખાંકનને સાચવી રહ્યા છીએ');
define('TABLES_CREATION', 'ટેબલ બનાવટ');
define('TABLES_CREATION_TITLE', 'ડેટાબેઝ ટેબલ બનાવટ');
define('INITIAL_SETTINGS', 'પ્રારંભિક સેટિંગ્સ');
define('INITIAL_SETTINGS_TITLE', 'કૃપા કરીને તમારા પ્રારંભિક સેટિંગ્સ દાખલ કરો');
define('DATA_INSERTION', 'ડેટા દાખલ કરવો');
define('DATA_INSERTION_TITLE', 'તમારા સેટિંગ્સને ડેટાબેઝમાં સાચવી રહ્યા છીએ');
define('WELCOME', 'સ્વાગત છે');
define('WELCOME_TITLE', 'તમારી XOOPS સાઇટમાં આપનું સ્વાગત છે');
// Settings (labels and help text)
define('XOOPS_PATHS', 'XOOPS ભૌતિક પાથ');
define('XOOPS_URLS', 'વેબ સ્થાનો');
define('XOOPS_ROOT_PATH_LABEL', 'XOOPS દસ્તાવેજ રૂટ ભૌતિક પાથ');
define('XOOPS_ROOT_PATH_HELP', 'XOOPS દસ્તાવેજો (પીરસાતી) ડિરેક્ટરીનો ભૌતિક પાથ, અંતે સ્લેશ વિના');
define('XOOPS_LIB_PATH_LABEL', 'XOOPS લાઇબ્રેરી ડિરેક્ટરી');
define('XOOPS_LIB_PATH_HELP', 'XOOPS લાઇબ્રેરી ડિરેક્ટરીનો ભૌતિક પથ, અંતે સ્લેશ વિના (ભવિષ્યની સુસંગતતા માટે). તેને સુરક્ષિત બનાવવા માટે ફોલ્ડરને ' . XOOPS_ROOT_PATH_LABEL . ' ની બહાર મૂકો.');
define('XOOPS_DATA_PATH_LABEL', 'XOOPS ડેટા ફાઇલ ડિરેક્ટરી');
define('XOOPS_DATA_PATH_HELP', 'XOOPS ડેટા ફાઇલો (લખી શકાય તેવી) ડિરેક્ટરીનો ભૌતિક પથ, અંતે સ્લેશ વિના (ભવિષ્યની સુસંગતતા માટે). તેને સુરક્ષિત બનાવવા માટે ફોલ્ડરને ' . XOOPS_ROOT_PATH_LABEL . ' ની બહાર મૂકો.');
define('XOOPS_URL_LABEL', 'વેબસાઇટનું સ્થાન (URL)');
define('XOOPS_URL_HELP', 'તમારા XOOPS ઇન્સ્ટોલેશનને ઍક્સેસ કરવા માટે વપરાતો મુખ્ય URL');
define('LEGEND_CONNECTION', 'સર્વર કનેક્શન');
define('LEGEND_DATABASE', 'ડેટાબેઝ');
define('DB_HOST_LABEL', 'સર્વર હોસ્ટનેમ');
define('DB_HOST_HELP', 'ડેટાબેઝ સર્વરનું હોસ્ટનેમ. જો તમને ખાતરી ન હોય, તો મોટા ભાગના કિસ્સાઓમાં <em>localhost</em> કામ કરે છે');
define('DB_USER_LABEL', 'વપરાશકર્તા નામ');
define('DB_USER_HELP', 'ડેટાબેઝ સર્વર સાથે જોડાવા માટે વપરાતા વપરાશકર્તા ખાતાનું નામ');
define('DB_PASS_LABEL', 'પાસવર્ડ');
define('DB_PASS_HELP', 'તમારા ડેટાબેઝ વપરાશકર્તા ખાતાનો પાસવર્ડ');
define('DB_NAME_LABEL', 'ડેટાબેઝનું નામ');
define('DB_NAME_HELP', 'હોસ્ટ પરના ડેટાબેઝનું નામ. જો ડેટાબેઝ અસ્તિત્વમાં ન હોય તો ઇન્સ્ટોલર તેને બનાવવાનો પ્રયાસ કરશે');
define('DB_CHARSET_LABEL', 'ડેટાબેઝ કેરેક્ટર સેટ');
define('DB_CHARSET_HELP', 'MySQL માં કેરેક્ટર સેટ સપોર્ટ શામેલ છે, જે તમને વિવિધ કેરેક્ટર સેટનો ઉપયોગ કરીને ડેટા સંગ્રહિત કરવા અને વિવિધ કોલેશન અનુસાર સરખામણી કરવા દે છે.');
define('DB_COLLATION_LABEL', 'ડેટાબેઝ કોલેશન');
define('DB_COLLATION_HELP', 'કોલેશન એ કેરેક્ટર સેટમાં અક્ષરોની સરખામણી કરવા માટેના નિયમોનો સમૂહ છે.');
define('DB_PREFIX_LABEL', 'ટેબલ પ્રિફિક્સ');
define('DB_PREFIX_HELP', 'ડેટાબેઝમાં નામના સંઘર્ષ ટાળવા માટે બનાવાયેલા બધા નવા ટેબલમાં આ પ્રિફિક્સ ઉમેરવામાં આવશે. જો તમને ખાતરી ન હોય, તો ડિફોલ્ટ જ રહેવા દો');
define('DB_PCONNECT_LABEL', 'સતત કનેક્શનનો ઉપયોગ કરો');
define('DB_PCONNECT_HELP', "ડિફોલ્ટ 'ના' છે. જો તમને ખાતરી ન હોય તો ખાલી છોડી દો");
define('DB_DATABASE_LABEL', 'ડેટાબેઝ');
define('LEGEND_ADMIN_ACCOUNT', 'એડમિનિસ્ટ્રેટર ખાતું');
define('ADMIN_LOGIN_LABEL', 'એડમિન લોગિન');
define('ADMIN_EMAIL_LABEL', 'એડમિન ઇ-મેઇલ');
define('ADMIN_PASS_LABEL', 'એડમિન પાસવર્ડ');
define('ADMIN_CONFIRMPASS_LABEL', 'પાસવર્ડની ખાતરી કરો');
define('ADMIN_SHOW_PASSWORDS', 'પાસવર્ડ બતાવો');
define('ADMIN_HIDE_PASSWORDS', 'પાસવર્ડ છુપાવો');
// Buttons
define('BUTTON_PREVIOUS', 'પાછળ');
define('BUTTON_NEXT', 'ચાલુ રાખો');
// Messages
define('XOOPS_FOUND', '%s મળ્યું');
define('CHECKING_PERMISSIONS', 'ફાઇલ અને ડિરેક્ટરી પરવાનગીઓ તપાસી રહ્યા છીએ...');
define('IS_NOT_WRITABLE', '%s લખવા યોગ્ય નથી.');
define('IS_WRITABLE', '%s લખવા યોગ્ય છે.');
define('XOOPS_PATH_FOUND', 'પાથ મળ્યો.');
//define('READY_CREATE_TABLES', 'No XOOPS tables were detected.<br>The installer is now ready to create the XOOPS system tables.');
define('XOOPS_TABLES_FOUND', 'XOOPS સિસ્ટમ ટેબલ તમારા ડેટાબેઝમાં પહેલેથી અસ્તિત્વમાં છે.');
define('XOOPS_TABLES_CREATED', 'XOOPS સિસ્ટમ ટેબલ બનાવવામાં આવ્યા છે.');
//define('READY_INSERT_DATA', 'The installer is now ready to insert initial data into your database.');
//define('READY_SAVE_MAINFILE', 'The installer is now ready to save the specified settings to <em>mainfile.php</em>.');
define('SAVED_MAINFILE', 'સેટિંગ્સ સાચવ્યા');
define('SAVED_MAINFILE_MSG', 'ઇન્સ્ટોલરે દર્શાવેલ સેટિંગ્સ <em>mainfile.php</em> અને <em>secure.php</em> માં સાચવ્યા છે.');
define('DATA_ALREADY_INSERTED', 'ડેટાબેઝમાં XOOPS ડેટા મળ્યો.');
define('DATA_INSERTED', 'પ્રારંભિક ડેટા ડેટાબેઝમાં દાખલ કરવામાં આવ્યો છે.');
// %s is database name
define('DATABASE_CREATED', 'ડેટાબેઝ %s બનાવાયો!');
// %s is table name
define('TABLE_NOT_CREATED', 'ટેબલ %s બનાવી શકાયું નથી');
define('TABLE_CREATED', 'ટેબલ %s બનાવાયું.');
define('ROWS_INSERTED', '%d એન્ટ્રીઓ ટેબલ %s માં ઉમેરાઈ.');
define('ROWS_FAILED', 'નિષ્ફળ: %d એન્ટ્રીઓ ટેબલ %s માં ઉમેરવી.');
define('TABLE_ALTERED', 'ટેબલ %s અપડેટ થયું.');
define('TABLE_NOT_ALTERED', 'ટેબલ %s અપડેટ કરવામાં નિષ્ફળ.');
define('TABLE_DROPPED', 'ટેબલ %s કાઢી નાખ્યું.');
define('TABLE_NOT_DROPPED', 'ટેબલ %s કાઢી નાખવામાં નિષ્ફળ.');
// Error messages
define('ERR_COULD_NOT_ACCESS', 'દર્શાવેલ ફોલ્ડર ઍક્સેસ કરી શકાયું નથી. કૃપા કરીને ખાતરી કરો કે તે અસ્તિત્વમાં છે અને સર્વર દ્વારા વાંચી શકાય છે.');
define('ERR_NO_XOOPS_FOUND', 'દર્શાવેલ ફોલ્ડરમાં કોઈ XOOPS ઇન્સ્ટોલેશન મળ્યું નથી.');
define('ERR_INVALID_EMAIL', 'અમાન્ય ઇમેઇલ');
define('ERR_REQUIRED', 'માહિતી જરૂરી છે.');
define('ERR_PASSWORD_MATCH', 'બંને પાસવર્ડ મેળ ખાતા નથી');
define('ERR_NEED_WRITE_ACCESS', 'સર્વરને નીચેની ફાઇલો અને ફોલ્ડરોનો લેખન ઍક્સેસ આપવો આવશ્યક છે<br>(એટલે કે UNIX/LINUX સર્વર પર <em>chmod 775 directory_name</em>)<br>જો તે ઉપલબ્ધ ન હોય અથવા યોગ્ય રીતે બનાવાયા ન હોય, તો કૃપા કરીને જાતે બનાવો અને યોગ્ય પરવાનગીઓ સેટ કરો.');
define('ERR_NO_DATABASE', 'ડેટાબેઝ બનાવી શકાયો નથી. વિગતો માટે સર્વર એડમિનિસ્ટ્રેટરનો સંપર્ક કરો.');
define('ERR_NO_DBCONNECTION', 'ડેટાબેઝ સર્વર સાથે કનેક્ટ થઈ શકાયું નથી.');
define('ERR_WRITING_CONSTANT', 'કોન્સ્ટન્ટ %s લખવામાં નિષ્ફળ.');
define('ERR_COPY_MAINFILE', 'વિતરણ ફાઇલને %s પર કૉપિ કરી શકાઈ નથી');
define('ERR_WRITE_MAINFILE', '%s માં લખી શકાયું નથી. કૃપા કરીને ફાઇલની પરવાનગી તપાસો અને ફરી પ્રયાસ કરો.');
define('ERR_READ_MAINFILE', 'વાંચવા માટે %s ખોલી શકાઈ નથી');
define('ERR_INVALID_DBCHARSET', "ચારસેટ '%s' સપોર્ટેડ નથી.");
define('ERR_INVALID_DBCOLLATION', "કોલેશન '%s' સપોર્ટેડ નથી.");
define('ERR_CHARSET_NOT_SET', 'XOOPS ડેટાબેઝ માટે ડિફૉલ્ટ કેરેક્ટર સેટ સેટ કરેલો નથી.');
define('_INSTALL_CHARSET', 'UTF-8');
define('SUPPORT', 'સપોર્ટ');
define('LOGIN', 'પ્રમાણીકરણ');
define('LOGIN_TITLE', 'પ્રમાણીકરણ');
define('USER_LOGIN', 'એડમિનિસ્ટ્રેટર લૉગિન');
define('USERNAME', 'વપરાશકર્તા નામ :');
define('PASSWORD', 'પાસવર્ડ :');
define('ICONV_CONVERSION', 'કેરેક્ટર સેટ રૂપાંતર');
define('ZLIB_COMPRESSION', 'Zlib કમ્પ્રેશન');
define('IMAGE_FUNCTIONS', 'છબી ફંક્શન્સ');
define('IMAGE_METAS', 'છબી મેટા ડેટા (exif)');
define('FILTER_FUNCTIONS', 'ફિલ્ટર ફંક્શન્સ');
define('ADMIN_EXIST', 'એડમિનિસ્ટ્રેટર ખાતું પહેલેથી અસ્તિત્વમાં છે.');
define('CONFIG_SITE', 'સાઇટ રૂપરેખાંકન');
define('CONFIG_SITE_TITLE', 'સાઇટ રૂપરેખાંકન');
define('MODULES', 'મોડ્યુલ ઇન્સ્ટોલેશન');
define('MODULES_TITLE', 'મોડ્યુલ ઇન્સ્ટોલેશન');
define('THEME', 'થીમ પસંદ કરો');
define('THEME_TITLE', 'ડિફૉલ્ટ થીમ પસંદ કરો');
define('INSTALLED_MODULES', 'નીચેના મોડ્યુલ ઇન્સ્ટોલ કરવામાં આવ્યા છે.');
define('NO_MODULES_FOUND', 'કોઈ મોડ્યુલ મળ્યા નથી.');
define('NO_INSTALLED_MODULES', 'કોઈ મોડ્યુલ ઇન્સ્ટોલ કરેલ નથી.');
define('THEME_NO_SCREENSHOT', 'કોઈ સ્ક્રીનશૉટ મળ્યો નથી');
define('IS_VALOR', ' => ');
// password message
define('PASSWORD_LABEL', 'પાસવર્ડની મજબૂતાઈ');
define('PASSWORD_DESC', 'પાસવર્ડ દાખલ કર્યો નથી');
define('PASSWORD_GENERATOR', 'પાસવર્ડ જનરેટર');
define('PASSWORD_GENERATE', 'જનરેટ કરો');
define('PASSWORD_COPY', 'કૉપિ કરો');
define('PASSWORD_VERY_WEAK', 'ખૂબ નબળો');
define('PASSWORD_WEAK', 'નબળો');
define('PASSWORD_BETTER', 'સારો');
define('PASSWORD_MEDIUM', 'મધ્યમ');
define('PASSWORD_STRONG', 'મજબૂત');
define('PASSWORD_STRONGEST', 'સૌથી મજબૂત');
//2.5.7
define('WRITTEN_LICENSE', 'XOOPS %s લાઇસન્સ કી લખી: <strong>%s</strong>');
//2.5.8
define('CHMOD_CHGRP_REPEAT', 'ફરી પ્રયાસ કરો');
define('CHMOD_CHGRP_IGNORE', 'છતાં ઉપયોગ કરો');
define('CHMOD_CHGRP_ERROR', 'ઇન્સ્ટોલર રૂપરેખાંકન ફાઇલ %1$s લખી શકશે નહીં.<p>PHP વપરાશકર્તા %2$s અને ગ્રુપ %3$s હેઠળ ફાઇલો લખી રહ્યું છે.<p>ડિરેક્ટરી %4$s/ નો વપરાશકર્તા %5$s અને ગ્રુપ %6$s છે');
//2.5.9
define('CURL_HTTP', 'ક્લાયન્ટ URL લાઇબ્રેરી (cURL)');
define('XOOPS_COOKIE_DOMAIN_LABEL', 'વેબસાઇટ માટે કૂકી ડોમેન');
define('XOOPS_COOKIE_DOMAIN_HELP', 'કૂકી સેટ કરવા માટેનું ડોમેન. ખાલી હોઈ શકે, URL નું પૂર્ણ હોસ્ટ (www.example.com), અથવા સબડોમેન વિનાનું નોંધાયેલ ડોમેન (example.com) સબડોમેન વચ્ચે વહેંચવા માટે (www.example.com અને blog.example.com.)');
define('INTL_SUPPORT', 'આંતરરાષ્ટ્રીયકરણ ફંક્શન્સ');
define('XOOPS_SOURCE_CODE', 'GitHub પર XOOPS');
define('XOOPS_INSTALLING', 'ઇન્સ્ટોલ થઈ રહ્યું છે');
define('XOOPS_ERROR_ENCOUNTERED', 'ભૂલ');
define('XOOPS_ERROR_SEE_BELOW', 'સંદેશાઓ માટે નીચે જુઓ.');
define('MODULES_AVAILABLE', 'ઉપલબ્ધ મોડ્યુલ');
define('INSTALL_THIS_MODULE', '%s ઉમેરો');
//2.5.11
define('ERR_COPY_CONFIG_FILE', 'રૂપરેખાંકન ફાઇલ %s ને કૉપિ કરી શકાઈ નથી');
//2.7.0
// website name and slogan
define('_WEBSITE_NAME', 'XOOPS સાઇટ');
define('_WEBSITE_SLOGAN', 'બસ ઉપયોગ કરો!');
define('_WEBSITE_META_KEYWORDS', 'xoops, વેબ એપ્લિકેશન ફ્રેમવર્ક, cms, કન્ટેન્ટ મેનેજમેન્ટ સિસ્ટમ');
define('_WEBSITE_FOOTER', "સંચાલિત XOOPS © 2001-{X_YEAR} <a href='https://xoops.org' rel='external' title='The XOOPS Project'>The XOOPS Project</a>");
define('_WEBSITE_COPYRIGHT', 'કૉપિરાઇટ © 2001-{X_YEAR}');
define('_WEBSITE_DESCRIPTION', 'XOOPS એ PHP માં લખાયેલ ગતિશીલ ઓબ્જેક્ટ ઓરિએન્ટેડ ઓપન સોર્સ પોર્ટલ સ્ક્રિપ્ટ છે.');
define('_WEBSITE_CENSOR_REPLACE', 'ઓપ્સ');
// 2.7.1
define('MISSING_REQUIRED_EXTENSIONS', 'જરૂરી PHP એક્સ્ટેન્શન ખૂટે છે');
define('MISSING_REQUIRED_EXTENSIONS_MSG', 'XOOPS ઇન્સ્ટોલ કરી શકાતું નથી કારણ કે નીચેના ફરજિયાત PHP એક્સ્ટેન્શન ઉપલબ્ધ નથી: %s. તમારા PHP રૂપરેખાંકન (php.ini) માં તેમને સક્ષમ કરો અને તમારા વેબ સર્વરને ફરી શરૂ કરો, પછી આ પૃષ્ઠ ફરી લોડ કરો.');
// 2.7.5
define('ERR_PASSWORD_CHARACTER', 'પાસવર્ડમાં એવો અક્ષર છે જેનો ઉપયોગ કરી શકાતો નથી.');
define('TOGGLE_NAVIGATION', 'નેવિગેશન ટૉગલ કરો');

// XOOPS 2.8.0
define('ERR_LIBRARIES_NOT_INSTALLED', 'XOOPS લાઇબ્રેરીઓ આ ફોલ્ડરમાં ઇન્સ્ટોલ થયેલ નથી: vendor/autoload.php અથવા XMF લાઇબ્રેરી ખૂટે છે. રિલીઝ પેકેજનો ઉપયોગ કરો, જેમાં તે સામેલ છે, અથવા સોર્સ કોડના રૂટ ફોલ્ડરમાં "composer install" ચલાવો.');
