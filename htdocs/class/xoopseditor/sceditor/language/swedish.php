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
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Genomstruken');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Vänsterjustera');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Centrera');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Högerjustera');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Teckenstorlek');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Storlek (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'E-post');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'E-postadress:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'Webbplats-URL');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Webbplatsens relativa sökväg:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Citat');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Kod');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Punktlista');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Bild');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'Bild-URL:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'YouTube-URL eller video-ID:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Bredd:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Höjd:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Wiki-länk');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Wiki-sida:');

// ---- scaffolded for [swedish] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'MP3-ljud');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'MP3-URL (https://.../fil.mp3):');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'Bilden kunde inte laddas upp:');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'Bilden är större än vad den här bildkategorin tillåter.');
