<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY4_MIGRATION', 'XOOPS Smarty4 માઇગ્રેશન');

define('_XOOPS_SMARTY4_SCANNER_RESULTS', 'સ્કેનર પરિણામો');
define('_XOOPS_SMARTY4_SCANNER_RUN', 'સ્કેન ચલાવો');
define('_XOOPS_SMARTY4_SCANNER_END', 'સ્કેનરમાંથી બહાર નીકળો');
define('_XOOPS_SMARTY4_SCANNER_RULE', 'નિયમ');
define('_XOOPS_SMARTY4_SCANNER_MATCH', 'મેળ');
define('_XOOPS_SMARTY4_SCANNER_FILE', 'ફાઇલ');
define('_XOOPS_SMARTY4_SCANNER_FIXED', 'સુધારાની સંખ્યા');
define('_XOOPS_SMARTY4_SCANNER_MANUAL_REVIEW', 'મેન્યુઅલ સમીક્ષા જરૂરી');
define('_XOOPS_SMARTY4_SCANNER_AUTOFIX', 'આપમેળે સુધારી શકાય છે: foreach આઇટમ વેરિયેબલનું નામ "_item" ઉમેરીને બદલવામાં આવશે (દા.ત. "foo" બદલાઈને "foo_item" થશે).');
define('_XOOPS_SMARTY4_SCANNER_NOT_WRITABLE', 'લખવા યોગ્ય નથી');

define('_XOOPS_SMARTY4_RESCAN_OPTIONS', 'ફરી સ્કેન વિકલ્પો');

define('_XOOPS_SMARTY4_FIX_BUTTON', 'મળેલી સમસ્યાઓ આપમેળે સુધારવાનો પ્રયાસ કરવા માટે નીચેના "Yes" ચેકબોક્સ પર ક્લિક કરો અને પછી સ્કેન ચલાવો બટન પર ક્લિક કરો.');
define('_XOOPS_SMARTY4_SCANNER_MARK_COMPLETE', 'પૂર્ણ તરીકે ચિહ્નિત કરો');

define('_XOOPS_SMARTY4_TEMPLATE_DIR', 'ટેમ્પલેટ ડિરેક્ટરી (વૈકલ્પિક)');
define('_XOOPS_SMARTY4_TEMPLATE_EXT', 'ટેમ્પલેટ એક્સ્ટેંશન (વૈકલ્પિક)');


define(
    '_XOOPS_SMARTY4_SCANNER_OFFER',
    <<<'EOT'
<h3>XOOPS 2.7.0 એક મહત્વપૂર્ણ ફેરફાર લાવે છે: Smarty 4</h3>

<p>કમનસીબે, આ ફેરફાર કેટલીક જૂની થીમ્સને ખલેલ પહોંચાડી શકે છે. તેથી, અપગ્રેડ આગળ વધારતા પહેલાં, કૃપા કરીને ખાતરી કરો કે તમે આ પગલાં અનુસરો છો:

<li>કોઈ જૂની થીમ્સ અથવા મોડ્યુલ ટેમ્પલેટ્સ તપાસવા માટે preflight.php ચલાવો.</li>
<li>જો કોઈ સમસ્યા ઓળખાય, તો અપગ્રેડ આગળ વધારતા પહેલાં જરૂરી ફેરફારો સમજવા માટે આ દસ્તાવેજ જુઓ.</li>
<li>જરૂરી ફેરફારો કર્યા પછી, preflight.php ફરીથી ચલાવો.</li>
<li>જો વધુ કોઈ સમસ્યા ન હોય, તો તમે અપગ્રેડ પ્રક્રિયા શરૂ કરી શકો છો.</li>
</p>
EOT,
);
