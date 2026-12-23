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
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Rasurado');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Alinhar à esquerda');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Centrar');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Alinhar à direita');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Tamanho do tipo de letra');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Tamanho (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'Email');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'Endereço de email:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'URL do site');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Caminho relativo do site:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Citação');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Código');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Lista com marcadores');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Imagem');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'URL da imagem:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'URL do YouTube ou ID do vídeo:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Largura:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Altura:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Ligação wiki');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Página wiki:');

// ---- scaffolded for [portuguese] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'Áudio MP3');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'URL do MP3 (https://.../ficheiro.mp3):');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'Não foi possível carregar a imagem:');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'A imagem é maior do que esta categoria de imagens permite.');
