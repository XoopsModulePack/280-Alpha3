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

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD-kirjaston tuki: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD-kirjaston versio: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Ei käytössä</span> (Pikkukuvat eivät ole saatavilla)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Käytössä</span> (Pikkukuvat saatavilla)');
$define('_CO_MTOOLS_IMAGEINFO', 'Palvelimen tila');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Suurin sallittu POST-koko (php.ini-tiedoston asetus post_max_size): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Suurin sallittu lähetyskoko (php.ini-tiedoston asetus upload_max_filesize): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Muistiraja (php.ini-tiedoston asetus memory_limit): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Latausten metaversio:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>POIS</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>PÄÄLLÄ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Palvelimen polku XOOPS-juureen: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Palvelimelle lähettämisen tila: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>PHP:n ini-tiedostosta luetut tiedot:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Huomautus. Lähetyspolun *TÄYTYY* sisältää lähetyskansion koko palvelinpolku.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Tulosta</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Luo PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Päivitys epäonnistui - kenttää \'%s\' ei voitu nimetä uudelleen');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Päivitys epäonnistui - uusia kenttiä ei voitu lisätä');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Päivitys epäonnistui - taulua \'%s\' ei voitu nimetä uudelleen');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Saraketta ei voitu luoda tietokantaan: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Tämä moduuli vaatii XOOPS-version %s+ (asennettuna %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Tämä moduuli vaatii PHP-version %s+ (asennettuna %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Tunnisteita ei voitu poistaa Tag-moduulista');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Lähetyskansiot on poistettu');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Hakemistoa %s ei voitu poistaa');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Kohdetta %s ei voitu poistaa');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Lisäosaa ei voitu ladata');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Takaisin ylläpitoon: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Yleiskatsaus');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Vastuuvapauslauseke');
$define('_CO_MTOOLS_' . 'LICENSE', 'Lisenssi');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Tuki');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Luo testitietoja');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Tietueiden määrä');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Kieli');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Siemenluku (valinnainen)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Lisää');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Korvaa');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'tälle kielelle ei ole tekstigeneraattoria');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Virheelliset luontiasetukset.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Virheellinen tai vanhentunut lomake. Avaa lomake uudelleen.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Korvaaminen poistaa näiden taulujen kaikki nykyiset rivit.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Näitä kirjoituksia ei voi perua.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Vahvista korvaaminen');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Luotiin %d riviä siemenluvulla %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Yhtään riviä ei muutettu. Esimerkkilähetyksiä ei voitu kopioida kohteeseen %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Vertaa näitä valmistuneita tiedostokirjoituksia ennen tuontia ottamaasi varmuuskopioon ja palauta ne tarvittaessa: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Tietojoukko');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'riviä');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Tuo esimerkkitiedot');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Vie taulut YAML-muotoon');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Viennit tallennetaan moduulin julkiseen kansioon, ja niiden tulisi sisältää vain esimerkkitietoja.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Viennin nimike (valinnainen)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Poista tämä tietojoukko');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Virheellinen tai vanhentunut lomake. Avaa lomake uudelleen.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Vain paikallisen viennin voi poistaa.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Poistetaanko %s ja sen omat lähetetyt tiedostot?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Tuodaanko %s? Tämä poistaa KAIKKI moduulin nykyiset tiedot. MyISAM-muutoksia ei voi perua.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Esimerkki käyttää moduulin versiota %s. Asennettu versio on %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Tässä joukossa ei ole lähetettyjä tiedostoja. Viitattuja tiedostoja saattaa puuttua.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Vahvista');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Tietojoukko poistettu.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Yritä poistaa uudelleen');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Tuo esimerkkitiedot (poistaa KAIKKI nykyiset tiedot)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Haluatko varmasti tuoda esimerkkitiedot? (KAIKKI nykyiset tiedot poistetaan)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Esimerkkitiedot tuotiin onnistuneesti');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Esimerkkitietojen rivit tuotiin, mutta näitä kansioita ei voitu kopioida (tiedostojen kopiointi vaatii webmasterin): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Vie taulut YAML-muotoon');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Taulut vietiin YAML-muotoon onnistuneesti');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Tyhjennä esimerkkitiedot');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Esimerkkitiedot on tyhjennetty');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Haluatko varmasti tyhjentää esimerkkitiedot? (KAIKKI nykyiset tiedot poistetaan)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Vie tietokantakaavio YAML-muotoon');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Tietokantakaavio vietiin YAML-muotoon onnistuneesti');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'VIRHE: tietokantakaavion vienti YAML-muotoon epäonnistui');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Näytetäänkö esimerkkitietojen painike?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Jos kyllä, "Lisää esimerkkitiedot" -painike näkyy ylläpitäjälle. Ensimmäisessä asennuksessa oletus on Kyllä.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Piilota tuontipainikkeet');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Näytä tuontipainikkeet');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Esimerkkitietojen tuonti epäonnistui');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Vahvista');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Selaa kohteita aakkosittain</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Muu');
$define('_CO_MTOOLS_' . 'ALL', 'Kaikki');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Käyttöoikeudet');
$define('_CO_MTOOLS_' . 'ACTION', 'Toiminto');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Voimassa olevat oikeudet');
$define('_CO_MTOOLS_' . 'BADMIN', 'Lohkojen ylläpito');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Kuvaus');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Keskellä keskellä');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Keskellä vasemmalla');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Keskellä oikealla');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Vasen');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Oikea');
$define('_CO_MTOOLS_' . 'SIDE', 'Tasaus');
$define('_CO_MTOOLS_' . 'TITLE', 'Otsikko');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Näkyvissä');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Näkyvissä kohteessa');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Paino');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Oikeudet');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Lohkojen ylläpito');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Lohkojen ja ryhmien ylläpito');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Hallitse');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Lisää uusi lohko');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Muokkaa lohkoa');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Kloonaa lohko');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Ylläpitäjäryhmät');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Välimuistiaika');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Lohkojen ylläpito');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Päivitys onnistui');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Mallipohjien hallinta');
$define('_CO_MTOOLS_' . 'GENERATE', 'Luo');
$define('_CO_MTOOLS_' . 'FILENAME', 'Tiedoston nimi');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migraatio');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Kansio "%s" on olemassa');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Kansiota "%s" ei ole. Luo mainittu kansio oikeuksilla CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Näytetäänkö kehitystyökalujen painike?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Jos kyllä, "Migraatio"-välilehti ja muut kehitystyökalut näkyvät ylläpitäjälle.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Palaute');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Tietokanta on päivitetty nykyisen kaavion mukaiseksi.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Varoitus! Tämä on tarkoitettu vain kehittäjille. Vahvista, että kaaviotiedosto kirjoitetaan nykyisen tietokannan perusteella.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Nykyinen kaaviotiedosto kirjoitettu');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Uusi versio: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Saatavilla</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Ei saatavilla</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Oikeuksien pitäisi olla ( %d ), mutta ne ovat ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Luo kansio');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Aseta oikeudet');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Hakemisto on luotu');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Hakemistoa ei voi luoda');
$define('_CO_MTOOLS_' . 'PERMSET', 'Oikeudet on asetettu');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Oikeuksia ei voi asettaa');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Tiedosto on kopioitu');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Tiedostoa ei voi kopioida');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'ULKOISTEN kuvien asetukset');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Kuvan näyttöleveys');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Leveys, jolla kuva näytetään');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Kuvan näyttökorkeus');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Korkeus, jolla kuva näytetään');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- ULKOISTEN kuvien asetukset ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Kuvien lähetyspolku');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Polku, johon kuvat lähetetään');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Kuvatiedoston koko (tavuina)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Kuvatiedoston enimmäiskoko (tavuina)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Moduulin tilastot');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategoriat:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Kohteet');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Julkaisematon');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Julkaistu');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Hylätty');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Lähetetty');

