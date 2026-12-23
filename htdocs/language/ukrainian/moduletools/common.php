<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Підтримка бібліотеки GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Версія бібліотеки GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Вимкнено</span> (Мініатюри недоступні)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Увімкнено</span> (Мініатюри доступні)');
$define('_CO_MTOOLS_IMAGEINFO', 'Стан сервера');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Максимальний дозволений розмір POST-запиту (директива post_max_size у php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Максимальний дозволений розмір файлу для завантаження (директива upload_max_filesize у php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Обмеження пам’яті (директива memory_limit у php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Версія метаданих завантажень:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>ВИМК.</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>УВІМК.</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Шлях на сервері до кореня XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Стан завантаження файлів на сервер: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Інформація з ini-файлу PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Примітка. Шлях завантаження *ПОВИНЕН* містити повний серверний шлях до Вашої теки завантажень.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Друк</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Створити PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Помилка оновлення - не вдалося перейменувати поле \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Помилка оновлення - не вдалося додати нові поля');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Помилка оновлення - не вдалося перейменувати таблицю \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Не вдалося створити стовпець у базі даних : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Цьому модулю потрібен XOOPS %s+ (встановлено %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Цьому модулю потрібна PHP версії %s+ (встановлено %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Не вдалося видалити теги з модуля Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Теки завантажень видалено');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Не вдалося видалити каталог %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Не вдалося видалити %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Не вдалося завантажити плагін');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Назад до адміністрування: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Огляд');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Відмова від відповідальності');
$define('_CO_MTOOLS_' . 'LICENSE', 'Ліцензія');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Підтримка');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Згенерувати тестові дані');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Кількість записів');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Мова');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Зерно генератора (необов’язково)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Додати');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Замінити');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'немає генератора тексту для цієї мови');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Неправильні параметри генерування.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Форма недійсна або застаріла. Відкрийте форму знову.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Заміна видаляє всі наявні рядки в цих таблицях.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Ці зміни неможливо відкотити.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Підтвердити заміну');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Згенеровано рядків: %d, із зерном %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Жоден рядок не змінено. Не вдалося скопіювати зразки завантажених файлів до %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Звірте ці завершені записи файлів із резервною копією, зробленою до імпорту, і за потреби відновіть їх: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Набір даних');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'рядків');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Імпортувати зразкові дані');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Експортувати таблиці в YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Експортовані файли зберігаються в загальнодоступній теці модуля й повинні містити лише зразкові дані.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Мітка експорту (необов’язково)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Видалити цей набір даних');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Форма недійсна або застаріла. Відкрийте форму знову.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Видалити можна лише локальний експорт.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Видалити %s і власні завантажені файли набору?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Імпортувати %s? Це видалить УСІ поточні дані модуля. Зміни в MyISAM неможливо відкотити.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Зразок використовує версію модуля %s. Встановлена версія — %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'У цьому наборі немає завантажених файлів. Файли, на які є посилання, можуть бути відсутні.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Підтвердити');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Набір даних видалено.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Повторити видалення');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Імпортувати зразкові дані (УСІ поточні дані буде видалено)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Ви впевнені, що хочете імпортувати зразкові дані? (УСІ поточні дані буде видалено)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Зразкові дані успішно імпортовано');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Рядки зразкових даних імпортовано, але ці теки не вдалося скопіювати (для копіювання файлів потрібен вебмайстер): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Експортувати таблиці в YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Таблиці успішно експортовано в YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Очистити зразкові дані');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Зразкові дані очищено');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Ви впевнені, що хочете очистити зразкові дані? (УСІ поточні дані буде видалено)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Експортувати схему БД в YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Схему БД успішно експортовано в YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ПОМИЛКА: не вдалося експортувати схему БД в YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Показувати кнопку зразкових даних?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Якщо «Так», адміністратор бачитиме кнопку "Додати зразкові дані". Під час першого встановлення типове значення — «Так».');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Приховати кнопки імпорту');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Показати кнопки імпорту');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Не вдалося імпортувати зразкові дані');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Підтвердити');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Перегляд пунктів за алфавітом</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Інше');
$define('_CO_MTOOLS_' . 'ALL', 'Всі');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Права доступу');
$define('_CO_MTOOLS_' . 'ACTION', 'Дія');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Активні права');
$define('_CO_MTOOLS_' . 'BADMIN', 'Адміністрування блоків');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Опис');
$define('_CO_MTOOLS_' . 'CBCENTER', 'По центру посередині');
$define('_CO_MTOOLS_' . 'CBLEFT', 'По центру ліворуч');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'По центру праворуч');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Ліворуч');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Праворуч');
$define('_CO_MTOOLS_' . 'SIDE', 'Розташування');
$define('_CO_MTOOLS_' . 'TITLE', 'Заголовок');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Видимий');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Видимий у');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Вага');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Дозволи');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Керування блоками');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Керування блоками/групами');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Керувати');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Додати новий блок');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Редагувати блок');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Клонувати блок');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Групи адміністраторів');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Час кешування');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Керування блоками');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Оновлення виконано успішно');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Керування шаблонами');
$define('_CO_MTOOLS_' . 'GENERATE', 'Згенерувати');
$define('_CO_MTOOLS_' . 'FILENAME', 'Ім’я файлу');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Міграція');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Тека "%s" існує');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Тека "%s" не існує. Створіть указану теку з CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Показувати кнопку інструментів розробника?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Якщо «Так», адміністратор бачитиме вкладку "Міграція" та інші інструменти розробника.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Відгук');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Базу даних перенесено на поточну схему.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Увага! Це призначено лише для розробників. Підтвердьте запис файлу схеми з поточної бази даних.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Файл поточної схеми записано');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Нова версія: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Доступно</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Недоступно</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Потрібні права ( %d ), а встановлено ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Створити теку');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Встановити права');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Каталог створено');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Неможливо створити каталог');
$define('_CO_MTOOLS_' . 'PERMSET', 'Права встановлено');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Неможливо встановити права');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Файл скопійовано');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Неможливо скопіювати файл');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Налаштування ЗОВНІШНІХ зображень');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Ширина показу зображення');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Ширина, з якою показується зображення');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Висота показу зображення');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Висота, з якою показується зображення');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Налаштування ЗОВНІШНІХ зображень ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Шлях завантаження зображень');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Шлях для завантаження зображень');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Розмір файлу зображення (у байтах)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Максимальний розмір файлу зображення (у байтах)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Статистика модуля');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Категорії:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Пункти');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Офлайн');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Опубліковано');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Відхилено');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Представлено');

