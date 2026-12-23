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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Podpora knihovny GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Verze knihovny GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Zakázáno</span> (Náhledy nejsou k dispozici)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Povoleno</span> (Náhledy jsou k dispozici)');
$define('_CO_MTOOLS_IMAGEINFO', 'Stav serveru');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Maximální povolená velikost odesílaných dat (direktiva post_max_size v php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Maximální povolená velikost nahrávaného souboru (direktiva upload_max_filesize v php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limit paměti (direktiva memory_limit v php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Verze metadat stahování:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>VYPNUTO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ZAPNUTO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Cesta na serveru ke kořenové složce XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Stav nahrávání na server: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informace převzaté ze souboru PHP ini:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Poznámka. Cesta pro nahrávání *MUSÍ* obsahovat úplnou serverovou cestu k vaší složce pro nahrávání.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Tisk</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Vytvořit PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Aktualizace selhala - nepodařilo se přejmenovat pole \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Aktualizace selhala - nepodařilo se přidat nová pole');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Aktualizace selhala - nepodařilo se přejmenovat tabulku \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Nepodařilo se vytvořit sloupec v databázi : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Tento modul vyžaduje XOOPS %s+ (nainstalována verze %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Tento modul vyžaduje PHP verze %s+ (nainstalována verze %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Nepodařilo se odstranit štítky z modulu Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Složky pro nahrávání byly smazány');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Nepodařilo se smazat adresář %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Nepodařilo se smazat %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Nepodařilo se načíst plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Zpět do administrace modulu ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Přehled');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Vyloučení odpovědnosti');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licence');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Podpora');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generovat testovací data');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Počet záznamů');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Jazyk');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Semínko generátoru (volitelné)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Přidat');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Nahradit');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'pro tento jazyk není generátor textu');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Neplatné možnosti generování.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulář je neplatný nebo vypršel. Otevřete formulář znovu.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Nahrazení smaže všechny stávající řádky v těchto tabulkách.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Tyto zápisy nelze vrátit zpět.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Potvrdit nahrazení');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Vygenerováno řádků: %d, semínko generátoru: %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Žádné řádky nebyly změněny. Ukázkové soubory se nepodařilo zkopírovat do %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Porovnejte tyto dokončené zápisy souborů se zálohou pořízenou před importem a v případě potřeby je obnovte: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Datová sada');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'řádky');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importovat ukázková data');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportovat tabulky do YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Exporty se ukládají do veřejné složky modulu a měly by obsahovat pouze ukázková data.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Označení exportu (volitelné)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Smazat tuto datovou sadu');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulář je neplatný nebo vypršel. Otevřete formulář znovu.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Smazat lze pouze místní export.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Smazat %s i její nahrané soubory?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importovat %s? Tím se smažou VŠECHNA současná data modulu. Změny v tabulkách MyISAM nelze vrátit zpět.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Ukázka používá modul verze %s. Nainstalovaná verze je %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Tato sada nemá žádné nahrané soubory. Odkazované soubory mohou chybět.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Potvrdit');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Datová sada byla odstraněna.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Zopakovat smazání:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importovat ukázková data (smaže VŠECHNA současná data)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Opravdu chcete importovat ukázková data? (Smažou se VŠECHNA současná data)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Ukázková data byla úspěšně importována');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Řádky ukázkových dat byly importovány, ale tyto složky se nepodařilo zkopírovat (ke kopírování souborů je nutný webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportovat tabulky do YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabulky byly úspěšně exportovány do YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Vymazat ukázková data');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Ukázková data byla vymazána');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Opravdu chcete vymazat ukázková data? (Smažou se VŠECHNA současná data)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportovat schéma databáze do YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Export schématu databáze do YAML byl úspěšný');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'CHYBA: Export schématu databáze do YAML se nezdařil');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Zobrazit tlačítko pro ukázková data?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Pokud zvolíte Ano, správce uvidí tlačítko "Přidat ukázková data". Při první instalaci je výchozí hodnota Ano.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Skrýt tlačítka importu');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Zobrazit tlačítka importu');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Import ukázkových dat se nezdařil');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Potvrdit');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Procházet položky podle abecedy</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Ostatní');
$define('_CO_MTOOLS_' . 'ALL', 'Vše');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Přístupová práva');
$define('_CO_MTOOLS_' . 'ACTION', 'Akce');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktivní práva');
$define('_CO_MTOOLS_' . 'BADMIN', 'Správa bloků');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Popis');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Střed uprostřed');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Střed vlevo');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Střed vpravo');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Vlevo');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Vpravo');
$define('_CO_MTOOLS_' . 'SIDE', 'Zarovnání');
$define('_CO_MTOOLS_' . 'TITLE', 'Název');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Viditelný');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Viditelný v');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Váha');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Oprávnění');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Správa bloků');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Správa bloků/skupin');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Spravovat');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Přidat nový blok');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Upravit blok');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Klonovat blok');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Skupiny správců');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Doba uložení v mezipaměti');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Správa bloků');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Aktualizace proběhla úspěšně');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Správa šablon');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generovat');
$define('_CO_MTOOLS_' . 'FILENAME', 'Název souboru');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrace');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Složka "%s" existuje');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Složka "%s" neexistuje. Vytvořte uvedenou složku s oprávněním CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Zobrazit tlačítko vývojářských nástrojů?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Pokud zvolíte Ano, správce uvidí kartu "Migrace" a další vývojářské nástroje.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Zpětná vazba');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Databáze byla migrována na aktuální schéma.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Upozornění! Toto je určeno pouze vývojářům. Potvrďte zápis souboru schématu z aktuální databáze.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Soubor aktuálního schématu byl zapsán');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nová verze: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Dostupné</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Nedostupné</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Mělo by mít oprávnění ( %d ), ale má ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Vytvořit složku');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Nastavit oprávnění');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Adresář byl vytvořen');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Adresář nelze vytvořit');
$define('_CO_MTOOLS_' . 'PERMSET', 'Oprávnění bylo nastaveno');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Oprávnění nelze nastavit');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Soubor byl zkopírován');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Soubor nelze zkopírovat');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Nastavení EXTERNÍCH obrázků');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Šířka zobrazení obrázku');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Šířka, v jaké se obrázek zobrazí');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Výška zobrazení obrázku');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Výška, v jaké se obrázek zobrazí');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Nastavení EXTERNÍCH obrázků ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Cesta pro nahrávání obrázků');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Cesta, kam se nahrávají obrázky');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Velikost souboru obrázku (v bajtech)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Maximální velikost souboru obrázku (v bajtech)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statistiky modulu');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorie:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Položky');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Nepublikováno');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publikováno');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Zamítnuto');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Čeká na kontrolu');