$define('_CO_MTOOLS_ERROR403', 'Sinulla ei ole oikeutta nähdä tätä sivua!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Merkkimäärä, johon pitkä tekstikenttä lyhennetään');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Aseta merkkien enimmäismäärä, johon pitkät tekstikentät lyhennetään');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Haluatko varmasti poistaa tämän lohkon?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Kloonaa');
$define('_CO_MTOOLS_CLONE_DSC', 'Moduulin kloonaaminen ei ole koskaan ollut näin helppoa! Kirjoita vain haluamasi nimi ja napsauta lähetyspainiketta!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Kloonaa %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Valitse uudelle moduulille nimi');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Älä käytä erikoismerkkejä! <br>Älä valitse olemassa olevaa moduulin hakemistonimeä tai tietokantataulun nimeä!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'VIRHE: virheellinen moduulin nimi, kokeile toista!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'VIRHE: moduulin nimi on jo käytössä, kokeile toista!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Onnittelut! %s luotiin onnistuneesti!<br>Voit halutessasi tehdä muutoksia kielitiedostoihin.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Huomio, uuden moduulin logon luonti epäonnistui. Harkitse tiedoston assets/images/logo_module.png muokkaamista käsin!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Valitettavasti uuden kloonin luonti epäonnistui. Sinun on ehkä annettava \'modules\'-kansioon tilapäisesti kirjoitusoikeudet (CHMOD 777) ja yritettävä uudelleen.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Luo Schema-merkinnät JSON LD -muodossa');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Merkitse moduuliisi rakenteista dataa, jotta hakukoneet ymmärtävät verkkosivusi sisältöä paremmin');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Tietovarastoa ei löytynyt: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Julkaistua versiota ei löytynyt: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Lähetyskansiota ei voitu nimetä uudelleen, nimeä se käsin');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS ei ole asennettuna kansiossa /class/libraries/vendor/tecnickcom/tcpdf/ <br> Lue /docs/readme.txt tai napsauta Ohje-välilehteä, niin näet, miten sen saa!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Vienti epäonnistui, eikä mitään viety: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Tietokantakaavion vienti ei ole käytettävissä.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Lohkon oikeuksia ei voitu tallentaa eikä aiempia oikeuksia voitu palauttaa. Tarkista lohkon oikeudet.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Lohkon oikeuksia ei voitu tallentaa; aiemmat oikeudet säilytettiin.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Vahvistetut taulut: %s. Valmistuneet tiedostokirjoitukset: %s. Yritä kopioida epäonnistuneet kansiot uudelleen tai palauta luetellut tiedot ja tiedostot ennen tuontia ottamastasi varmuuskopiosta. Poista uutena luodut tiedostot.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Moduulilla ei ole oikeuksien esimerkkitiedostoa; sen oikeudet jätettiin ennalleen.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Ohitettuja virheellisiä oikeusrivejä: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tauluja muutettiin ilman tapahtumaa, koska %s: virhettä ei olisi voitu perua.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Oikeuksien esimerkkitiedosto sisältää useamman kuin yhden moduulin myöntöjä, joten se ohitettiin; moduulin oikeudet jätettiin ennalleen.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Kohteeseen %s viittaavia viiteavaimia ei voitu lukea kokonaan. Tarkista, vaikuttiko rivien poistaminen muihin tauluihin.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Oikeuksien esimerkkitiedostossa ei ole yhtään kelvollista myöntöä, joten se ohitettiin; moduulin oikeudet jätettiin ennalleen.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Osa lohkojen oikeuksista tallennettiin ja osaa ei voitu tallentaa; kyseisten lohkojen aiemmat oikeudet säilyivät. Tarkista lohkon oikeudet.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Lohko poistettiin, mutta sen oikeuksia ei voitu poistaa. Tarkista lohkon oikeudet.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Webmasterin täytyy viedä viitattu tiedosto %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Tiedoston nimi tai tiedostopääte kohteessa %s ei ole sallittu. Korjaa viittaus ennen vientiä.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Tiedosto puuttuu sijainnista %s. Lisää tiedosto sinne tai poista siihen viittaava tietue ja vie sitten uudelleen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Tiedosto %s osoittaa moduulin lähetyskansion ulkopuolelle. Siirrä se kyseisen kansion sisään.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Kohteen %s tiedosto tai lähetyskansio on linkki. Käytä tavallista tiedostoa ja kansiota.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Kohteen %s vientisijainti ei ole turvallinen. Tarkista esimerkkihakemisto ja sen linkit.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Vientikansiota ei voi luoda kohteelle %s. Tarkista hakemiston oikeudet ja vapaa tila.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Kohdetta %s ei voi lukea tai kopioida. Tarkista tiedoston oikeudet ja vapaa tila.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Kohteen %s tarkistussumma muuttui viennin aikana. Odota, että tiedostopäivitykset valmistuvat, ja yritä uudelleen.');