$define('_CO_MTOOLS_ERROR403', 'Вам не дозволено переглядати цю сторінку!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Кількість символів, до якої скорочувати довге текстове поле');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Вкажіть максимальну кількість символів для скорочення довгих текстових полів');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Ви впевнені, що хочете видалити цей блок?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Клонувати');
$define('_CO_MTOOLS_CLONE_DSC', 'Клонувати модуль ще ніколи не було так просто! Просто введіть потрібну назву та натисніть кнопку надсилання!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Клон %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Виберіть назву для нового модуля');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Не використовуйте спеціальні символи! <br>Не вибирайте назву каталогу наявного модуля або назву таблиці бази даних!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ПОМИЛКА: неправильна назва модуля, спробуйте іншу!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ПОМИЛКА: така назва модуля вже зайнята, спробуйте іншу!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Вітаємо! %s успішно створено!<br>Можливо, Ви захочете внести зміни в мовні файли.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Увага, не вдалося створити логотип нового модуля. Спробуйте змінити assets/images/logo_module.png вручну!');
$define('_CO_MTOOLS_CLONE_FAIL', 'На жаль, не вдалося створити новий клон. Можливо, потрібно тимчасово надати права на запис (CHMOD 777) теці \'modules\' і спробувати ще раз.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Згенерувати розмітку Schema за допомогою JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Позначте свій модуль структурованими даними, щоб пошукові системи краще розуміли вміст Вашої вебсторінки');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Репозиторій не знайдено: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Випущену версію не знайдено: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Не вдалося перейменувати теку завантажень, перейменуйте її вручну');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS не встановлено в /class/libraries/vendor/tecnickcom/tcpdf/ <br> Прочитайте /docs/readme.txt або натисніть вкладку «Довідка», щоб дізнатися, як його отримати!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Помилка експорту, нічого не експортовано: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Експорт схеми бази даних недоступний.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Не вдалося зберегти дозволи блоку, а попередні дозволи не вдалося відновити. Перевірте дозволи блоку.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Не вдалося зберегти дозволи блоку; попередні дозволи залишено.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Зафіксовані таблиці: %s. Завершені записи файлів: %s. Повторіть копіювання тек, які не вдалося скопіювати, або відновіть перелічені дані й файли з резервної копії, зробленої до імпорту. Видаліть новостворені файли.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'У модуля немає зразкового файлу дозволів; його дозволи не змінено.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Пропущено неправильних рядків дозволів: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Таблиці змінено без транзакції, оскільки %s: у разі збою зміни неможливо було б відкотити.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Зразковий файл дозволів містить права кількох модулів, тому його пропущено; дозволи модуля не змінено.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Не вдалося повністю прочитати зовнішні ключі, що посилаються на %s. Перевірте, чи не вплинуло видалення рядків на інші таблиці.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Зразковий файл дозволів не містить жодного чинного права, тому його пропущено; дозволи модуля не змінено.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Частину дозволів блоків збережено, а частину не вдалося; ці блоки зберегли попередні дозволи. Перевірте дозволи блоків.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Блок видалено, але не вдалося вилучити його дозволи. Перевірте дозволи блоку.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Файл %s, на який є посилання, повинен експортувати вебмайстер.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Ім’я файлу або розширення в %s не дозволені. Виправте посилання перед експортом.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Файл відсутній за шляхом %s. Помістіть туди файл або видаліть запис, що посилається на нього, а потім повторіть експорт.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Файл %s веде за межі теки завантажень модуля. Помістіть його в цю теку.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Файл або тека завантажень для %s є посиланням. Використовуйте звичайні файл і теку.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Місце призначення експорту для %s небезпечне. Перевірте каталог зразків і посилання в ньому.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Неможливо створити теку експорту для %s. Перевірте права на каталог і вільне місце.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Неможливо прочитати або скопіювати %s. Перевірте права на файл і вільне місце.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Контрольна сума для %s змінилася під час експорту. Дочекайтеся завершення оновлення файлів і спробуйте ще раз.');
