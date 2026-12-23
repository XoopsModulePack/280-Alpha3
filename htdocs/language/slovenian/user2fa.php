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
define('_US_2FA_TITLE', 'Drugi korak');
define('_US_2FA_PROMPT', 'Vnesite kodo iz svoje avtentikacijske aplikacije');
define('_US_2FA_CODE', 'Overitvena koda');
define('_US_2FA_PROMPT_EMAIL', 'Poslali smo šestmestno kodo na %s. Vnesite jo spodaj.');
define('_US_2FA_CODE_EMAIL', 'Koda iz vašega e-poštnega sporočila');
define('_US_2FA_SEND', 'Pošlji novo kodo');
define('_US_2FA_SENT', 'Nova koda je bila poslana na %s. Veljavna je deset minut.');
define('_US_2FA_SEND_WAIT', 'Koda je bila poslana pred manj kot minuto. Preverite mapo prejeto in vsiljeno pošto, preden zahtevate novo.');
define('_US_2FA_SEND_FAILED', 'Kode trenutno ni bilo mogoče poslati. Poskusite znova čez trenutek ali uporabite obnovitveno kodo.');
define('_US_2FA_EMAIL_SUBJECT', '%s: vaša prijavna koda');
define('_US_2FA_EMAIL_BODY', 'Vaša prijavna koda za %s je:

%s

Veljavna je %d minut in deluje enkrat. Če tega niste zahtevali, to sporočilo prezrite in razmislite o spremembi gesla.');
define('_US_2FA_RECOVERY', 'Namesto tega uporabi obnovitveno kodo');
define('_US_2FA_RECOVERY_HINT', 'Vsaka obnovitvena koda deluje enkrat. Njena uporaba vam pošlje e-poštno sporočilo.');
define('_US_2FA_SUBMIT', 'Nadaljuj');
define('_US_2FA_STARTAGAIN', 'Ta prijava je potekla ali bila prekinjena. Začnite znova.');
define('_US_2FA_BACKTOLOGIN', 'Nazaj na prijavni obrazec');
define('_US_2FA_BADCODE', 'Ta koda ni bila sprejeta.');
define('_US_2FA_LOCKED', 'Preveč poskusov. Drugi korak je zaklenjen za petnajst minut; obnovitvena koda še vedno deluje.');
define('_US_2FA_UNAVAILABLE', 'Drugi korak trenutno ni na voljo. Obnovitvena koda še vedno deluje, ali pa se obrnite na skrbnika spletnega mesta.');
define('_US_2FA_REQUIRED', 'Ta račun ima omogočeno dvofaktorsko avtentikacijo. Prijavite se prek prijavne strani spletnega mesta.');
define('_US_2FA_HTTP_LOGIN', 'To pojavno okno ne more dokončati dvofaktorske prijave prek HTTP, ker bi bilo vaše geslo poslano nešifrirano. Namesto tega uporabite prijavo na spletnem mestu ali prosite skrbnika, naj omogoči HTTPS za spletno mesto.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: drugi korak zaklenjen');
define('_US_2FA_LOCKED_MAIL_BODY', 'Za vaš račun na %s je bilo z %s vnesenih pet napačnih kod drugega koraka. Drugi korak je zaklenjen za petnajst minut. Če to niste bili vi, spremenite geslo.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: uporabljena je bila obnovitvena koda');
define('_US_2FA_RECOVERY_MAIL_BODY', 'Obnovitvena koda je bila uporabljena za prijavo v vaš račun na %s z %s. Ta koda ne deluje več. Če to niste bili vi, spremenite geslo in ponastavite svoje obnovitvene kode.');
