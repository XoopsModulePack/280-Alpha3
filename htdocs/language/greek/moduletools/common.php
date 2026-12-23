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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Υποστήριξη βιβλιοθήκης GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Έκδοση βιβλιοθήκης GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Απενεργοποιημένη</span> (Δεν υπάρχουν διαθέσιμες μικρογραφίες)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Ενεργοποιημένη</span> (Διαθέσιμες μικρογραφίες)');
$define('_CO_MTOOLS_IMAGEINFO', 'Κατάσταση διακομιστή');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Μέγιστο επιτρεπόμενο μέγεθος post (οδηγία post_max_size στο php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Μέγιστο επιτρεπόμενο μέγεθος ανεβάσματος (οδηγία upload_max_filesize στο php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Όριο μνήμης (οδηγία memory_limit στο php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Έκδοση meta των λήψεων:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>ΑΝΕΝΕΡΓΟ</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ΕΝΕΡΓΟ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Διαδρομή διακομιστή προς τη ρίζα του XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Κατάσταση ανεβασμάτων διακομιστή: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Πληροφορίες από το αρχείο ini της PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Σημείωση. Η διαδρομή ανεβάσματος *ΠΡΕΠΕΙ* να περιέχει την πλήρη διαδρομή διακομιστή του φακέλου ανεβασμάτων σας.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Εκτύπωση</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Δημιουργία PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Η ενημέρωση απέτυχε - δεν ήταν δυνατή η μετονομασία του πεδίου \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Η ενημέρωση απέτυχε - δεν ήταν δυνατή η προσθήκη νέων πεδίων');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Η ενημέρωση απέτυχε - δεν ήταν δυνατή η μετονομασία του πίνακα \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Δεν ήταν δυνατή η δημιουργία στήλης στη βάση δεδομένων : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Αυτή η ενότητα απαιτεί XOOPS %s+ (εγκατεστημένη έκδοση: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Αυτή η ενότητα απαιτεί PHP έκδοση %s+ (εγκατεστημένη έκδοση: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Δεν ήταν δυνατή η αφαίρεση των ετικετών από την ενότητα Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Οι φάκελοι ανεβασμάτων διαγράφηκαν');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Δεν ήταν δυνατή η διαγραφή του καταλόγου %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Δεν ήταν δυνατή η διαγραφή του %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Δεν ήταν δυνατή η φόρτωση του πρόσθετου');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Επιστροφή στη διαχείριση του ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Επισκόπηση');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Αποποίηση ευθύνης');
$define('_CO_MTOOLS_' . 'LICENSE', 'Άδεια χρήσης');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Υποστήριξη');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Δημιουργία δοκιμαστικών δεδομένων');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Αριθμός εγγραφών');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Γλώσσα');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Σπόρος γεννήτριας (προαιρετικό)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Προσθήκη');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Αντικατάσταση');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'δεν υπάρχει γεννήτρια κειμένου για αυτή τη γλώσσα');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Μη έγκυρες επιλογές δημιουργίας.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Μη έγκυρη ή ληγμένη φόρμα. Ανοίξτε ξανά τη φόρμα.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Η αντικατάσταση διαγράφει όλες τις υπάρχουσες γραμμές σε αυτούς τους πίνακες.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Αυτές οι εγγραφές δεν μπορούν να αναιρεθούν.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Επιβεβαίωση αντικατάστασης');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Δημιουργήθηκαν %d γραμμές με σπόρο %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Δεν άλλαξε καμία γραμμή. Δεν ήταν δυνατή η αντιγραφή των δειγμάτων ανεβασμάτων στο %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Ελέγξτε αυτές τις ολοκληρωμένες εγγραφές αρχείων σε σχέση με το αντίγραφο ασφαλείας πριν από την εισαγωγή και επαναφέρετέ τα αν χρειάζεται: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Σύνολο δεδομένων');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'γραμμές');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Εισαγωγή δειγματικών δεδομένων');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Εξαγωγή πινάκων σε YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Οι εξαγωγές αποθηκεύονται σε δημόσιο φάκελο της ενότητας και πρέπει να περιέχουν μόνο δειγματικά δεδομένα.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Ετικέτα εξαγωγής (προαιρετικό)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Διαγραφή αυτού του συνόλου δεδομένων');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Μη έγκυρη ή ληγμένη φόρμα. Ανοίξτε ξανά τη φόρμα.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Μόνο μια τοπική εξαγωγή μπορεί να διαγραφεί.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Διαγραφή του %s και των δικών του ανεβασμάτων;');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Εισαγωγή του %s; Αυτό διαγράφει ΟΛΑ τα τρέχοντα δεδομένα της ενότητας. Οι αλλαγές MyISAM δεν μπορούν να αναιρεθούν.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Το δείγμα χρησιμοποιεί την έκδοση ενότητας %s. Η εγκατεστημένη έκδοση είναι %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Αυτό το σύνολο δεν έχει ανεβάσματα. Τα αναφερόμενα αρχεία ενδέχεται να λείπουν.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Επιβεβαίωση');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Το σύνολο δεδομένων αφαιρέθηκε.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Επανάληψη διαγραφής του');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Εισαγωγή δειγματικών δεδομένων (θα διαγράψει ΟΛΑ τα τρέχοντα δεδομένα)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Θέλετε σίγουρα να εισαγάγετε δειγματικά δεδομένα; (Θα διαγραφούν ΟΛΑ τα τρέχοντα δεδομένα)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Τα δειγματικά δεδομένα εισήχθησαν επιτυχώς');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Οι γραμμές δειγματικών δεδομένων εισήχθησαν, αλλά δεν ήταν δυνατή η αντιγραφή αυτών των φακέλων (η αντιγραφή αρχείων απαιτεί webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Εξαγωγή πινάκων σε YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Η εξαγωγή πινάκων σε YAML ολοκληρώθηκε επιτυχώς');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Εκκαθάριση δειγματικών δεδομένων');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Τα δειγματικά δεδομένα εκκαθαρίστηκαν');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Θέλετε σίγουρα να εκκαθαρίσετε τα δειγματικά δεδομένα; (Θα διαγραφούν ΟΛΑ τα τρέχοντα δεδομένα)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Εξαγωγή σχήματος ΒΔ σε YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Η εξαγωγή του σχήματος ΒΔ σε YAML ολοκληρώθηκε με επιτυχία');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ΣΦΑΛΜΑ: Η εξαγωγή του σχήματος ΒΔ σε YAML απέτυχε');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Εμφάνιση κουμπιού δειγμάτων;');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Αν ναι, το κουμπί "Προσθήκη δειγματικών δεδομένων" θα είναι ορατό στον διαχειριστή. Στην πρώτη εγκατάσταση η προεπιλογή είναι Ναι.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Απόκρυψη των κουμπιών εισαγωγής');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Εμφάνιση των κουμπιών εισαγωγής');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Η εισαγωγή δειγματικών δεδομένων απέτυχε');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Επιβεβαίωση');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Περιήγηση στα στοιχεία αλφαβητικά</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Άλλο');
$define('_CO_MTOOLS_' . 'ALL', 'Όλα');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Δικαιώματα πρόσβασης');
$define('_CO_MTOOLS_' . 'ACTION', 'Ενέργεια');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Ενεργά δικαιώματα');
$define('_CO_MTOOLS_' . 'BADMIN', 'Διαχείριση μπλοκ');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Περιγραφή');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Κέντρο στη μέση');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Κέντρο αριστερά');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Κέντρο δεξιά');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Αριστερά');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Δεξιά');
$define('_CO_MTOOLS_' . 'SIDE', 'Στοίχιση');
$define('_CO_MTOOLS_' . 'TITLE', 'Τίτλος');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Ορατό');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Ορατό σε');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Βάρος');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Δικαιώματα');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Διαχείριση μπλοκ');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Διαχείριση μπλοκ/ομάδων');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Διαχείριση');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Προσθήκη νέου μπλοκ');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Επεξεργασία μπλοκ');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Κλωνοποίηση μπλοκ');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Ομάδες διαχείρισης');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Χρόνος προσωρινής μνήμης');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Διαχείριση μπλοκ');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Η ενημέρωση ολοκληρώθηκε');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Διαχείριση προτύπων');
$define('_CO_MTOOLS_' . 'GENERATE', 'Δημιουργία');
$define('_CO_MTOOLS_' . 'FILENAME', 'Όνομα αρχείου');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Μετεγκατάσταση');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Ο φάκελος "%s" υπάρχει');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Ο φάκελος "%s" δεν υπάρχει. Δημιουργήστε τον συγκεκριμένο φάκελο με CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Εμφάνιση κουμπιού εργαλείων ανάπτυξης;');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Αν ναι, η καρτέλα "Μετεγκατάσταση" και άλλα εργαλεία ανάπτυξης θα είναι ορατά στον διαχειριστή.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Σχόλια χρηστών');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Η βάση δεδομένων μετεγκαταστάθηκε στο τρέχον σχήμα.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Προειδοποίηση! Αυτό προορίζεται μόνο για προγραμματιστές. Επιβεβαιώστε την εγγραφή του αρχείου σχήματος από την τρέχουσα βάση δεδομένων.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Το τρέχον αρχείο σχήματος γράφτηκε');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Νέα έκδοση: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Διαθέσιμο</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Μη διαθέσιμο</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Θα έπρεπε να έχει δικαίωμα ( %d ), αλλά έχει ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Δημιουργία φακέλου');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Ορισμός δικαιώματος');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Ο κατάλογος δημιουργήθηκε');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Ο κατάλογος δεν μπορεί να δημιουργηθεί');
$define('_CO_MTOOLS_' . 'PERMSET', 'Το δικαίωμα ορίστηκε');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Το δικαίωμα δεν μπορεί να οριστεί');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Το αρχείο αντιγράφηκε');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Το αρχείο δεν μπορεί να αντιγραφεί');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'ΕΞΩΤΕΡΙΚΗ ρύθμιση εικόνων');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Πλάτος προβολής εικόνας');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Πλάτος προβολής της εικόνας');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Ύψος προβολής εικόνας');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Ύψος προβολής της εικόνας');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- ΕΞΩΤΕΡΙΚΗ ρύθμιση εικόνων ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Διαδρομή ανεβάσματος εικόνων');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Διαδρομή για το ανέβασμα εικόνων');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Μέγεθος αρχείου εικόνας (σε byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Το μέγιστο μέγεθος αρχείου της εικόνας (σε byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Στατιστικά ενότητας');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Κατηγορίες:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Στοιχεία');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Μη δημοσιευμένα');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Δημοσιευμένα');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Απορριφθέντα');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Υποβληθέντα');

