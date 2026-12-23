<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'S\'ha actualitzat %s perquè Apache 2.4 en denegui l\'accés com ho fa Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'No s\'ha pogut escriure %s. Encara utilitza la sintaxi d\'Apache 2.2, a la qual Apache 2.4 respon amb un error del servidor en lloc de denegar l\'accés. Substituïu-lo per xoops_data/.htaccess d\'aquesta versió.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'No s\'ha pogut eliminar el recurs obsolet %s. Elimineu-lo manualment o corregiu els permisos del seu directori i torneu-ho a provar.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'No s\'ha pogut inspeccionar %s. Comproveu els permisos del fitxer i del directori i torneu-ho a provar.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arxiva els fitxers Bootstrap no utilitzats dels temes');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Neteja opcional per a xBootstrap5 i xSwatch5. Trieu-la només si les vostres plantilles i pàgines personalitzades ja no carreguen Bootstrap des de les carpetes dels seus temes. Els fitxers estàndard reconeguts es mouran a una carpeta de recuperació dins de xoops_data. Continueu per mantenir-los al seu lloc.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Carpeta de recuperació: %s. Per restaurar un fitxer arxivat, copieu-lo de nou a la ruta corresponent del tema.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'No s\'ha pogut arxivar %s de manera segura. Comproveu que xoops_data i el directori del tema siguin escrivibles i admetin enllaços durs al mateix sistema de fitxers.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'No s\'ha pogut completar la neteja de %s. Reviseu l\'entrada conservada a %s abans de restaurar-la manualment.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'No s\'han pogut llegir els índexs de %1$s des d\'information_schema, de manera que no s\'ha pogut comprovar ni afegir l\'índex per eliminar els testimonis d\'inici de sessió caducats. Comproveu el registre d\'errors de la base de dades i que l\'usuari de la base de dades tingui privilegis sobre aquesta taula i torneu-ho a provar; l\'actualització no pot acabar fins que pugui llegir els índexs, encara que afegiu l\'índex vosaltres mateixos (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'No s\'ha pogut afegir a %1$s l\'índex per eliminar els testimonis d\'inici de sessió caducats. Afegiu-lo vosaltres mateixos i torneu-ho a provar: %2$s');
