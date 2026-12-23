<?php
// mymenu
define('_MD_A_MYMENU_MYTPLSADMIN','');
define('_MD_A_MYMENU_MYBLOCKSADMIN','પરવાનગીઓ');
define('_MD_A_MYMENU_MYPREFERENCES','પસંદગીઓ');
// index.php
define('_AM_TH_DATETIME', 'સમય');
define('_AM_TH_USER', 'વપરાશકર્તા');
define('_AM_TH_IP', 'IP');
define('_AM_TH_AGENT', 'એજન્ટ');
define('_AM_TH_TYPE', 'પ્રકાર');
define('_AM_TH_DESCRIPTION', 'વર્ણન');
define('_AM_TH_BADIPS','ખરાબ IPs<br><br><span style="font-weight:normal;">દરેક લીટીમાં એક IP લખો<br>ખાલી એટલે બધા IPs ને મંજૂરી છે</span>');
define('_AM_TH_GROUP1IPS','Group=1 માટે મંજૂર IPs<br><br><span style="font-weight:normal;">દરેક લીટીમાં એક સરનામું અથવા પ્રિફિક્સ દાખલ કરો. પ્રિફિક્સ ડોટ અથવા કોલનથી સમાપ્ત થાય છે (192.168. અથવા 2001:db8:).<br>તમારું વર્તમાન IP શામેલ કરો અથવા બધા IPs ને મંજૂરી આપવા ખાલી છોડો.</span>');
define('_AM_LABEL_COMPACTLOG', 'લૉગ સંક્ષિપ્ત કરો');
define('_AM_BUTTON_COMPACTLOG', 'સંક્ષિપ્ત કરો!');
define('_AM_JS_COMPACTLOGCONFIRM', 'ડુપ્લિકેટ (IP,Type) રેકોર્ડ્સ દૂર કરવામાં આવશે');
define('_AM_LABEL_REMOVEALL', 'બધા રેકોર્ડ્સ દૂર કરો');
define('_AM_BUTTON_REMOVEALL', 'બધા દૂર કરો!');
define('_AM_JS_REMOVEALLCONFIRM', 'બધા લૉગ્સ કાયમ માટે દૂર કરવામાં આવશે. શું તમે ખરેખર સંમત છો?');
define('_AM_LABEL_REMOVE', 'ચિહ્નિત કરેલા રેકોર્ડ્સ દૂર કરો:');
define('_AM_BUTTON_REMOVE', 'દૂર કરો!');
define('_AM_JS_REMOVECONFIRM', 'દૂર કરવું બરાબર છે?');
define('_AM_MSG_IPFILESUPDATED', 'IPs માટેની ફાઇલો અપડેટ કરવામાં આવી છે');
define('_AM_MSG_BADIPSCANTOPEN', 'ખરાબ IP માટેની ફાઇલ ખોલી શકાતી નથી');
define('_AM_MSG_GROUP1IPSINVALID', 'કોઈ પણ યાદી સાચવવામાં આવી નથી. માન્ય Group 1 સરનામાં અથવા પ્રિફિક્સ દાખલ કરો જેમાં તમારું વર્તમાન IP શામેલ હોય, અથવા બધા IPs ને મંજૂરી આપવા ફીલ્ડ ખાલી છોડો.');
define('_AM_MSG_GROUP1IPSCANTOPEN', 'group=1 ને મંજૂરી આપવા માટેની ફાઇલ ખોલી શકાતી નથી');
define('_AM_MSG_REMOVED', 'રેકોર્ડ્સ દૂર કરવામાં આવ્યા છે');
define('_AM_MSG_DELFAILED', 'રેકોર્ડ્સ કાઢી નાખવામાં નિષ્ફળ');
define('_AM_FMT_CONFIGSNOTWRITABLE', 'configs ડિરેક્ટરીને લખી શકાય તેવી બનાવો: %s');
// prefix_manager.php
define('_AM_H3_PREFIXMAN', 'પ્રિફિક્સ મેનેજર');
define('_AM_MSG_DBUPDATED', 'ડેટાબેઝ સફળતાપૂર્વક અપડેટ થયો!');
define('_AM_CONFIRM_DELETE', 'બધો ડેટા ડ્રોપ કરવામાં આવશે. બરાબર?');
define('_AM_TXT_HOWTOCHANGEDB',"જો તમે પ્રિફિક્સ બદલવા માંગતા હો,<br> %s/data/secure.php જાતે સંપાદિત કરો.<br><br>define('XOOPS_DB_PREFIX', '<b>%s</b>');");
// advisory.php
define('_AM_ADV_NOTSECURE', 'સુરક્ષિત નથી');
define('_AM_ADV_TRUSTPATHPUBLIC', 'જો તમે -NG- છબી જોઈ શકો અથવા લિંક સામાન્ય પેજ આપે, તો તમારો XOOPS_TRUST_PATH યોગ્ય રીતે મૂકવામાં આવ્યો નથી. XOOPS_TRUST_PATH માટે શ્રેષ્ઠ જગ્યા DocumentRoot ની બહાર છે. જો તમે તે ન કરી શકો, તો બીજા શ્રેષ્ઠ રસ્તા તરીકે XOOPS_TRUST_PATH ની બરાબર નીચે .htaccess (DENY FROM ALL) મૂકવું પડશે.');
define('_AM_ADV_TRUSTPATHPUBLICLINK', 'TRUST_PATH ની અંદરની PHP ફાઇલો read-only પર સેટ છે કે નહીં તે તપાસો (તે 404, 403 અથવા 500 ભૂલ હોવી જોઈએ)');
define('_AM_ADV_REGISTERGLOBALS',"જો 'ON' હોય, તો આ સેટિંગ વિવિધ ઇન્જેક્શન હુમલાઓને આમંત્રણ આપે છે. જો શક્ય હોય તો php.ini માં 'register_globals off' સેટ કરો, અથવા શક્ય ન હોય તો તમારી XOOPS ડિરેક્ટરીમાં .htaccess બનાવો અથવા સંપાદિત કરો:");
define('_AM_ADV_ALLOWURLFOPEN',"જો 'ON' હોય, તો આ સેટિંગ હુમલાખોરોને રિમોટ સર્વર પર મનસ્વી સ્ક્રિપ્ટ ચલાવવાની મંજૂરી આપે છે.<br>ફક્ત એડમિનિસ્ટ્રેટર જ આ વિકલ્પ બદલી શકે છે.<br>જો તમે એડમિન હો, તો php.ini અથવા httpd.conf સંપાદિત કરો.<br><b>httpd.conf નું ઉદાહરણ:<br> &nbsp; php_admin_flag &nbsp; allow_url_fopen &nbsp; off</b><br>નહીંતર, તમારા એડમિનિસ્ટ્રેટરોને જણાવો.");
define('_AM_ADV_USETRANSSID',"જો 'ON' હોય, તો તમારું Session ID એન્કર ટેગ્સ વગેરેમાં દર્શાવવામાં આવશે.<br>સેશન હાઇ-જેકિંગ અટકાવવા માટે, XOOPS_ROOT_PATH માં .htaccess માં એક લાઇન ઉમેરો.<br><b>php_flag session.use_trans_sid off</b>");
define('_AM_ADV_DBPREFIX',"આ સેટિંગ 'SQL Injections' ને આમંત્રણ આપે છે.<br>આ મોડ્યુલની પ્રેફરન્સમાં 'Force sanitizing *' ને ON કરવાનું ભૂલશો નહીં.");
define('_AM_ADV_LINK_TO_PREFIXMAN', 'પ્રિફિક્સ મેનેજર પર જાઓ');
define('_AM_ADV_MAINUNPATCHED', 'તમારે README માં લખ્યા પ્રમાણે તમારી mainfile.php સંપાદિત કરવી જોઈએ.');
define('_AM_ADV_DBFACTORYPATCHED', 'તમારી databasefactory DBLayer Trapping anti-SQL-Injection માટે તૈયાર છે');
define('_AM_ADV_DBFACTORYUNPATCHED', 'તમારી databasefactory DBLayer Trapping anti-SQL-Injection માટે તૈયાર નથી. કેટલાક પેચ જરૂરી છે.');
define('_AM_ADV_SUBTITLECHECK', 'Protector બરાબર કામ કરે છે કે કેમ તે તપાસો');
define('_AM_ADV_CHECKCONTAMI', 'દૂષણ');
define('_AM_ADV_CHECKISOCOM', 'અલગ પડેલી ટિપ્પણીઓ');
//XOOPS 2.5.4
define('_AM_ADV_REGISTERGLOBALS2', 'અને તેમાં નીચેની લીટી મૂકો:');
//XOOPS 2.5.8
define('_AM_PROTECTOR_PREFIX', 'પ્રિફિક્સ');
define('_AM_PROTECTOR_TABLES', 'ટેબલ્સ');
define('_AM_PROTECTOR_UPDATED', 'અપડેટ થયેલ');
define('_AM_PROTECTOR_COPY', 'નકલ કરો');
define('_AM_PROTECTOR_ACTIONS', 'ક્રિયાઓ');
// XOOPS 2.5.10 v Protector 3.60
define('_AM_LABEL_BAN_BY_IP', 'ચિહ્નિત રેકોર્ડ્સના IPs પર પ્રતિબંધ મૂકો:');
define('_AM_BUTTON_BAN_BY_IP', 'IP પ્રતિબંધ!');
define('_AM_JS_BANCONFIRM', 'IP પ્રતિબંધ બરાબર છે?');
define('_AM_MSG_BANNEDIP', 'IPs પર પ્રતિબંધ મૂકવામાં આવ્યો છે');
define('_AM_ADMINSTATS_TITLE', 'Protector લૉગ સારાંશ');
// XOOPS 2.5.11
define('_AM_ADMINSTATS_LAST_MONTH', 'છેલ્લો મહિનો');
define('_AM_ADMINSTATS_LAST_WEEK', 'છેલ્લું અઠવાડિયું');
define('_AM_ADMINSTATS_LAST_DAY', 'છેલ્લો દિવસ');
define('_AM_ADMINSTATS_LAST_HOUR', 'છેલ્લો કલાક');
