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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Поддръжка на GD библиотеката: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Версия на GD библиотеката: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Изключена</span> (Няма налични миниатюри)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Включена</span> (Миниатюрите са налични)');
$define('_CO_MTOOLS_IMAGEINFO', 'Статус на сървъра');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Максимален разрешен размер на изпращаните данни (директива post_max_size в php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Максимален разрешен размер за качване (директива upload_max_filesize в php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Ограничение на паметта (директива memory_limit в php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Версия на метаданните за изтегляния:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>ИЗКЛ.</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ВКЛ.</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Път на сървъра до главната папка на XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Статус на качванията на сървъра: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Информация, взета от ini файла на PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Забележка. Пътят за качване *ТРЯБВА* да съдържа пълния сървърен път до папката ви за качване.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Отпечатай</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Създай PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Неуспешно обновяване - полето \'%s\' не може да бъде преименувано');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Неуспешно обновяване - новите полета не могат да бъдат добавени');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Неуспешно обновяване - таблицата \'%s\' не може да бъде преименувана');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Колоната не може да бъде създадена в базата данни : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Този модул изисква XOOPS %s+ (инсталирана версия: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Този модул изисква PHP версия %s+ (инсталирана версия: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Етикетите не могат да бъдат премахнати от модула Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Папките за качване са изтрити');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Директорията %s не може да бъде изтрита');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s не може да бъде изтрито');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Приставката не може да бъде заредена');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Назад към администрацията на ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Общ преглед');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Отказ от отговорност');
$define('_CO_MTOOLS_' . 'LICENSE', 'Лиценз');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Поддръжка');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Генериране на тестови данни');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Брой записи');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Език');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Начално число на генератора (по избор)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Добави');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Замени');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'няма генератор на текст за този език');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Невалидни опции за генериране.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Невалиден или изтекъл формуляр. Отворете формуляра отново.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Замяната изтрива всички съществуващи редове в тези таблици.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Тези записвания не могат да бъдат отменени.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Потвърдете замяната');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Генерирани редове: %d, начално число: %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Не са променени редове. Примерните файлове не можаха да бъдат копирани в %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Сравнете тези завършени записвания на файлове с резервното копие отпреди импортирането и при нужда ги възстановете: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Набор от данни');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'редове');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Импортиране на примерни данни');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Експортиране на таблиците в YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Експортите се съхраняват в публична папка на модула и трябва да съдържат само примерни данни.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Етикет на експорта (по избор)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Изтрий този набор от данни');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Невалиден или изтекъл формуляр. Отворете формуляра отново.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Може да бъде изтрит само локален експорт.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Да се изтрие ли %s заедно с качените към него файлове?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Да се импортира ли %s? Това изтрива ВСИЧКИ текущи данни на модула. Промените в MyISAM не могат да бъдат отменени.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Примерът използва версия %s на модула. Инсталираната версия е %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Този набор няма качени файлове. Посочените файлове може да липсват.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Потвърди');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Наборът от данни е премахнат.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Нов опит за изтриване на');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Импортиране на примерни данни (ще изтрие ВСИЧКИ текущи данни)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Сигурни ли сте, че искате да импортирате примерните данни? (Това ще изтрие ВСИЧКИ текущи данни)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Примерните данни са импортирани успешно');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Редовете с примерни данни са импортирани, но тези папки не можаха да бъдат копирани (копирането на файлове изисква уебмастър): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Експортиране на таблиците в YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Таблиците са експортирани успешно в YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Изчистване на примерните данни');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Примерните данни са изчистени');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Сигурни ли сте, че искате да изчистите примерните данни? (Това ще изтрие ВСИЧКИ текущи данни)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Експортиране на схемата на БД в YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Схемата на БД е експортирана успешно в YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ГРЕШКА: Експортирането на схемата на БД в YAML е неуспешно');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Да се показва ли бутонът за примерни данни?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Ако изберете Да, бутонът "Добави примерни данни" ще бъде видим за администратора. При първа инсталация по подразбиране е Да.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Скрий бутоните за импортиране');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Покажи бутоните за импортиране');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Импортирането на примерните данни е неуспешно');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Потвърди');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Разглеждане на елементите по азбучен ред</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Други');
$define('_CO_MTOOLS_' . 'ALL', 'Всички');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Права за достъп');
$define('_CO_MTOOLS_' . 'ACTION', 'Действие');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Активни права');
$define('_CO_MTOOLS_' . 'BADMIN', 'Администриране на блокове');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Описание');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Център в средата');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Център вляво');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Център вдясно');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Вляво');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Вдясно');
$define('_CO_MTOOLS_' . 'SIDE', 'Подравняване');
$define('_CO_MTOOLS_' . 'TITLE', 'Заглавие');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Видим');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Видим в');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Тегло');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Разрешения');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Администриране на блокове');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Администриране на блокове/групи');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Управление');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Добавяне на нов блок');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Редактиране на блок');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Клониране на блок');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Администраторски групи');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Време за кеширане');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Администриране на блокове');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Обновяването е успешно');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Управление на шаблони');
$define('_CO_MTOOLS_' . 'GENERATE', 'Генерирай');
$define('_CO_MTOOLS_' . 'FILENAME', 'Име на файл');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Миграция');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Папката "%s" съществува');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Папката "%s" не съществува. Създайте посочената папка с CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Да се показва ли бутонът за инструментите за разработка?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Ако изберете Да, разделът "Миграция" и другите инструменти за разработка ще бъдат видими за администратора.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Обратна връзка');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Базата данни е мигрирана към текущата схема.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Внимание! Това е предназначено само за разработчици. Потвърдете записването на файла със схемата от текущата база данни.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Файлът с текущата схема е записан');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Нова версия: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Налично</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Не е налично</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Трябва да има разрешение ( %d ), а има ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Създай папка');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Задай разрешението');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Директорията е създадена');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Директорията не може да бъде създадена');
$define('_CO_MTOOLS_' . 'PERMSET', 'Разрешението е зададено');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Разрешението не може да бъде зададено');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Файлът е копиран');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Файлът не може да бъде копиран');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Настройки на ВЪНШНИ изображения');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Ширина за показване на изображението');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Ширина, с която се показва изображението');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Височина за показване на изображението');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Височина, с която се показва изображението');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Настройки на ВЪНШНИ изображения ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Път за качване на изображения');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Път, в който се качват изображенията');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Размер на файла с изображение (в байтове)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Максимален размер на файла с изображение (в байтове)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Статистика на модула');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Категории:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Елементи');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Непубликувани');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Публикувани');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Отхвърлени');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Чакащи преглед');

