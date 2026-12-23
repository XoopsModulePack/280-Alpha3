<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'information_schema を読み取れず、user_2fa テーブルを確認できませんでした');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema を読み取れなかったため、user_2fa テーブルは作成されませんでした');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'config テーブルを読み取れず、twofactor_mode の設定を確認できませんでした');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'configoption テーブルを読み取れず、twofactor_mode のオプションを確認できませんでした');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'config テーブルを読み取れなかったため、twofactor_mode の設定は挿入されませんでした');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'twofactor_mode の設定行が、挿入後に見つかりませんでした');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'configoption テーブルを読み取れなかったため、twofactor_mode のオプションは挿入されませんでした');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'smiles テーブルを読み取れず、SCEditor の顔文字を確認できませんでした');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'エディタの設定を確認できませんでした');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'エディタの設定は挿入されませんでした');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'オプションの親となる設定 %s が見つかりませんでした');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', '設定カテゴリ %d は既に別のカテゴリで使用されています。エディタの設定にはこの ID が必要です');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '%s のマイグレーションロックを取得できませんでした。アップグレードを再試行してください');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '%s のマイグレーションロックを解放できませんでした');
