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

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD ライブラリのサポート: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD ライブラリのバージョン: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>無効</span>（サムネイルは使用できません）');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>有効</span>（サムネイルを使用できます）');
$define('_CO_MTOOLS_IMAGEINFO', 'サーバーの状態');
$define('_CO_MTOOLS_MAXPOSTSIZE', '許可されている POST の最大サイズ（php.ini の post_max_size ディレクティブ）: ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', '許可されているアップロードの最大サイズ（php.ini の upload_max_filesize ディレクティブ）: ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'メモリ制限（php.ini の memory_limit ディレクティブ）: ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>ダウンロードのメタバージョン:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>オフ</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>オン</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS ルートへのサーバーパス: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'サーバーのアップロード状態: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>PHP の ini ファイルから取得した情報:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', '注意: アップロードパスには、アップロードフォルダーのサーバー上のフルパスが *必ず* 含まれている必要があります。');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>印刷</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF を作成</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', '更新に失敗しました - フィールド \'%s\' の名前を変更できませんでした');
$define('_CO_MTOOLS_UPGRADEFAILED1', '更新に失敗しました - 新しいフィールドを追加できませんでした');
$define('_CO_MTOOLS_UPGRADEFAILED2', '更新に失敗しました - テーブル \'%s\' の名前を変更できませんでした');
$define('_CO_MTOOLS_ERROR_COLUMN', 'データベースにカラムを作成できませんでした : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'このモジュールには XOOPS %s 以上が必要です（インストール済み: %s）');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'このモジュールには PHP バージョン %s 以上が必要です（インストール済み: %s）');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Tag モジュールからタグを削除できませんでした');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'アップロードフォルダーを削除しました');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '%s ディレクトリを削除できませんでした');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s を削除できませんでした');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'プラグインを読み込めませんでした');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', '管理画面に戻る: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', '概要');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', '免責事項');
$define('_CO_MTOOLS_' . 'LICENSE', 'ライセンス');
$define('_CO_MTOOLS_' . 'SUPPORT', 'サポート');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'テストデータを生成');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'レコード数');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', '言語');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', '乱数シード（任意）');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', '追加');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', '置換');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'この言語用のテキスト生成機能はありません');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', '生成オプションが無効です。');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'フォームが無効か、有効期限が切れています。フォームを開き直してください。');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', '置換すると、これらのテーブルの既存の行はすべて削除されます。');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'これらの書き込みは元に戻せません。');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', '置換の確認');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d 行を生成しました（シード %d）。');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', '行は変更されていません。サンプルのアップロードファイルを %s にコピーできませんでした。');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', '完了した次のファイル書き込みをインポート前のバックアップと照合し、必要に応じて復元してください: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'データセット');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', '行');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'サンプルデータをインポート');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'テーブルを YAML にエクスポート');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'エクスポートはモジュールの公開フォルダーに保存されるため、サンプルデータのみを含めてください。');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'エクスポートのラベル（任意）');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'このデータセットを削除');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'フォームが無効か、有効期限が切れています。フォームを開き直してください。');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', '削除できるのはローカルのエクスポートのみです。');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s とそのアップロードファイルを削除しますか？');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s をインポートしますか？ 現在のモジュールデータはすべて削除されます。MyISAM の変更は元に戻せません。');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'このサンプルはモジュールのバージョン %s 用です。インストールされているバージョンは %s です。');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'このセットにはアップロードファイルがありません。参照されているファイルが欠けている可能性があります。');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', '確認');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'データセットを削除しました。');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', '削除を再試行:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'サンプルデータをインポート（現在のデータはすべて削除されます）');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'サンプルデータをインポートしてもよろしいですか？（現在のデータはすべて削除されます）');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'サンプルデータをインポートしました');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'サンプルデータの行はインポートされましたが、次のフォルダーをコピーできませんでした（ファイルのコピーにはウェブマスター権限が必要です）: %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'テーブルを YAML にエクスポート');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'テーブルを YAML にエクスポートしました');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'サンプルデータを消去');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'サンプルデータを消去しました');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'サンプルデータを消去してもよろしいですか？（現在のデータはすべて削除されます）');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'DB スキーマを YAML にエクスポート');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'DB スキーマを YAML にエクスポートしました');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'エラー: DB スキーマの YAML へのエクスポートに失敗しました');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'サンプルボタンを表示しますか？');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', '「はい」にすると、管理者に「サンプルデータを追加」ボタンが表示されます。初回インストール時の初期値は「はい」です。');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'インポートボタンを非表示');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'インポートボタンを表示');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'サンプルデータのインポートに失敗しました');