$define('_CO_MTOOLS_ERROR403', 'Δεν επιτρέπεται να δείτε αυτή τη σελίδα!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Αριθμός χαρακτήρων για την περικοπή του πεδίου μεγάλου κειμένου');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Ορίστε τον μέγιστο αριθμό χαρακτήρων για την περικοπή των πεδίων μεγάλου κειμένου');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Θέλετε σίγουρα να διαγράψετε αυτό το μπλοκ;');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Κλωνοποίηση');
$define('_CO_MTOOLS_CLONE_DSC', 'Η κλωνοποίηση μιας ενότητας δεν ήταν ποτέ τόσο εύκολη! Απλώς πληκτρολογήστε το όνομα που θέλετε και πατήστε το κουμπί υποβολής!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Κλωνοποίηση του %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Επιλέξτε όνομα για τη νέα ενότητα');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Μη χρησιμοποιείτε ειδικούς χαρακτήρες! <br>Μην επιλέξετε υπάρχον όνομα καταλόγου ενότητας ή όνομα πίνακα βάσης δεδομένων!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ΣΦΑΛΜΑ: Μη έγκυρο όνομα ενότητας, δοκιμάστε άλλο!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ΣΦΑΛΜΑ: Το όνομα ενότητας χρησιμοποιείται ήδη, δοκιμάστε άλλο!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Συγχαρητήρια! Το %s δημιουργήθηκε επιτυχώς!<br>Ίσως θελήσετε να κάνετε αλλαγές στα αρχεία γλώσσας.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Προσοχή, δεν ήταν δυνατή η δημιουργία του λογοτύπου της νέας ενότητας. Τροποποιήστε χειροκίνητα το assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Λυπούμαστε, η δημιουργία του νέου κλώνου απέτυχε. Ίσως χρειάζεται να ορίσετε προσωρινά δικαιώματα εγγραφής (CHMOD 777) στον φάκελο \'modules\' και να δοκιμάσετε ξανά.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Δημιουργία σήμανσης Schema μέσω JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Προσθέστε δομημένα δεδομένα στην ενότητά σας, ώστε οι μηχανές αναζήτησης να κατανοούν καλύτερα το περιεχόμενο της ιστοσελίδας σας');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Το αποθετήριο δεν βρέθηκε: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Η δημοσιευμένη έκδοση δεν βρέθηκε: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Δεν ήταν δυνατή η μετονομασία του φακέλου ανεβασμάτων, μετονομάστε τον χειροκίνητα');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'Το TCPDF για XOOPS δεν είναι εγκατεστημένο στο /class/libraries/vendor/tecnickcom/tcpdf/ <br> Διαβάστε το /docs/readme.txt ή κάντε κλικ στην καρτέλα Βοήθεια για να μάθετε πώς να το αποκτήσετε!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Η εξαγωγή απέτυχε και δεν εξήχθη τίποτα: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Η εξαγωγή του σχήματος της βάσης δεδομένων δεν είναι διαθέσιμη.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Δεν ήταν δυνατή η αποθήκευση των δικαιωμάτων των μπλοκ και δεν ήταν δυνατή η επαναφορά των προηγούμενων δικαιωμάτων. Ελέγξτε τα δικαιώματα των μπλοκ.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Δεν ήταν δυνατή η αποθήκευση των δικαιωμάτων των μπλοκ· τα προηγούμενα δικαιώματα διατηρήθηκαν.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Οριστικοποιημένοι πίνακες: %s. Ολοκληρωμένες εγγραφές αρχείων: %s. Επαναλάβετε την αντιγραφή των φακέλων που απέτυχαν ή επαναφέρετε τα αναφερόμενα δεδομένα και αρχεία από το αντίγραφο ασφαλείας πριν από την εισαγωγή. Αφαιρέστε τα αρχεία που δημιουργήθηκαν πρόσφατα.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Η ενότητα δεν έχει δειγματικό αρχείο δικαιωμάτων· τα δικαιώματά της έμειναν αμετάβλητα.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Παραλείφθηκαν μη έγκυρες γραμμές δικαιωμάτων: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Οι πίνακες άλλαξαν χωρίς συναλλαγή, επειδή %s: μια αποτυχία δεν θα μπορούσε να έχει αναιρεθεί.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Το δειγματικό αρχείο δικαιωμάτων περιέχει εκχωρήσεις για περισσότερες από μία ενότητες, γι\' αυτό παραλείφθηκε· τα δικαιώματα της ενότητας έμειναν αμετάβλητα.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Δεν ήταν δυνατή η πλήρης ανάγνωση των ξένων κλειδιών που αναφέρονται στο %s. Ελέγξτε αν η διαγραφή γραμμών επηρέασε άλλους πίνακες.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Το δειγματικό αρχείο δικαιωμάτων δεν περιέχει καμία έγκυρη εκχώρηση, γι\' αυτό παραλείφθηκε· τα δικαιώματα της ενότητας έμειναν αμετάβλητα.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Ορισμένα δικαιώματα μπλοκ αποθηκεύτηκαν και άλλα δεν ήταν δυνατό να αποθηκευτούν· εκείνα τα μπλοκ διατήρησαν τα προηγούμενα δικαιώματά τους. Ελέγξτε τα δικαιώματα των μπλοκ.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Το μπλοκ διαγράφηκε, αλλά δεν ήταν δυνατή η αφαίρεση των δικαιωμάτων του. Ελέγξτε τα δικαιώματα των μπλοκ.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Ένας webmaster πρέπει να εξαγάγει το αναφερόμενο αρχείο %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Το όνομα ή η επέκταση του αρχείου στο %s δεν επιτρέπεται. Διορθώστε την αναφορά πριν από την εξαγωγή.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Λείπει αρχείο στο %s. Τοποθετήστε εκεί το αρχείο ή διαγράψτε την εγγραφή που αναφέρεται σε αυτό και μετά εξαγάγετε ξανά.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Το αρχείο %s καταλήγει εκτός του φακέλου ανεβασμάτων της ενότητας. Τοποθετήστε το μέσα σε αυτόν τον φάκελο.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Το αρχείο ή ο φάκελος ανεβασμάτων για το %s είναι σύνδεσμος. Χρησιμοποιήστε κανονικό αρχείο και φάκελο.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Ο προορισμός εξαγωγής για το %s δεν είναι ασφαλής. Ελέγξτε τον κατάλογο δειγμάτων και τους συνδέσμους του.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Δεν είναι δυνατή η δημιουργία του φακέλου εξαγωγής για το %s. Ελέγξτε τα δικαιώματα καταλόγου και τον διαθέσιμο χώρο.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Δεν είναι δυνατή η ανάγνωση ή η αντιγραφή του %s. Ελέγξτε τα δικαιώματα αρχείου και τον διαθέσιμο χώρο.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Το άθροισμα ελέγχου για το %s άλλαξε κατά την εξαγωγή. Περιμένετε να ολοκληρωθούν οι ενημερώσεις αρχείων και δοκιμάστε ξανά.');
