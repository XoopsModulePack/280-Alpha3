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
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Gjennomstreking');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Venstrejuster');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Midtstill');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Høyrejuster');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Skriftstørrelse');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Størrelse (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'E-post');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'E-postadresse:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'Nettstedets URL');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Relativ sti til nettstedet:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Sitat');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Kode');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Punktliste');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Bilde');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'Bilde-URL:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'YouTube-URL eller video-ID:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Bredde:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Høyde:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Wiki-lenke');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Wiki-side:');

// ---- scaffolded for [norwegian] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'MP3-lyd');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'MP3-URL (https://.../fil.mp3):');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'Bildet kunne ikke lastes opp:');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'Bildet er større enn denne bildekategorien tillater.');