$define('_CO_MTOOLS_ERROR403', 'Нямате право да разглеждате тази страница!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Брой знаци, до които се съкращава полето за дълъг текст');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Задайте максималния брой знаци, до които се съкращават полетата за дълъг текст');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Сигурни ли сте, че искате да изтриете този блок?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Клонирай');
$define('_CO_MTOOLS_CLONE_DSC', 'Клонирането на модул никога не е било толкова лесно! Просто въведете желаното име и натиснете бутона за изпращане!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Клониране на %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Изберете име за новия модул');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Не използвайте специални знаци! <br>Не избирайте име на вече съществуваща директория на модул или таблица в базата данни!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ГРЕШКА: Невалидно име на модул, опитайте с друго!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ГРЕШКА: Името на модула вече е заето, опитайте с друго!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Поздравления! %s беше създаден успешно!<br>Може да искате да направите промени в езиковите файлове.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Внимание, не успяхме да създадем логото на новия модул. Помислете дали да не промените ръчно assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'За съжаление не успяхме да създадем новия клонинг. Може би трябва временно да зададете права за запис (CHMOD 777) на папката \'modules\' и да опитате отново.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Генериране на Schema маркиране чрез JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Маркирайте модула си със структурирани данни, за да помогнете на търсачките да разбират по-добре съдържанието на вашата уеб страница');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Хранилището не е намерено: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Издадената версия не е намерена: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Папката за качване не може да бъде преименувана, преименувайте я ръчно');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF за XOOPS не е инсталиран в /class/libraries/vendor/tecnickcom/tcpdf/ <br> Прочетете /docs/readme.txt или щракнете върху раздела Помощ, за да научите как да го получите!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Експортирането е неуспешно и нищо не е експортирано: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Експортирането на схемата на базата данни не е достъпно.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Разрешенията на блока не можаха да бъдат запазени и предишните разрешения не можаха да бъдат възстановени. Проверете разрешенията на блока.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Разрешенията на блока не можаха да бъдат запазени; предишните разрешения са запазени.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Потвърдени таблици: %s. Завършени записвания на файлове: %s. Опитайте отново да копирате неуспешните папки или възстановете изброените данни и файлове от резервното копие отпреди импортирането. Премахнете новосъздадените файлове.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Модулът няма примерен файл с разрешения; разрешенията му са оставени без промяна.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Пропуснати невалидни редове с разрешения: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Таблиците са променени без транзакция, защото %s: при неуспех промените не биха могли да бъдат отменени.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Примерният файл с разрешения съдържа права за повече от един модул, затова беше пропуснат; разрешенията на модула са оставени без промяна.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Външните ключове, сочещи към %s, не можаха да бъдат прочетени изцяло. Проверете дали изтриването на редове е засегнало други таблици.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Примерният файл с разрешения не съдържа нито едно валидно право, затова беше пропуснат; разрешенията на модула са оставени без промяна.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Някои разрешения на блокове бяха запазени, а други не можаха да бъдат; тези блокове запазиха предишните си разрешения. Проверете разрешенията на блоковете.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Блокът е изтрит, но разрешенията му не можаха да бъдат премахнати. Проверете разрешенията на блока.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Посоченият файл %s трябва да бъде експортиран от уебмастър.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Името или разширението на файла в %s не са разрешени. Поправете препратката, преди да експортирате.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Липсва файл в %s. Поставете файла там или изтрийте записа, който сочи към него, и експортирайте отново.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Файлът %s сочи извън папката за качване на модула. Поставете го в тази папка.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Файлът или папката за качване за %s е връзка. Използвайте обикновен файл и папка.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Местоназначението на експорта за %s не е безопасно. Проверете директорията с примери и връзките в нея.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Не може да бъде създадена папка за експорт за %s. Проверете разрешенията на директорията и свободното място.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s не може да бъде прочетен или копиран. Проверете разрешенията на файла и свободното място.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Контролната сума на %s се промени по време на експортирането. Изчакайте обновяването на файловете да приключи и опитайте отново.');
