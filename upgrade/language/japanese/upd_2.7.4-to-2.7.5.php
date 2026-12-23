<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s を更新しました。Apache 2.4 でも Apache 2.2 と同様にアクセスが拒否されます');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s を書き込めませんでした。このファイルはまだ Apache 2.2 の構文のままで、Apache 2.4 ではアクセスを拒否せずサーバーエラーを返します。このリリースに含まれる xoops_data/.htaccess で置き換えてください。');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', '不要になったアセット %s を削除できませんでした。手動で削除するか、ディレクトリのパーミッションを修正して再試行してください。');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s を検査できませんでした。ファイルとディレクトリのパーミッションを確認して再試行してください。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', '未使用のテーマ Bootstrap ファイルをアーカイブ');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'xBootstrap5 と xSwatch5 の任意のクリーンアップです。テンプレートやカスタムページがテーマフォルダから Bootstrap を読み込んでいない場合にのみ選択してください。標準のファイルは xoops_data 内のリカバリフォルダに移動されます。そのまま保持する場合は「続行」を選択してください。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'リカバリフォルダ: %s。アーカイブしたファイルを復元するには、対応するテーマのパスにコピーし直してください。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s を安全にアーカイブできませんでした。xoops_data とテーマディレクトリが書き込み可能で、同じファイルシステム上でハードリンクがサポートされていることを確認してください。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '%s のクリーンアップを完了できませんでした。手動で復元する前に、%s に保持されているエントリを確認してください。');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'information_schema から %1$s のインデックスを読み取れなかったため、期限切れのログイントークンを削除するためのインデックスを確認または追加できませんでした。データベースのエラーログと、データベースユーザーがそのテーブルに対する権限を持っているかを確認して再試行してください。インデックスを自分で追加した場合でも、インデックスを読み取れるようになるまでアップグレードは完了できません (%2$s)。');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '期限切れのログイントークンを削除するためのインデックスを %1$s に追加できませんでした。自分で追加して再試行してください: %2$s');
