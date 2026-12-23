<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Δεν ήταν δυνατή η ανάγνωση του information_schema για τον έλεγχο του πίνακα user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Δεν ήταν δυνατή η ανάγνωση του information_schema· ο πίνακας user_2fa δεν δημιουργήθηκε');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Δεν ήταν δυνατή η ανάγνωση του πίνακα config για τον έλεγχο της προτίμησης twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Δεν ήταν δυνατή η ανάγνωση του πίνακα configoption για τον έλεγχο των επιλογών twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Δεν ήταν δυνατή η ανάγνωση του πίνακα config· η προτίμηση twofactor_mode δεν εισήχθη');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Η γραμμή της προτίμησης twofactor_mode δεν βρέθηκε μετά την εισαγωγή της');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Δεν ήταν δυνατή η ανάγνωση του πίνακα configoption· οι επιλογές twofactor_mode δεν εισήχθησαν');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Δεν ήταν δυνατή η ανάγνωση του πίνακα smiles για τον έλεγχο των emoticons του SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Δεν ήταν δυνατός ο έλεγχος των προτιμήσεων Επεξεργαστών');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Οι προτιμήσεις Επεξεργαστών δεν εισήχθησαν');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Δεν βρέθηκε η προτίμηση %s για τις επιλογές της');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Η κατηγορία προτιμήσεων %d χρησιμοποιείται ήδη από άλλη κατηγορία· οι προτιμήσεις Επεξεργαστών χρειάζονται αυτό το ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Δεν ήταν δυνατή η απόκτηση του κλειδώματος μετάβασης %s· επαναλάβετε την αναβάθμιση');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Δεν ήταν δυνατή η αποδέσμευση του κλειδώματος μετάβασης %s');
