<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '已更新 %s，使 Apache 2.4 能像 Apache 2.2 一样拒绝对其的访问');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '无法写入 %s。该文件仍使用 Apache 2.2 语法，Apache 2.4 会返回服务器错误，而不是拒绝访问。请用本版本中的 xoops_data/.htaccess 替换它。');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', '无法删除过时的资源文件 %s。请手动删除，或修正其目录权限后重试。');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '无法检查 %s。请检查文件和目录权限后重试。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', '归档未使用的主题 Bootstrap 文件');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', '针对 xBootstrap5 和 xSwatch5 的可选清理。仅当您的模板和自定义页面不再从其主题文件夹加载 Bootstrap 时才选择此项。识别出的原始文件将移动到 xoops_data 下的恢复文件夹中。选择继续则保持原样。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', '恢复文件夹：%s。要还原已归档的文件，请将其复制回对应的主题路径。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '无法安全归档 %s。请检查 xoops_data 和主题目录是否可写，并且在同一文件系统上支持硬链接。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '无法完成对 %s 的清理。手动还原之前，请检查保留在 %s 的条目。');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', '无法从 information_schema 读取 %1$s 的索引，因此无法检查或添加用于删除过期登录令牌的索引。请检查数据库错误日志，并确认数据库用户对该表拥有权限，然后重试；即使您自行添加了索引，在能够读取索引之前升级也无法完成 (%2$s)。');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '无法向 %1$s 添加用于删除过期登录令牌的索引。请自行添加后重试：%2$s');
