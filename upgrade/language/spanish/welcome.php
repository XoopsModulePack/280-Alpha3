<?php

// _LANGCODE: es
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Mejorador</h2>

<p>
<em>Mejora</em> examinará esta instalación XOOPS y aplicará los parches necesarios para hacerla compatible 
con el nuevo código XOOPS. Los parches pueden incluir cambios en la base de datos, agregando configuraciones predeterminadas para nuevos
elementos de configuración, actualizaciones de archivos y datos, y más.
El asistente comprueba cada paso con el estado actual de su sitio, por lo que el paso de una versión anterior aún puede tener trabajo pendiente.
<p>
Después de cada parche, el actualizador informará el estado y esperará a que continúe su entrada. en el
Al finalizar la actualización, el control pasará a la función de actualización del módulo del sistema.

<div class="alert alert-warning">
Una vez completada la actualización, no olvide:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> eliminar la carpeta de actualización</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> actualizar cualquier módulo que haya cambiado</li>
</div>

EOT,
);

// ---- scaffolded for [spanish] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Tengo una copia de seguridad actual de la base de datos, de mainfile.php y de la carpeta xoops_data, y sé cómo restaurarla.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Los parches modifican la base de datos y los archivos directamente y no se pueden deshacer desde aquí. Haga primero una copia de seguridad y luego marque la casilla de abajo para continuar.');