$define('_CO_MTOOLS_ERROR403', 'Nemáte oprávnění zobrazit tuto stránku!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Počet znaků, na který se zkrátí pole s dlouhým textem');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Nastavte maximální počet znaků, na který se zkracují pole s dlouhým textem');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Opravdu chcete smazat tento blok?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klonovat');
$define('_CO_MTOOLS_CLONE_DSC', 'Klonování modulu nebylo nikdy tak snadné! Stačí zadat požadovaný název a kliknout na tlačítko pro odeslání!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Klonovat %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Zvolte název nového modulu');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Nepoužívejte speciální znaky! <br>Nevolte existující název adresáře modulu ani databázové tabulky!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'CHYBA: Neplatný název modulu, zkuste prosím jiný!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'CHYBA: Název modulu je již obsazen, zkuste prosím jiný!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Gratulujeme! %s byl úspěšně vytvořen!<br>Možná budete chtít upravit jazykové soubory.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Pozor, nepodařilo se vytvořit logo nového modulu. Zvažte prosím ruční úpravu souboru assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Je nám líto, nový klon se nepodařilo vytvořit. Možná je třeba dočasně nastavit oprávnění k zápisu (CHMOD 777) pro složku \'modules\' a zkusit to znovu.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generovat značky Schema pomocí JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Označte svůj modul strukturovanými daty, aby vyhledávače lépe porozuměly obsahu vaší webové stránky');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repozitář nebyl nalezen: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Vydaná verze nebyla nalezena: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Složku pro nahrávání se nepodařilo přejmenovat, přejmenujte ji prosím ručně');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS není nainstalován v /class/libraries/vendor/tecnickcom/tcpdf/ <br> Přečtěte si prosím /docs/readme.txt nebo klikněte na kartu Nápověda, kde se dozvíte, jak jej získat!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Export se nezdařil a nic nebylo exportováno: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Export schématu databáze není k dispozici.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Oprávnění bloku se nepodařilo uložit a předchozí oprávnění se nepodařilo obnovit. Zkontrolujte oprávnění bloku.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Oprávnění bloku se nepodařilo uložit; předchozí oprávnění byla zachována.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Potvrzené tabulky: %s. Dokončené zápisy souborů: %s. Zopakujte kopírování neúspěšných složek, nebo obnovte uvedená data a soubory ze zálohy pořízené před importem. Nově vytvořené soubory odstraňte.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modul nemá ukázkový soubor oprávnění; jeho oprávnění zůstala beze změny.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Přeskočené neplatné řádky oprávnění: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabulky byly změněny bez transakce, protože %s: případné selhání by nebylo možné vrátit zpět.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Ukázkový soubor oprávnění obsahuje přidělení pro více než jeden modul, proto byl přeskočen; oprávnění modulu zůstala beze změny.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Cizí klíče odkazující na %s se nepodařilo načíst v úplnosti. Zkontrolujte, zda smazání řádků neovlivnilo jiné tabulky.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Ukázkový soubor oprávnění neobsahuje žádné platné přidělení, proto byl přeskočen; oprávnění modulu zůstala beze změny.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Některá oprávnění bloků byla uložena a jiná se uložit nepodařilo; u těchto bloků zůstala předchozí oprávnění. Zkontrolujte oprávnění bloků.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blok byl smazán, ale jeho oprávnění se nepodařilo odstranit. Zkontrolujte oprávnění bloku.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Odkazovaný soubor %s musí exportovat webmaster.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Název nebo přípona souboru v %s nejsou povoleny. Před exportem opravte odkaz.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Soubor chybí v umístění %s. Umístěte tam soubor, nebo smažte záznam, který na něj odkazuje, a poté exportujte znovu.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Soubor %s vede mimo složku pro nahrávání modulu. Umístěte jej do této složky.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Soubor nebo složka pro nahrávání pro %s je odkaz. Použijte běžný soubor a složku.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Cíl exportu pro %s není bezpečný. Zkontrolujte adresář s ukázkami a jeho odkazy.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Nelze vytvořit složku exportu pro %s. Zkontrolujte oprávnění adresáře a volné místo.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Nelze přečíst nebo zkopírovat %s. Zkontrolujte oprávnění souboru a volné místo.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Kontrolní součet souboru %s se během exportu změnil. Počkejte na dokončení aktualizací souborů a zkuste to znovu.');
