<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Файл %s оновлено, щоб Apache 2.4 забороняв доступ до нього так само, як Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Не вдалося записати файл %s. Він і далі використовує синтаксис Apache 2.2, на який Apache 2.4 відповідає помилкою сервера замість заборони доступу. Замініть його файлом xoops_data/.htaccess із цього випуску.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Не вдалося видалити застарілий ресурс %s. Видаліть його вручну або виправте права доступу до його каталогу та повторіть спробу.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Не вдалося перевірити %s. Перевірте права доступу до файлу й каталогу та повторіть спробу.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Архівувати невикористовувані файли Bootstrap тем');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Необов\'язкове очищення для xBootstrap5 та xSwatch5. Обирайте його, лише якщо ваші шаблони та власні сторінки більше не завантажують Bootstrap із папок своїх тем. Розпізнані стандартні файли буде переміщено до папки відновлення в xoops_data. Продовжте, щоб залишити їх на місці.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Папка відновлення: %s. Щоб відновити архівований файл, скопіюйте його назад за відповідним шляхом теми.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Не вдалося безпечно архівувати %s. Переконайтеся, що xoops_data і каталог теми доступні для запису та підтримують жорсткі посилання в одній файловій системі.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Очищення %s не вдалося завершити. Перегляньте збережений запис у %s, перш ніж відновлювати його вручну.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Не вдалося прочитати індекси таблиці %1$s з information_schema, тому індекс для видалення прострочених токенів входу не вдалося перевірити або додати. Перевірте журнал помилок бази даних і наявність у користувача бази даних привілеїв на цю таблицю, а потім повторіть спробу; оновлення не може завершитися, доки індекси не читаються, навіть якщо ви додасте індекс самостійно (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Не вдалося додати до %1$s індекс для видалення прострочених токенів входу. Додайте його самостійно та повторіть спробу: %2$s');
