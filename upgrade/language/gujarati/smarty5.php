<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 તૈયારી');
define('_XOOPS_SMARTY5_BADTOKEN', 'સુરક્ષા ટોકન મેળ ખાતું નથી — વિનંતી અવગણવામાં આવી. કૃપા કરીને ફરી સ્કેન કરો અને ફરી પ્રયાસ કરો.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'કોઈ ટેમ્પલેટ સ્કેન થયા નથી — ડિરેક્ટરી અથવા એક્સ્ટેંશન માન્ય ન હતું. કંઈ નોંધાયું નથી; કૃપા કરીને સુધારો અને ફરી સ્કેન કરો.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 તૈયારી — સ્કેન પરિણામો');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'નિયમ');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'સ્તર');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'મેળ');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'ફાઇલ');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'સુધારાની સંખ્યા');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'લખવા યોગ્ય નથી — આપમેળે સુધારવા માટે ફાઇલ પરવાનગીઓ સુધારો.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'ફોરવર્ડ-કમ્પેટિબલ — આપમેળે સુધારી શકાય છે (Smarty 4 અને 5 પર માન્ય).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 અવરોધ — કમ્પાઇલ થશે નહીં. PHP લોજિક મોડ્યુલ કંટ્રોલરમાં ખસેડો અને પરિણામ assign() કરો, અથવા પ્લગઇન રજિસ્ટર કરો.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'સંભવિત લિટરલ માર્કઅપ (દા.ત. ઇનલાઇન JS/ASP) — સમીક્ષા કરો; આપમેળે સુધારાયું નથી.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Smarty 5 પહેલાં મેન્યુઅલ ફેરફાર જરૂરી — આપમેળે સુધારાયું નથી.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 તૈયારી સારાંશ');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'તપાસેલી ફાઇલો');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 અવરોધો (સુધારવા જ પડશે)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'ફોરવર્ડ-કમ્પેટિબલ (આપમેળે સુધારી શકાય)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'મેન્યુઅલ ફેરફાર (Smarty 5 માટે આયોજન કરો)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 તૈયારી — લાગુ કરેલા સુધારા');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'બેકઅપ');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'ફરી સ્કેન વિકલ્પો');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'સ્કેન ચલાવો');
define('_XOOPS_SMARTY5_SCANNER_END', 'સ્કેન સમાપ્ત કરો / આગળ વધો');
define('_XOOPS_SMARTY5_SCAN_MODE', 'સ્કેન મોડ');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4 પૂર્વશરતો)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 તૈયારી');
define('_XOOPS_SMARTY5_MODE_BOTH', 'બંને (ભલામણ કરેલ)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'ફોરવર્ડ-કમ્પેટિબલ ઓટો-ફિક્સ (બ્લોક ઇનહેરિટન્સ અને date_format) લાગુ કરવા માટે "Yes" પર ટિક કરો અને સ્કેન ચલાવો. વપરાશકર્તાએ કસ્ટમાઇઝ કરેલા ટેમ્પલેટનો પહેલાં *.preflight-bak માં બેકઅપ લેવાય છે.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'અપગ્રેડ સાથે આગળ વધતા પહેલાં Smarty 5 તૈયારી સ્કેન ચલાવો.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'જ્યાં સુધી ટેમ્પલેટમાં Smarty-4 સાથે અસંગત ટેગ્સ હોય જે રેન્ડર થશે નહીં, ત્યાં સુધી અપગ્રેડ શરૂ થઈ શકતું નથી.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'નીચેના ટેમ્પલેટમાં &lt;{php}&gt; / &lt;{include_php}&gt; ટેગ્સ છે જે Smarty 4 માં દૂર કરવામાં આવ્યા છે:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'PHP લોજિકને મોડ્યુલ કંટ્રોલરમાં ખસેડો અને પરિણામ ટેમ્પલેટમાં assign() કરો, અથવા Smarty પ્લગઇન રજિસ્ટર કરો. પછી ફરી સ્કેન કરો.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'ફરી સ્કેન કરો');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'હું સમજું છું કે ઉપર સૂચિબદ્ધ ટેમ્પલેટમાં Smarty-4 સાથે અસંગત ટેગ્સ છે જે રેન્ડર થશે નહીં, અને હું છતાં આગળ વધવાનું પસંદ કરું છું.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'અવરોધો છતાં આગળ વધો');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'કોઈ અવરોધ મળ્યો નથી — તમે અપગ્રેડ સાથે આગળ વધી શકો છો.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>તમારા ટેમ્પ્લેટ્સને Smarty 5 માટે તૈયાર કરવા</h3>

<p>XOOPS 2.7.x <strong>Smarty 4</strong> પર ચાલે છે. આ તૈયારી સ્કેન તમારી સાઇટને આજે Smarty 4 પર કાર્યરત રાખે છે અને ભવિષ્યના Smarty 5 એન્જિન માટે તૈયાર કરે છે, જેથી પછીથી કોઈ આશ્ચર્ય ન થાય:</p>
<ul>
<li><strong>અવરોધો</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) લાલ રંગમાં દર્શાવાય છે — અપગ્રેડ શરૂ થાય તે પહેલાં તેમને દૂર કરવા જરૂરી છે.</li>
<li><strong>ભવિષ્ય સાથે સુસંગત</strong> આઇટમ્સ (બ્લોક ઇનહેરિટન્સ, <code>date_format</code>) વિનંતી પર આપમેળે સુધારાય છે — પહેલાં બેકઅપ લેવાય છે, Smarty 4 પર આઉટપુટ સમાન રહે છે.</li>
<li><strong>મેન્યુઅલ ફેરફાર</strong> જરૂરી આઇટમ્સ (<code>{insert}</code>, <code>{make_nocache}</code>, લોકેલ તારીખ ફોર્મેટ, નેટિવ મોડિફાયર્સ) તમારા આયોજન માટે દર્શાવાય છે — ક્યારેય ચૂપચાપ ફરીથી લખાતી નથી.</li>
</ul>
EOT,
);
