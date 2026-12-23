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

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD 库支持： ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD 库版本： ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>已禁用</span>（无法使用缩略图）');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>已启用</span>（可使用缩略图）');
$define('_CO_MTOOLS_IMAGEINFO', '服务器状态');
$define('_CO_MTOOLS_MAXPOSTSIZE', '允许的最大 POST 大小（php.ini 中的 post_max_size 指令）： ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', '允许的最大上传大小（php.ini 中的 upload_max_filesize 指令）： ');
$define('_CO_MTOOLS_MEMORYLIMIT', '内存限制（php.ini 中的 memory_limit 指令）： ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Downloads 元版本：</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>关</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>开</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS 根目录的服务器路径： ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', '服务器上传状态： ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>取自 PHP ini 文件的信息：</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', '注意：上传路径*必须*包含上传文件夹的完整服务器路径。');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>打印</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>生成 PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', '更新失败 - 无法重命名字段“%s”');
$define('_CO_MTOOLS_UPGRADEFAILED1', '更新失败 - 无法添加新字段');
$define('_CO_MTOOLS_UPGRADEFAILED2', '更新失败 - 无法重命名数据表“%s”');
$define('_CO_MTOOLS_ERROR_COLUMN', '无法在数据库中创建字段：%s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', '此模块需要 XOOPS %s 或更高版本（当前安装的是 %s）');
$define('_CO_MTOOLS_ERROR_BAD_PHP', '此模块需要 PHP %s 或更高版本（当前安装的是 %s）');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', '无法从 Tag 模块中移除标签');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', '上传文件夹已删除');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '无法删除目录 %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '无法删除 %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', '无法加载插件');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', '返回模块管理： ');
$define('_CO_MTOOLS_' . 'OVERVIEW', '概览');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', '免责声明');
$define('_CO_MTOOLS_' . 'LICENSE', '许可协议');
$define('_CO_MTOOLS_' . 'SUPPORT', '支持');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', '生成测试数据');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', '记录数');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', '语言');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', '随机种子（可选）');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', '添加');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', '替换');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', '此语言没有文本生成器');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', '生成选项无效。');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', '表单无效或已过期。请重新打开表单。');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', '替换操作会删除这些数据表中的所有现有行。');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', '这些写入操作无法回滚。');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', '确认替换');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '已生成 %d 行，随机种子为 %d。');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', '未更改任何行。无法将示例上传文件复制到 %s。');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', '请对照导入前的备份检查以下已完成的文件写入，必要时予以还原：%s');
$define('_CO_MTOOLS_' . 'DATASET_SET', '数据集');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', '行');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', '导入示例数据');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', '将数据表导出为 YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', '导出内容存放在模块的公开文件夹中，应只包含示例数据。');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', '导出标签（可选）');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', '删除此数据集');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', '表单无效或已过期。请重新打开表单。');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', '只能删除本地导出。');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '删除 %s 及其上传文件？');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '导入 %s？此操作将删除模块当前的全部数据。MyISAM 的更改无法回滚。');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', '示例使用的模块版本为 %s。已安装的版本为 %s。');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', '此数据集没有上传文件。所引用的文件可能缺失。');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', '确认');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', '数据集已移除。');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', '重试删除');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', '导入示例数据（将删除当前全部数据）');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', '确定要导入示例数据吗？（当前全部数据将被删除）');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', '示例数据导入成功');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', '示例数据行已导入，但以下文件夹无法复制（复制文件需要网站管理员权限）：%s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', '将数据表导出为 YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', '数据表已成功导出为 YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', '清除示例数据');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', '示例数据已清除');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', '确定要清除示例数据吗？（当前全部数据将被删除）');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', '将数据库结构导出为 YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', '数据库结构已成功导出为 YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', '错误：将数据库结构导出为 YAML 失败');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', '显示示例数据按钮？');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', '选择“是”时，管理员可看到“添加示例数据”按钮。首次安装时默认为“是”。');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', '隐藏导入按钮');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', '显示导入按钮');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', '示例数据导入失败');

$define('_CO_MTOOLS_' . 'CONFIRM', '确认');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>按字母顺序浏览条目</span>');
$define('_CO_MTOOLS_' . 'OTHER', '其他');
$define('_CO_MTOOLS_' . 'ALL', '全部');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', '访问权限');
$define('_CO_MTOOLS_' . 'ACTION', '操作');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', '有效权限');
$define('_CO_MTOOLS_' . 'BADMIN', '栏目管理');
$define('_CO_MTOOLS_' . 'BLKDESC', '描述');
$define('_CO_MTOOLS_' . 'CBCENTER', '中间居中');
$define('_CO_MTOOLS_' . 'CBLEFT', '中间靠左');
$define('_CO_MTOOLS_' . 'CBRIGHT', '中间靠右');
$define('_CO_MTOOLS_' . 'SBLEFT', '左侧');
$define('_CO_MTOOLS_' . 'SBRIGHT', '右侧');
$define('_CO_MTOOLS_' . 'SIDE', '对齐位置');
$define('_CO_MTOOLS_' . 'TITLE', '标题');
$define('_CO_MTOOLS_' . 'VISIBLE', '可见');
$define('_CO_MTOOLS_' . 'VISIBLEIN', '可见于');
$define('_CO_MTOOLS_' . 'WEIGHT', '权重');

