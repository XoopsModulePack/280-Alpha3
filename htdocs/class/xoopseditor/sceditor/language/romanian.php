<?php
/**
 * SCEditor (BBCode) Editor for XOOPS
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              XOOPS Development Team
 * @since               2.7.3
 * @package             xoopseditor
 */
/*
 * Associated with editor_registry.php
 */
define('_XOOPS_EDITOR_SCEDITOR', 'SCEditor (BBCode)');

/*
 * Toolbar command labels and prompts, published to the browser as
 * window.xoopsSCEditorLang by sceditor.php and consumed by js/xoops-bbcode.js
 * (which falls back to English when a key is missing).
 */
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Tăiat');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Aliniere la stânga');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Centrare');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Aliniere la dreapta');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Dimensiune font');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Dimensiune (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'E-mail');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'Adresă de e-mail:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'URL site');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Cale relativă a site-ului:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Citat');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Cod');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Listă cu marcatori');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Imagine');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'URL imagine:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'URL YouTube sau ID video:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Lățime:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Înălțime:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Link wiki');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Pagină wiki:');

// ---- scaffolded for [romanian] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'Audio MP3');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'URL MP3 (https://.../fisier.mp3):');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'Imaginea nu a putut fi încărcată:');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'Imaginea este mai mare decât permite această categorie de imagini.');
