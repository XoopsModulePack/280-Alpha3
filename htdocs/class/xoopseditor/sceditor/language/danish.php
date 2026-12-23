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
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Gennemstreget');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Venstrejuster');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Centrer');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Højrejuster');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Skriftstørrelse');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Størrelse (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'E-mail');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'E-mailadresse:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'Websted-URL');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Relativ webstedssti:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Citat');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Kode');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Punktopstilling');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Billede');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'Billed-URL:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'YouTube-URL eller video-id:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Bredde:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Højde:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Wiki-link');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Wiki-side:');

// ---- scaffolded for [danish] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'MP3-lyd');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'MP3-URL (https://.../fil.mp3):');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'Billedet kunne ikke uploades:');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'Billedet er større, end denne billedkategori tillader.');
