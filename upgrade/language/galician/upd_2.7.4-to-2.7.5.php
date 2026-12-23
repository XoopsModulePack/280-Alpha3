<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Actualizouse %s para que Apache 2.4 lle denegue o acceso como o fai Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Non se puido escribir %s. Aínda usa a sintaxe de Apache 2.2, á que Apache 2.4 responde cun erro do servidor en lugar de denegar o acceso. Substitúao polo xoops_data/.htaccess desta versión.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Non se puido eliminar o recurso obsoleto %s. Elimínao manualmente ou corrixa os permisos do seu directorio e tente de novo.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Non se puido inspeccionar %s. Comprobe os permisos do ficheiro e do directorio e tente de novo.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arquivar os ficheiros Bootstrap do tema sen usar');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Limpeza opcional para xBootstrap5 e xSwatch5. Escolla esta opción só se os seus modelos e páxinas personalizadas xa non cargan Bootstrap desde os cartafoles do tema. Os ficheiros orixinais recoñecidos moveranse a un cartafol de recuperación dentro de xoops_data. Continúe para mantelos onde están.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Cartafol de recuperación: %s. Para restaurar un ficheiro arquivado, copie de novo á súa ruta de tema correspondente.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Non se puido arquivar %s de forma segura. Comprobe que xoops_data e o directorio do tema son escribibles e admiten ligazóns físicas no mesmo sistema de ficheiros.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Non se puido completar a limpeza de %s. Revise a entrada conservada en %s antes de restaurala manualmente.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Non se puideron ler os índices de %1$s desde information_schema, polo que non se puido comprobar nin engadir o índice para eliminar os tokens de inicio de sesión caducados. Comprobe o rexistro de erros da base de datos e que o usuario da base de datos ten privilexios sobre esa táboa, e tente de novo; a actualización non pode rematar ata que poida ler os índices, mesmo se engade vostede o índice (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Non se puido engadir a %1$s o índice para eliminar os tokens de inicio de sesión caducados. Engádao vostede e tente de novo: %2$s');
