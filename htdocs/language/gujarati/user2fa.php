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
define('_US_2FA_TITLE', 'બીજું પગલું');
define('_US_2FA_PROMPT', 'તમારી પ્રમાણીકરણ ઍપમાંથી કોડ દાખલ કરો');
define('_US_2FA_CODE', 'પ્રમાણીકરણ કોડ');
define('_US_2FA_PROMPT_EMAIL', 'અમે %s પર છ અંકનો કોડ મોકલ્યો છે. તેને નીચે દાખલ કરો.');
define('_US_2FA_CODE_EMAIL', 'તમારા ઈમેલમાંથી કોડ');
define('_US_2FA_SEND', 'નવો કોડ મોકલો');
define('_US_2FA_SENT', '%s પર નવો કોડ મોકલવામાં આવ્યો છે. તે દસ મિનિટ માટે માન્ય છે.');
define('_US_2FA_SEND_WAIT', 'એક મિનિટ કરતાં ઓછા સમય પહેલાં કોડ મોકલવામાં આવ્યો હતો. બીજો કોડ માંગતા પહેલાં તમારું ઇનબોક્સ અને સ્પામ ફોલ્ડર તપાસો.');
define('_US_2FA_SEND_FAILED', 'અત્યારે કોડ મોકલી શકાયો નથી. થોડી વાર પછી ફરી પ્રયાસ કરો, અથવા રિકવરી કોડનો ઉપયોગ કરો.');
define('_US_2FA_EMAIL_SUBJECT', '%s: તમારો સાઇન-ઇન કોડ');
define('_US_2FA_EMAIL_BODY', '%s માટે તમારો સાઇન-ઇન કોડ છે:

%s

તે %d મિનિટ માટે માન્ય છે અને એક વાર કામ કરે છે. જો તમે તેની વિનંતી કરી ન હોય, તો આ સંદેશને અવગણો અને તમારો પાસવર્ડ બદલવાનું વિચારો.');
define('_US_2FA_RECOVERY', 'તેના બદલે રિકવરી કોડનો ઉપયોગ કરો');
define('_US_2FA_RECOVERY_HINT', 'દરેક રિકવરી કોડ એક વાર કામ કરે છે. એકનો ઉપયોગ કરવાથી તમને ઈમેલ મોકલવામાં આવે છે.');
define('_US_2FA_SUBMIT', 'ચાલુ રાખો');
define('_US_2FA_STARTAGAIN', 'આ સાઇન-ઇનની સમય મર્યાદા પૂરી થઈ ગઈ છે અથવા તેમાં વિક્ષેપ પડ્યો છે. કૃપા કરી ફરીથી શરૂ કરો.');
define('_US_2FA_BACKTOLOGIN', 'લોગિન ફોર્મ પર પાછા જાઓ');
define('_US_2FA_BADCODE', 'તે કોડ સ્વીકારવામાં આવ્યો ન હતો.');
define('_US_2FA_LOCKED', 'ઘણા બધા પ્રયાસો. બીજું પગલું પંદર મિનિટ માટે લૉક છે; રિકવરી કોડ હજુ પણ કામ કરે છે.');
define('_US_2FA_UNAVAILABLE', 'બીજું પગલું અત્યારે ઉપલબ્ધ નથી. રિકવરી કોડ હજુ પણ કામ કરે છે, અથવા સાઇટ સંચાલકનો સંપર્ક કરો.');
define('_US_2FA_REQUIRED', 'આ એકાઉન્ટ પર દ્વિ-પરિબળ પ્રમાણીકરણ સક્ષમ છે. કૃપા કરી સાઇટના લોગિન પેજ દ્વારા સાઇન ઇન કરો.');
define('_US_2FA_HTTP_LOGIN', 'આ પોપઅપ HTTP પર દ્વિ-પરિબળ લોગિન પૂર્ણ કરી શકતું નથી કારણ કે તમારો પાસવર્ડ એન્ક્રિપ્શન વગર મોકલવામાં આવશે. તેના બદલે સાઇટ લોગિનનો ઉપયોગ કરો, અથવા સંચાલકને સાઇટ માટે HTTPS સક્ષમ કરવા કહો.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: બીજું પગલું લૉક થયું');
define('_US_2FA_LOCKED_MAIL_BODY', '%s પર તમારા એકાઉન્ટ માટે %s પરથી પાંચ ખોટા બીજા પગલાના કોડ દાખલ કરવામાં આવ્યા હતા. બીજું પગલું પંદર મિનિટ માટે લૉક છે. જો આ તમે ન હતા, તો તમારો પાસવર્ડ બદલો.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: રિકવરી કોડનો ઉપયોગ થયો');
define('_US_2FA_RECOVERY_MAIL_BODY', '%s પરથી તમારા એકાઉન્ટ %s માં સાઇન ઇન કરવા માટે રિકવરી કોડનો ઉપયોગ કરવામાં આવ્યો હતો. તે કોડ હવે કામ કરતો નથી. જો આ તમે ન હતા, તો તમારો પાસવર્ડ બદલો અને તમારા રિકવરી કોડ રીસેટ કરો.');
