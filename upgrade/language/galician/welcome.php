<?php

// _LANGCODE: gl
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Actualizador</h2>

<p>
<em>Actualizar</em> examinará esta instalación XOOPS e aplicará os parches necesarios para facelo compatible 
co novo código XOOPS. Os parches poden incluír cambios na base de datos, engadindo configuracións predeterminadas para novas
elementos de configuración, actualizacións de ficheiros e datos e moito máis.
O asistente comproba cada paso segundo o estado actual do seu sitio, así que o paso dunha versión anterior aínda pode ter traballo por facer.
<p>
Despois de cada parche, o actualizador informará do estado e agardará a que continúe a túa entrada. No
ao final da actualización, o control pasará á función de actualización do módulo do sistema.

<div class="alert alert-warning">
Unha vez completada a actualización, non esquezas:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> eliminar o cartafol de actualización</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> actualizar os módulos que cambiaron</li>
</div>

EOT,
);

// ---- scaffolded for [galician] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Teño unha copia de seguranza actual da base de datos, de mainfile.php e do cartafol xoops_data, e sei como restaurala.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Os parches modifican a base de datos e os ficheiros directamente e non se poden desfacer desde aquí. Faga primeiro unha copia de seguranza e despois marque a caixa de abaixo para continuar.');
