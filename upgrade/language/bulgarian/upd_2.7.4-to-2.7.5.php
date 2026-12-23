<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s беше актуализиран, така че Apache 2.4 да отказва достъп до него, както го прави Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s не можа да бъде записан. Той все още използва синтаксиса на Apache 2.2, на който Apache 2.4 отговаря със сървърна грешка, вместо да откаже достъп. Заменете го с xoops_data/.htaccess от това издание.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Не можа да бъде премахнат остарелият ресурс %s. Премахнете го ръчно или коригирайте правата на директорията му и опитайте отново.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Не можа да бъде проверен %s. Проверете правата на файла и директорията и опитайте отново.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Архивиране на неизползваните Bootstrap файлове на темите');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Незадължително почистване за xBootstrap5 и xSwatch5. Изберете това само ако вашите шаблони и персонализирани страници вече не зареждат Bootstrap от папките на своите теми. Разпознатите стандартни файлове ще бъдат преместени във папка за възстановяване под xoops_data. Продължете, за да ги запазите на място.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Папка за възстановяване: %s. За да възстановите архивиран файл, копирайте го обратно в съответния път на темата.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Не можа да бъде архивиран безопасно %s. Проверете дали xoops_data и директорията на темата са достъпни за запис и поддържат твърди връзки в една и съща файлова система.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Почистването на %s не можа да бъде завършено. Прегледайте запазения запис в %s, преди да го възстановите ръчно.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Не можаха да бъдат прочетени индексите на %1$s от information_schema, затова индексът за премахване на изтекли токени за вход не можа да бъде проверен или добавен. Проверете журнала с грешки на базата данни и дали потребителят на базата данни има права върху тази таблица, след което опитайте отново; надграждането не може да завърши, докато не може да чете индексите, дори и сами да добавите индекса (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Не можа да бъде добавен индексът за премахване на изтекли токени за вход към %1$s. Добавете го сами и опитайте отново: %2$s');