$define('_CO_MTOOLS_' . 'CONFIRM', '確認');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>項目をアルファベット順に閲覧</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'その他');
$define('_CO_MTOOLS_' . 'ALL', 'すべて');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'アクセス権');
$define('_CO_MTOOLS_' . 'ACTION', '操作');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', '有効な権限');
$define('_CO_MTOOLS_' . 'BADMIN', 'ブロック管理');
$define('_CO_MTOOLS_' . 'BLKDESC', '説明');
$define('_CO_MTOOLS_' . 'CBCENTER', '中央・中');
$define('_CO_MTOOLS_' . 'CBLEFT', '中央・左');
$define('_CO_MTOOLS_' . 'CBRIGHT', '中央・右');
$define('_CO_MTOOLS_' . 'SBLEFT', '左');
$define('_CO_MTOOLS_' . 'SBRIGHT', '右');
$define('_CO_MTOOLS_' . 'SIDE', '配置');
$define('_CO_MTOOLS_' . 'TITLE', 'タイトル');
$define('_CO_MTOOLS_' . 'VISIBLE', '表示');
$define('_CO_MTOOLS_' . 'VISIBLEIN', '表示する場所');
$define('_CO_MTOOLS_' . 'WEIGHT', '表示優先度');

$define('_CO_MTOOLS_' . 'PERMISSIONS', '権限');
$define('_CO_MTOOLS_' . 'BLOCKS', 'ブロック管理');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'ブロック/グループ管理');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', '管理');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', '新しいブロックを追加');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'ブロックを編集');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'ブロックを複製');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', '管理者グループ');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'キャッシュ時間');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'ブロック管理');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', '更新しました');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'テンプレート管理');
$define('_CO_MTOOLS_' . 'GENERATE', '生成');
$define('_CO_MTOOLS_' . 'FILENAME', 'ファイル名');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', '移行');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'フォルダー "%s" は存在します');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'フォルダー "%s" は存在しません。指定のフォルダーを CHMOD 777 で作成してください。');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', '開発ツールボタンを表示しますか？');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', '「はい」にすると、管理者に「移行」タブとその他の開発ツールが表示されます。');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'フィードバック');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'データベースを現在のスキーマに移行しました。');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', '警告！ これは開発者専用の機能です。現在のデータベースからスキーマファイルを書き出すことを確認してください。');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', '現在のスキーマファイルを書き出しました');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', '新しいバージョン: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>利用可能</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>利用不可</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>パーミッションは ( %d ) であるべきですが、現在は ( %d ) です</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'フォルダーを作成');
$define('_CO_MTOOLS_' . 'SETMPERM', 'パーミッションを設定');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'ディレクトリを作成しました');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'ディレクトリを作成できません');
$define('_CO_MTOOLS_' . 'PERMSET', 'パーミッションを設定しました');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'パーミッションを設定できません');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'ファイルをコピーしました');
$define('_CO_MTOOLS_FILENOTCOPIED', 'ファイルをコピーできません');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', '外部画像の設定');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', '画像の表示幅');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', '画像を表示する幅');
$define('_CO_MTOOLS_IMAGE_HEIGHT', '画像の表示高さ');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', '画像を表示する高さ');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- 外部画像の設定 ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', '画像のアップロードパス');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', '画像をアップロードするパス');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', '画像ファイルサイズ（バイト）');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','画像ファイルの最大ファイルサイズ（バイト）');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'モジュールの統計');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'カテゴリ:');
$define('_CO_MTOOLS_TOTAL_ITEMS', '項目');
$define('_CO_MTOOLS_TOTAL_OFFLINE', '非公開');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', '公開済み');
$define('_CO_MTOOLS_TOTAL_REJECTED', '却下');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', '承認待ち');

$define('_CO_MTOOLS_ERROR403', 'このページを表示する権限がありません！');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', '長いテキストフィールドを切り詰める文字数');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', '長いテキストフィールドを切り詰める最大文字数を設定します');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'このブロックを削除してもよろしいですか？');

