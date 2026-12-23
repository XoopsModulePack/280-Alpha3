<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Ετοιμότητα XOOPS για Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Μη αντιστοιχία διακριτικού ασφαλείας — το αίτημα αγνοήθηκε. Επαναλάβετε τη σάρωση και δοκιμάστε ξανά.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Δεν σαρώθηκαν πρότυπα — ο κατάλογος ή η επέκταση δεν ήταν έγκυρα. Δεν καταγράφηκε τίποτα· διορθώστε το και επαναλάβετε τη σάρωση.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Ετοιμότητα για Smarty 5 — Αποτελέσματα Σάρωσης');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Κανόνας');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Επίπεδο');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Αντιστοιχία');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Αρχείο');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Πλήθος Διορθώσεων');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Δεν είναι εγγράψιμο — διορθώστε τα δικαιώματα του αρχείου για αυτόματη επιδιόρθωση.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Συμβατό προς τα εμπρός — μπορεί να διορθωθεί αυτόματα (έγκυρο σε Smarty 4 και 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Εμπόδιο Smarty 4 — δεν θα μεταγλωττιστεί. Μετακινήστε τη λογική PHP στον ελεγκτή της ενότητας και κάντε assign() το αποτέλεσμα ή καταχωρίστε ένα πρόσθετο.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Πιθανός κυριολεκτικός κώδικας (π.χ. ενσωματωμένο JS/ASP) — ελέγξτε· δεν διορθώνεται αυτόματα.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Απαιτείται χειροκίνητη επεξεργασία πριν το Smarty 5 — δεν διορθώνεται αυτόματα.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Περίληψη Ετοιμότητας για Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Αρχεία που ελέγχθηκαν');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Εμπόδια Smarty 4 (πρέπει να διορθωθούν)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Συμβατά προς τα εμπρός (αυτόματη διόρθωση)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Χειροκίνητη επεξεργασία (προγραμματίστε για Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Ετοιμότητα για Smarty 5 — Εφαρμοσμένες Επιδιορθώσεις');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Αντίγραφο ασφαλείας');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Επιλογές Επανασάρωσης');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Εκτέλεση Σάρωσης');
define('_XOOPS_SMARTY5_SCANNER_END', 'Τέλος σάρωσης / συνέχεια');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Λειτουργία σάρωσης');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (προαπαιτούμενα 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Ετοιμότητα για Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Και τα δύο (συνιστάται)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Επιλέξτε «Ναι» και εκτελέστε τη σάρωση για να εφαρμόσετε τις αυτόματες διορθώσεις συμβατότητας προς τα εμπρός (κληρονομικότητα μπλοκ και date_format). Τα πρότυπα που έχουν προσαρμοστεί από τον χρήστη αντιγράφονται πρώτα στο *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Εκτελέστε τη σάρωση ετοιμότητας για Smarty 5 πριν συνεχίσετε με την αναβάθμιση.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Η αναβάθμιση δεν μπορεί να ξεκινήσει όσο τα πρότυπα περιέχουν ετικέτες ασύμβατες με το Smarty 4 που δεν θα αποδοθούν.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Τα παρακάτω πρότυπα περιέχουν ετικέτες &lt;{php}&gt; / &lt;{include_php}&gt; που αφαιρέθηκαν στο Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Μετακινήστε τη λογική PHP στον ελεγκτή της ενότητας και κάντε assign() το αποτέλεσμα στο πρότυπο ή καταχωρίστε ένα πρόσθετο Smarty. Έπειτα επαναλάβετε τη σάρωση.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Επανασάρωση');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Κατανοώ ότι τα πρότυπα που αναφέρονται παραπάνω περιέχουν ετικέτες ασύμβατες με το Smarty 4 που δεν θα αποδοθούν και επιλέγω να συνεχίσω παρ\' όλα αυτά.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Συνέχεια παρά τα εμπόδια');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Δεν βρέθηκαν εμπόδια — μπορείτε να συνεχίσετε με την αναβάθμιση.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Προετοιμασία των προτύπων σας για το Smarty 5</h3>

<p>Το XOOPS 2.7.x τρέχει σε <strong>Smarty 4</strong>. Αυτή η σάρωση ετοιμότητας διατηρεί τον ιστότοπό σας λειτουργικό στο Smarty 4 σήμερα, ενώ τον προετοιμάζει για μια μελλοντική μηχανή Smarty 5, χωρίς εκπλήξεις αργότερα:</p>
<ul>
<li>Τα <strong>Εμπόδια</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) αναφέρονται με κόκκινο — πρέπει να αφαιρεθούν πριν ξεκινήσει η αναβάθμιση.</li>
<li>Τα στοιχεία <strong>συμβατά προς τα εμπρός</strong> (κληρονομικότητα μπλοκ, <code>date_format</code>) διορθώνονται αυτόματα κατόπιν αιτήματος — με προηγούμενο αντίγραφο ασφαλείας και πανομοιότυπο αποτέλεσμα στο Smarty 4.</li>
<li>Τα στοιχεία που απαιτούν <strong>χειροκίνητη επεξεργασία</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, μορφές ημερομηνίας ανά γλώσσα, εγγενείς τροποποιητές) αναφέρονται για να τα προγραμματίσετε — δεν ξαναγράφονται ποτέ σιωπηρά.</li>
</ul>
EOT,
);
