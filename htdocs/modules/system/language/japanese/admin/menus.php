<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'メニュー管理');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'メニュー一覧に戻る');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'カテゴリ表示');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>ヒント:</strong><ul><li>タイトルには言語定数 (例: MENUS_HOME) を使用すると、翻訳できるようになります。</li><li>言語フォルダに独自の menus.php を作成すると、定数の値を上書きできます。</li><li>項目をドラッグして並べ替えられます。入れ子は最大 3 階層までサポートされます。</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', '有効');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', '有効');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', '無効');
define('_AM_SYSTEM_MENUS_SAVED', '保存しました');
define('_AM_SYSTEM_MENUS_DELETED', '削除しました');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', '順序を保存しました');
define('_AM_SYSTEM_MENUS_LISTCAT', 'カテゴリ一覧');
define('_AM_SYSTEM_MENUS_LISTITEM', '項目一覧');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'カテゴリを追加');
define('_AM_SYSTEM_MENUS_EDITCAT', 'カテゴリを編集');
define('_AM_SYSTEM_MENUS_DELCAT', 'カテゴリを削除');
define('_AM_SYSTEM_MENUS_CATTITLE', 'カテゴリ名');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'ここには言語定数名 (例: MENUS_HOME) を指定でき、ラベルを翻訳可能にできます。');
define('_AM_SYSTEM_MENUS_CATPREFIX', '接頭辞 (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'カテゴリ名の前に表示する任意のマークアップです (Font Awesome のアイコンなど)。');
define('_AM_SYSTEM_MENUS_CATSUFFIX', '接尾辞 (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'カテゴリ名の後ろに表示する任意のマークアップです。');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'カテゴリ自体のリンク先です (「index.php」や絶対 URL など)。');
define('_AM_SYSTEM_MENUS_CATTARGET', 'リンクの表示先');
define('_AM_SYSTEM_MENUS_CATPOSITION', '位置');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'カテゴリ「%s」とそのすべての項目を削除してもよろしいですか?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', '項目を追加');
define('_AM_SYSTEM_MENUS_EDITITEM', '項目を編集');
define('_AM_SYSTEM_MENUS_DELITEM', '項目を削除');
define('_AM_SYSTEM_MENUS_ITEMTITLE', '項目名');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'ここには言語定数名を指定でき、ラベルを翻訳可能にできます。');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', '接頭辞 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', '項目名の前に表示する任意のマークアップです (Font Awesome のアイコンなど)。');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', '接尾辞 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', '項目名の後ろに表示する任意のマークアップです。<{xoInboxCount}> プレースホルダーを使用できます。');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'リンクの表示先');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', '位置');
define('_AM_SYSTEM_MENUS_ITEMPARENT', '親項目');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'カテゴリ');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', '項目「%s」とそのサブ項目を削除してもよろしいですか?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', '同じウィンドウ');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', '新しいウィンドウ');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'このカテゴリを表示できるグループ');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'カテゴリ内の項目が表示されるには、先にカテゴリへのアクセス権が必要です。');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'この項目を表示できるグループ');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', '項目の権限は、親カテゴリの権限の確認後にチェックされます。');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'メニューの変更は保存されましたが、グループの権限を保存できませんでした。どのグループにアクセス権があるか確認してください。');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'カテゴリが見つかりません');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', '保護されたカテゴリは削除できません');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', '有効化できません: カテゴリが無効です');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', '項目が見つかりません');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', '保護された項目は削除できません');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', '無効な親項目が選択されました');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', '親を設定できません: 循環参照になります');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', '入れ子の最大の深さ (3 階層) を超えています');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', '有効化できません: 親項目が無効です');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'このカテゴリにはサブメニュー項目がありません。');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', '編集する前に、この項目を有効にしてください');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', '削除する前に、この項目を有効にしてください');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
