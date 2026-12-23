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
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Durchgestrichen');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Linksbündig');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Zentriert');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Rechtsbündig');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Schriftgröße');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Größe (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'E-Mail');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'E-Mail-Adresse:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'Website-URL');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Relativer Pfad der Website:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Zitat');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Code');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Aufzählungsliste');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Bild');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'Bild-URL:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'YouTube-URL oder Video-ID:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Breite:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Höhe:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Wiki-Link');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Wiki-Seite:');

// ---- scaffolded for [german] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'MP3-Audio');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'MP3-URL (https://.../datei.mp3):');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'Das Bild konnte nicht hochgeladen werden:');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'Das Bild ist größer, als es diese Bildkategorie zulässt.');