//Cloning
$define('_CO_MTOOLS_CLONE', '複製');
$define('_CO_MTOOLS_CLONE_DSC', 'モジュールの複製がこれまでになく簡単になりました！ 付けたい名前を入力して送信ボタンを押すだけです！');
$define('_CO_MTOOLS_CLONE_TITLE', '%s を複製');
$define('_CO_MTOOLS_CLONE_NAME', '新しいモジュールの名前を指定してください');
$define('_CO_MTOOLS_CLONE_NAME_DSC', '特殊文字は使用しないでください！ <br>既存のモジュールのディレクトリ名やデータベーステーブル名は指定しないでください！');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'エラー: モジュール名が無効です。別の名前をお試しください！');
$define('_CO_MTOOLS_CLONE_EXISTS', 'エラー: そのモジュール名はすでに使用されています。別の名前をお試しください！');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'おめでとうございます！ %s を作成しました！<br>必要に応じて言語ファイルを変更してください。');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'ご注意ください。新しいモジュールのロゴを作成できませんでした。assets/images/logo_module.png を手動で変更することをご検討ください！');
$define('_CO_MTOOLS_CLONE_FAIL', '申し訳ありません。新しい複製を作成できませんでした。\'modules\' フォルダーに一時的に書き込み権限（CHMOD 777）を設定して、もう一度お試しください。');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'JSON LD で Schema マークアップを生成');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'モジュールに構造化データを付加して、検索エンジンがウェブページの内容をより正確に理解できるようにします');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'リポジトリが見つかりません: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'リリース版が見つかりません: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'アップロードフォルダーの名前を変更できませんでした。手動で変更してください');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'XOOPS 用の TCPDF が /class/libraries/vendor/tecnickcom/tcpdf/ にインストールされていません <br> 入手方法は /docs/readme.txt を読むか、ヘルプタブをクリックして確認してください！');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'エクスポートに失敗し、何もエクスポートされませんでした: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'データベーススキーマのエクスポートは利用できません。');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'ブロック権限を保存できず、以前の権限も復元できませんでした。ブロック権限を確認してください。');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'ブロック権限を保存できませんでした。以前の権限はそのまま維持されています。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'コミット済みのテーブル: %s。完了したファイル書き込み: %s。失敗したフォルダーのコピーを再試行するか、記載されたデータとファイルをインポート前のバックアップから復元してください。新しく作成されたファイルは削除してください。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'このモジュールには権限のサンプルファイルがないため、権限は変更されていません。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', '無効な権限の行をスキップしました: %d。');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'テーブルはトランザクションなしで変更されました（理由: %s）。失敗してもロールバックできない状態でした。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', '権限のサンプルファイルに複数のモジュールの権限付与が含まれているためスキップしました。モジュールの権限は変更されていません。');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '%s を参照する外部キーをすべて読み取れませんでした。行の削除が他のテーブルに影響していないか確認してください。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', '権限のサンプルファイルに有効な権限付与がないためスキップしました。モジュールの権限は変更されていません。');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', '一部のブロック権限は保存されましたが、他は保存できませんでした。保存できなかったブロックは以前の権限のままです。ブロック権限を確認してください。');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'ブロックは削除されましたが、その権限を削除できませんでした。ブロック権限を確認してください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', '参照されているファイル %s は、ウェブマスターがエクスポートする必要があります。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s のファイル名または拡張子は許可されていません。エクスポートする前に参照を修正してください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', '%s にファイルがありません。そこにファイルを置くか、参照しているレコードを削除してから、もう一度エクスポートしてください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'ファイル %s の実体はモジュールのアップロードフォルダーの外にあります。そのフォルダー内に置いてください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s のファイルまたはアップロードフォルダーはリンクです。通常のファイルとフォルダーを使用してください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s のエクスポート先は安全ではありません。サンプルディレクトリとそのリンクを確認してください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '%s のエクスポートフォルダーを作成できません。ディレクトリのパーミッションと空き容量を確認してください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s を読み取りまたはコピーできません。ファイルのパーミッションと空き容量を確認してください。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'エクスポート中に %s のチェックサムが変化しました。ファイルの更新が終わるのを待ってから、もう一度お試しください。');