$define('_CO_MTOOLS_' . 'PERMISSIONS', '权限');
$define('_CO_MTOOLS_' . 'BLOCKS', '栏目管理');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', '栏目/组管理');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', '管理');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', '添加新栏目');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', '编辑栏目');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', '克隆栏目');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', '管理员组');
$define('_CO_MTOOLS_' . 'BCACHETIME', '缓存时间');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', '栏目管理');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', '更新成功');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', '模板管理');
$define('_CO_MTOOLS_' . 'GENERATE', '生成');
$define('_CO_MTOOLS_' . 'FILENAME', '文件名');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', '迁移');
$define('_CO_MTOOLS_' . 'FOLDER_YES', '文件夹“%s”存在');
$define('_CO_MTOOLS_' . 'FOLDER_NO', '文件夹“%s”不存在。请以 CHMOD 777 权限创建指定的文件夹。');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', '显示开发工具按钮？');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', '选择“是”时，管理员可看到“迁移”标签页和其他开发工具。');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', '意见反馈');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', '数据库已迁移到当前结构。');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', '警告！此功能仅供开发人员使用。请确认根据当前数据库写入结构文件。');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', '当前结构文件已写入');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', '新版本： ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>可用</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>不可用</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>应具有权限（ %d ），实际为（ %d ）</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', '创建文件夹');
$define('_CO_MTOOLS_' . 'SETMPERM', '设置权限');
$define('_CO_MTOOLS_' . 'DIRCREATED', '目录已创建');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', '无法创建目录');
$define('_CO_MTOOLS_' . 'PERMSET', '权限已设置');
$define('_CO_MTOOLS_' . 'PERMNOTSET', '无法设置权限');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', '文件已复制');
$define('_CO_MTOOLS_FILENOTCOPIED', '无法复制文件');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', '外部图片配置');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', '图片显示宽度');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', '图片的显示宽度');
$define('_CO_MTOOLS_IMAGE_HEIGHT', '图片显示高度');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', '图片的显示高度');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- 外部图片配置 ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', '图片上传路径');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', '用于上传图片的路径');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', '图片文件大小（字节）');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','图片文件的最大大小（字节）');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', '模块统计');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', '分类：');
$define('_CO_MTOOLS_TOTAL_ITEMS', '条目');
$define('_CO_MTOOLS_TOTAL_OFFLINE', '未发布');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', '已发布');
$define('_CO_MTOOLS_TOTAL_REJECTED', '已拒绝');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', '待审核');

$define('_CO_MTOOLS_ERROR403', '您无权查看此页面！');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', '长文本字段的截断字符数');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', '设置长文本字段截断时保留的最大字符数');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', '确定要删除此栏目吗？');

//Cloning
$define('_CO_MTOOLS_CLONE', '克隆');
$define('_CO_MTOOLS_CLONE_DSC', '克隆模块从未如此简单！只需输入想要的名称，然后点击提交按钮！');
$define('_CO_MTOOLS_CLONE_TITLE', '克隆 %s');
$define('_CO_MTOOLS_CLONE_NAME', '为新模块选择名称');
$define('_CO_MTOOLS_CLONE_NAME_DSC', '请勿使用特殊字符！<br>请勿使用现有的模块目录名或数据库表名！');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', '错误：模块名称无效，请换一个名称！');
$define('_CO_MTOOLS_CLONE_EXISTS', '错误：模块名称已被占用，请换一个名称！');
$define('_CO_MTOOLS_CLONE_CONGRAT', '恭喜！%s 创建成功！<br>您可能需要修改语言文件。');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', '注意：未能创建新模块的徽标。请考虑手动修改 assets/images/logo_module.png！');
$define('_CO_MTOOLS_CLONE_FAIL', '抱歉，未能创建新的克隆模块。您可能需要临时为 \'modules\' 文件夹设置写入权限（CHMOD 777），然后重试。');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', '通过 JSON LD 生成 Schema 标记');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', '用结构化数据标记您的模块，帮助搜索引擎更好地理解网页内容');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', '未找到代码仓库： ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', '未找到发布版本： ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', '无法重命名上传文件夹，请手动重命名');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS 未安装在 /class/libraries/vendor/tecnickcom/tcpdf/ <br> 请阅读 /docs/readme.txt 或点击“帮助”标签页了解如何获取！');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', '导出失败，未导出任何内容：%s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', '无法导出数据库结构。');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', '无法保存栏目权限，也无法恢复之前的权限。请检查栏目权限。');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', '无法保存栏目权限；之前的权限已保留。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', '已提交的数据表：%s。已完成的文件写入：%s。请重试复制失败的文件夹，或用导入前的备份还原所列数据和文件。请移除新创建的文件。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', '该模块没有权限示例文件；其权限保持不变。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', '已跳过的无效权限行数：%d。');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', '数据表的更改未使用事务，原因是%s：一旦失败将无法回滚。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', '权限示例文件包含多个模块的授权，因此已跳过；该模块的权限保持不变。');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '无法完整读取引用 %s 的外键。请检查删除行是否影响了其他数据表。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', '权限示例文件不包含任何有效授权，因此已跳过；该模块的权限保持不变。');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', '部分栏目权限已保存，其余无法保存；这些栏目保留之前的权限。请检查栏目权限。');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', '栏目已删除，但无法移除其权限。请检查栏目权限。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', '被引用的文件 %s 必须由网站管理员导出。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s 中的文件名或扩展名不被允许。请先修正引用再导出。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', '%s 处缺少文件。请将文件放到该位置，或删除引用它的记录，然后重新导出。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', '文件 %s 实际位于模块上传文件夹之外。请将其放入该文件夹内。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s 对应的文件或上传文件夹是链接。请使用常规文件和文件夹。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s 的导出目标不安全。请检查示例目录及其中的链接。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '无法为 %s 创建导出文件夹。请检查目录权限和可用空间。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '无法读取或复制 %s。请检查文件权限和可用空间。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', '%s 的校验和在导出过程中发生了变化。请等文件更新完成后重试。');
