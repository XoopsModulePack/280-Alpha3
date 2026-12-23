<?php

// _LANGCODE: nl
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Upgradeprogramma</h2>

<p>
<em>Upgraden</em> zal deze XOOPS-installatie onderzoeken en eventuele benodigde patches aanbrengen om deze compatibel te maken 
met de nieuwe XOOPS-code. Patches kunnen databasewijzigingen omvatten, waarbij standaardinstellingen voor nieuwe worden toegevoegd
configuratie-items, bestands- en gegevensupdates en meer.
De wizard controleert elke stap aan de hand van de huidige staat van uw site, dus de stap van een eerdere versie kan nog werk te doen hebben.
<p>
Na elke patch rapporteert de upgrader de status en wacht tot uw invoer doorgaat. Bij de
einde van de upgrade, gaat de controle over naar de updatefunctie van de systeemmodule.

<div class="alert alert-warning">
Zodra de upgrade is voltooid, vergeet dan niet het volgende te doen:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> verwijder de upgrademap</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> update alle modules die zijn gewijzigd</li>
</div>

EOT,
);

// ---- scaffolded for [dutch] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Ik heb een actuele back-up van de database, mainfile.php en de map xoops_data en weet hoe ik die kan terugzetten.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'De patches wijzigen de database en bestanden ter plekke en kunnen van hieruit niet ongedaan worden gemaakt. Maak eerst een back-up en vink daarna het vakje hieronder aan om door te gaan.');
