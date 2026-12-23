<?php
/**
 * Two-factor management strings.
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

define('_US_2FAM_TITLE', 'Dvofaktorska avtentikacija');
define('_US_2FAM_PASSWORD', 'Vaše trenutno geslo');
define('_US_2FAM_ENABLE', 'Nastavi avtentikacijsko aplikacijo');
define('_US_2FAM_CONFIRM', 'Potrdi avtentikacijsko aplikacijo');
define('_US_2FAM_CHOOSE', 'Izberite, kako želite prejeti drugi korak: z avtentikacijsko aplikacijo ali s kodo po e-pošti.');
define('_US_2FAM_ENABLE_EMAIL', 'Uporabi kode po e-pošti');
define('_US_2FAM_EMAIL_HELP', 'Kode po e-pošti: ob vsaki prijavi se na %s pošlje šestmestna koda. Manj varno kot avtentikacijska aplikacija, saj lahko ta korak opravi vsakdo, ki lahko bere vašo e-pošto.');
define('_US_2FAM_EMAIL_STEP', 'Poslali smo šestmestno kodo na %s. Vnesite jo spodaj za potrditev. Veljavna je deset minut.');
define('_US_2FAM_CONFIRM_EMAIL', 'Potrdi kode po e-pošti');
define('_US_2FAM_CODE_HELP_EMAIL', 'Šestmestna koda iz e-poštnega sporočila, ki smo vam ga pravkar poslali.');
define('_US_2FAM_ENABLED_EMAIL', 'Kode po e-pošti so omogočene. Za spremembo vnesite trenutno geslo in kodo, poslano po e-pošti, ali obnovitveno kodo. Za zahtevo kode uporabite spodnji gumb.');
define('_US_2FAM_SEND', 'Pošlji mi kodo');
define('_US_2FAM_MANUAL', 'Ključ za ročno nastavitev');
define('_US_2FAM_SCAN', 'Koda QR za vašo avtentikacijsko aplikacijo');
define('_US_2FAM_STEP_APP', 'Potrebujete avtentikacijsko aplikacijo: deluje katera koli aplikacija ali upravitelj gesel, ki ustvarja časovno omejene enkratne kode (TOTP), na telefonu ali računalniku. Če je še nimate, najprej namestite tisto po lastni izbiri (npr. Google Authenticator, Microsoft Authenticator, Aegis ali FreeOTP).');
define('_US_2FAM_STEP_ADD', 'V aplikaciji dodajte račun: skenirajte to kodo QR ali izberite ročni vnos in vnesite ključ za nastavitev, prikazan spodaj.');
define('_US_2FAM_STEP_CODE', 'Aplikacija zdaj prikazuje šestmestno kodo, ki se spremeni vsakih 30 sekund. Vnesite trenutno prikazano kodo v spodnje polje in potrdite.');
define('_US_2FAM_CODE_HELP', 'Šestmestna koda, ki jo vaša avtentikacijska aplikacija prikazuje trenutno.');
define('_US_2FAM_HTTP', 'Ta povezava uporablja navaden HTTP. Vaše geslo, sejo, ključ za nastavitev in obnovitvene kode je mogoče prestreči. Kadar je mogoče, uporabljajte HTTPS.');
define('_US_2FAM_CODES', 'Te obnovitvene kode shranite zdaj');
define('_US_2FAM_CODES_HELP', 'Vsaka koda deluje enkrat. Te kode ne bodo prikazane znova. Hranite jih na varnem mestu, ločeno od tega računa.');
define('_US_2FAM_DISABLE', 'Onemogoči dvofaktorsko avtentikacijo');
define('_US_2FAM_REGENERATE', 'Zamenjaj obnovitvene kode');
define('_US_2FAM_ENABLED', 'Avtentikacijska aplikacija je nastavljena. Za spremembo vnesite trenutno geslo ter avtentikacijsko ali obnovitveno kodo.');
define('_US_2FAM_DISABLED', 'Dvofaktorska avtentikacija je onemogočena.');
define('_US_2FAM_PAUSED', 'Spletno mesto je začasno ustavilo dvofaktorske preverbe. Vaš faktor je ohranjen, možnost »zapomni si me« pa za nastavljene račune ostaja nedostopna.');
define('_US_2FAM_UNAVAILABLE', 'Nastavitev ali upravljanje dvofaktorske avtentikacije ni na voljo. Obrnite se na skrbnika spletnega mesta.');
define('_US_2FAM_STARTAGAIN', 'Nastavitev je potekla ali se je račun spremenil. Vnesite geslo za ponovni začetek nastavitve.');
define('_US_2FAM_BADPASSWORD', 'Vaše trenutno geslo ni bilo sprejeto.');
define('_US_2FAM_RESET', 'Ponastavi dvofaktorsko avtentikacijo tega uporabnika');
define('_US_2FAM_STATUS_NONE', 'Ni nastavljeno');
define('_US_2FAM_STATUS_TOTP', 'Avtentikacijska aplikacija nastavljena');
define('_US_2FAM_STATUS_EMAIL', 'Kode po e-pošti nastavljene');
define('_US_2FAM_STATUS_UNAVAILABLE', 'Stanje ni na voljo');
define('_US_2FAM_RESET_HELP', 'To onemogoči drugi faktor uporabnika, ne glede na nastavljeno metodo, ter prekliče njegove obnovitvene kode in piškotke »zapomni si me«. Obstoječe prijavljene seje ostanejo aktivne. Za potrditev vnesite svoje skrbniško geslo.');
define('_US_2FAM_RESET_DONE', 'Dvofaktorska avtentikacija uporabnika je bila ponastavljena.');
define('_US_2FAM_BACK', 'Nazaj na račun');
define('_US_2FAM_DONE', 'Dvofaktorska avtentikacija je omogočena.');
define('_US_2FAM_REPLACED', 'Prejšnje obnovitvene kode so bile preklicane.');
define('_US_2FAM_NOTICE_SUBJECT', '%s: dvofaktorska avtentikacija spremenjena');
define('_US_2FAM_NOTICE_BODY', 'Dvofaktorska avtentikacija ali obnovitvene kode vašega računa na %s so bile spremenjene z %s. Če to niste bili vi, se obrnite na skrbnika spletnega mesta.');
define('_US_2FAM_RESET_SUBJECT', '%s: skrbnik je ponastavil vašo dvofaktorsko avtentikacijo');
define('_US_2FAM_RESET_BODY', 'Skrbnik je onemogočil vaš drugi faktor in preklical njegove obnovitvene kode na %s z %s. Obstoječe prijavljene seje ostanejo aktivne. Prijavite se in znova nastavite dvofaktorsko avtentikacijo. Če je bilo to nepričakovano, se obrnite na skrbnika spletnega mesta.');
