<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Διαχείριση Μενού');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Επιστροφή στη Λίστα Μενού');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Προβολή Κατηγορίας');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Συμβουλές:</strong><ul><li>Χρησιμοποιήστε γλωσσικές σταθερές (π.χ. MENUS_HOME) ως τίτλους, ώστε να μπορούν να μεταφραστούν.</li><li>Δημιουργήστε ένα προσαρμοσμένο menus.php στον φάκελο της γλώσσας σας για να παρακάμψετε τις τιμές των σταθερών.</li><li>Σύρετε τα στοιχεία για να αλλάξετε τη σειρά τους. Υποστηρίζεται ένθεση έως και 3 επιπέδων.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Ενεργό');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Ενεργοποιημένο');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Απενεργοποιημένο');
define('_AM_SYSTEM_MENUS_SAVED', 'Η αποθήκευση ολοκληρώθηκε με επιτυχία');
define('_AM_SYSTEM_MENUS_DELETED', 'Η διαγραφή ολοκληρώθηκε με επιτυχία');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Η σειρά αποθηκεύτηκε');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Λίστα Κατηγοριών');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Λίστα Στοιχείων');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Προσθήκη Κατηγορίας');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Επεξεργασία Κατηγορίας');
define('_AM_SYSTEM_MENUS_DELCAT', 'Διαγραφή Κατηγορίας');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Τίτλος Κατηγορίας');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Εδώ μπορεί να χρησιμοποιηθεί το όνομα μιας γλωσσικής σταθεράς (π.χ. MENUS_HOME), ώστε η ετικέτα να είναι μεταφράσιμη.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Πρόθεμα (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Προαιρετικός κώδικας που εμφανίζεται πριν από τον τίτλο της κατηγορίας, όπως ένα εικονίδιο Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Επίθημα (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Προαιρετικός κώδικας που εμφανίζεται μετά τον τίτλο της κατηγορίας.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Σύνδεσμος για την ίδια την κατηγορία, όπως «index.php» ή μια απόλυτη διεύθυνση URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Προορισμός Συνδέσμου');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Θέση');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Είστε βέβαιοι ότι θέλετε να διαγράψετε την κατηγορία «%s» και όλα τα στοιχεία της;');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Προσθήκη Στοιχείου');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Επεξεργασία Στοιχείου');
define('_AM_SYSTEM_MENUS_DELITEM', 'Διαγραφή Στοιχείου');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Τίτλος Στοιχείου');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Εδώ μπορεί να χρησιμοποιηθεί το όνομα μιας γλωσσικής σταθεράς, ώστε η ετικέτα να είναι μεταφράσιμη.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Πρόθεμα (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Προαιρετικός κώδικας που εμφανίζεται πριν από τον τίτλο του στοιχείου, όπως ένα εικονίδιο Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Επίθημα (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Προαιρετικός κώδικας που εμφανίζεται μετά τον τίτλο του στοιχείου. Υποστηρίζει το σύμβολο κράτησης θέσης <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Προορισμός Συνδέσμου');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Θέση');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Γονικό Στοιχείο');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Κατηγορία');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Είστε βέβαιοι ότι θέλετε να διαγράψετε το στοιχείο «%s» και τα υποστοιχεία του;');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Ίδιο παράθυρο');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Νέο παράθυρο');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Ομάδες που μπορούν να βλέπουν αυτή την κατηγορία');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Οι χρήστες πρέπει να έχουν πρόσβαση στην κατηγορία για να γίνει ορατό οποιοδήποτε από τα στοιχεία της.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Ομάδες που μπορούν να βλέπουν αυτό το στοιχείο');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Τα δικαιώματα του στοιχείου ελέγχονται μετά το δικαίωμα της γονικής κατηγορίας.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Οι αλλαγές του μενού αποθηκεύτηκαν, αλλά τα δικαιώματα ομάδων δεν ήταν δυνατό να αποθηκευτούν. Ελέγξτε ποιες ομάδες έχουν πρόσβαση.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Η κατηγορία δεν βρέθηκε');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Δεν είναι δυνατή η διαγραφή προστατευμένης κατηγορίας');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Δεν είναι δυνατή η ενεργοποίηση: η κατηγορία είναι ανενεργή');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Το στοιχείο δεν βρέθηκε');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Δεν είναι δυνατή η διαγραφή προστατευμένου στοιχείου');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Επιλέχθηκε μη έγκυρο γονικό στοιχείο');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Δεν είναι δυνατός ο ορισμός γονικού στοιχείου: θα δημιουργούσε κυκλική αναφορά');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Υπέρβαση του μέγιστου βάθους ένθεσης (3 επίπεδα)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Δεν είναι δυνατή η ενεργοποίηση: το γονικό στοιχείο είναι ανενεργό');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Δεν υπάρχουν στοιχεία υπομενού σε αυτή την κατηγορία.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Ενεργοποιήστε αυτό το στοιχείο πριν το επεξεργαστείτε');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Ενεργοποιήστε αυτό το στοιχείο πριν το διαγράψετε');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
