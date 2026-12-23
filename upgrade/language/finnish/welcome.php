<?php

// _LANGCODE: fi
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Päivitys</h2>

<p>
<em>Päivitä</em> tutkii tämän XOOPS-asennuksen ja asentaa tarvittavat korjaustiedostot tehdäkseen siitä yhteensopivan 
uudella XOOPS-koodilla. Korjaukset voivat sisältää tietokannan muutoksia ja oletusasetusten lisäämistä uusille
kokoonpanokohteet, tiedosto- ja datapäivitykset ja paljon muuta.
Ohjattu toiminto tarkistaa jokaisen vaiheen sivustosi nykyistä tilaa vasten, joten aiemman version vaiheessa voi yhä olla tehtävää.
<p>
Jokaisen korjaustiedoston jälkeen päivitysohjelma ilmoittaa tilan ja odottaa syötteesi jatkuvan. klo
päivityksen lopussa ohjaus siirtyy järjestelmämoduulin päivitystoiminnolle.

<div class="alert alert-warning">
Kun päivitys on valmis, älä unohda:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> poista päivityskansio</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> päivittää muuttuneet moduulit</li>
</div>

EOT,
);

// ---- scaffolded for [finnish] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Minulla on ajantasainen varmuuskopio tietokannasta, mainfile.php-tiedostosta ja xoops_data-kansiosta, ja tiedän, miten se palautetaan.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Paikkaukset muuttavat tietokantaa ja tiedostoja suoraan, eikä niitä voi peruuttaa täältä. Tee ensin varmuuskopio ja jatka sitten valitsemalla alla oleva ruutu.');
