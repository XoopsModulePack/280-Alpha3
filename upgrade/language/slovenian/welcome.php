<?php

// _LANGCODE: sl
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Nadgradnja</h2>

<p>
<em>Nadgradnja</em> bo pregledal to namestitev XOOPS in uporabil vse potrebne popravke, da bo združljiva 
z novo kodo XOOPS. Popravki lahko vključujejo spremembe baze podatkov, dodajanje privzetih nastavitev za novo
konfiguracijski elementi, posodobitve datotek in podatkov itd.
Čarovnik preveri vsak korak glede na trenutno stanje vašega spletnega mesta, zato lahko korak iz starejše različice še vedno zahteva delo.
<p>
Po vsakem popravku bo program za nadgradnjo poročal o stanju in počakal na vaš vnos, da se nadaljuje. Na
Po koncu nadgradnje bo nadzor prešel na funkcijo posodobitve sistemskega modula.

<div class="alert alert-warning">
Ko je nadgradnja končana, ne pozabite:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> izbrišite mapo za nadgradnjo</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> posodobite vse spremenjene module</li>
</div>

EOT,
);

// ---- scaffolded for [slovenian] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Imam aktualno varnostno kopijo zbirke podatkov, datoteke mainfile.php in mape xoops_data ter vem, kako jo obnoviti.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Popravki spreminjajo zbirko podatkov in datoteke neposredno in jih od tu ni mogoče razveljaviti. Najprej naredite varnostno kopijo, nato označite spodnje polje za nadaljevanje.');
