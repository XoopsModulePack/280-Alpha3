<?php

// _LANGCODE: cs
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Upgrade</h2>

<p>
<em>Upgrade</em> prozkoumá tuto instalaci XOOPS a použije všechny potřebné opravy, aby byla kompatibilní 
s novým kódem XOOPS. Záplaty mohou zahrnovat změny databáze, přidání výchozích nastavení pro nové
konfigurační položky, aktualizace souborů a dat a další.
Průvodce kontroluje každý krok podle aktuálního stavu vašeho webu, takže krok z dřívější verze může stále vyžadovat práci.
<p>
Po každé opravě upgrade ohlásí stav a počká na pokračování vašeho vstupu. na
na konci upgradu přejde řízení na funkci aktualizace systémového modulu.

<div class="alert alert-warning">
Po dokončení upgradu nezapomeňte:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> odstranit složku upgradu</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> aktualizovat všechny moduly, které se změnily</li>
</div>

EOT,
);

// ---- scaffolded for [czech] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Mám aktuální zálohu databáze, souboru mainfile.php a složky xoops_data a vím, jak ji obnovit.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Záplaty mění databázi a soubory přímo na místě a odsud je nelze vrátit zpět. Nejprve proveďte zálohu a poté pokračujte zaškrtnutím políčka níže.');
