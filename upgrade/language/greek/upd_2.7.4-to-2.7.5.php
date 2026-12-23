<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Το %s ενημερώθηκε ώστε το Apache 2.4 να απαγορεύει την πρόσβαση σε αυτό όπως το Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Δεν ήταν δυνατή η εγγραφή του %s. Χρησιμοποιεί ακόμη τη σύνταξη του Apache 2.2, στην οποία το Apache 2.4 απαντά με σφάλμα διακομιστή αντί να απαγορεύσει την πρόσβαση. Αντικαταστήστε το με το xoops_data/.htaccess αυτής της έκδοσης.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Δεν ήταν δυνατή η αφαίρεση του παρωχημένου στοιχείου %s. Αφαιρέστε το χειροκίνητα ή διορθώστε τα δικαιώματα του καταλόγου του και δοκιμάστε ξανά.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Δεν ήταν δυνατή η επιθεώρηση του %s. Ελέγξτε τα δικαιώματα του αρχείου και του καταλόγου και δοκιμάστε ξανά.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Αρχειοθέτηση αχρησιμοποίητων αρχείων Bootstrap των θεμάτων');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Προαιρετικός καθαρισμός για τα xBootstrap5 και xSwatch5. Επιλέξτε το μόνο αν τα πρότυπα και οι προσαρμοσμένες σελίδες σας δεν φορτώνουν πλέον το Bootstrap από τους φακέλους των θεμάτων τους. Τα αναγνωρισμένα στάνταρ αρχεία θα μετακινηθούν σε φάκελο ανάκτησης μέσα στο xoops_data. Συνεχίστε για να τα αφήσετε στη θέση τους.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Φάκελος ανάκτησης: %s. Για να επαναφέρετε ένα αρχειοθετημένο αρχείο, αντιγράψτε το πίσω στην αντίστοιχη διαδρομή του θέματος.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Δεν ήταν δυνατή η ασφαλής αρχειοθέτηση του %s. Ελέγξτε ότι το xoops_data και ο κατάλογος του θέματος είναι εγγράψιμα και υποστηρίζουν σκληρούς συνδέσμους στο ίδιο σύστημα αρχείων.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Ο καθαρισμός του %s δεν ήταν δυνατό να ολοκληρωθεί. Ελέγξτε την εγγραφή που διατηρήθηκε στο %s πριν την επαναφέρετε χειροκίνητα.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Δεν ήταν δυνατή η ανάγνωση των ευρετηρίων του %1$s από το information_schema, επομένως το ευρετήριο για την αφαίρεση των ληγμένων διακριτικών σύνδεσης δεν μπόρεσε να ελεγχθεί ή να προστεθεί. Ελέγξτε το αρχείο καταγραφής σφαλμάτων της βάσης δεδομένων και ότι ο χρήστης της βάσης έχει δικαιώματα σε αυτόν τον πίνακα και δοκιμάστε ξανά· η αναβάθμιση δεν μπορεί να ολοκληρωθεί μέχρι να μπορεί να διαβάσει τα ευρετήρια, ακόμη κι αν προσθέσετε μόνοι σας το ευρετήριο (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Δεν ήταν δυνατή η προσθήκη του ευρετηρίου για την αφαίρεση των ληγμένων διακριτικών σύνδεσης στο %1$s. Προσθέστε το μόνοι σας και δοκιμάστε ξανά: %2$s');
