<?php

// _LANGCODE: ja
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS アップグレーダー</h2>

<p>
<em>アップグレード</em> この XOOPS インストールを検査し、互換性を持たせるために必要なパッチを適用します 
新しい XOOPS コードを使用します。パッチにはデータベースの変更が含まれる場合があり、新しいデータベースのデフォルト設定を追加します。
構成アイテム、ファイルとデータの更新など。
ウィザードは各ステップをサイトの現在の状態と照らし合わせて確認するため、以前のバージョンのステップでも、まだ処理が必要な場合があります。
<p>
各パッチの後、アップグレーダーはステータスを報告し、入力が続行されるのを待ちます。で
アップグレードが終了すると、制御はシステム モジュールの更新機能に渡されます。

<div class="alert alert-warning">
アップグレードが完了したら、次のことを忘れないでください。
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> アップグレードフォルダーを削除します</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> 変更されたモジュールを更新する</li>
</div>

EOT,
);

// ---- scaffolded for [japanese] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'データベース、mainfile.php、xoops_data フォルダの最新のバックアップがあり、復元方法も理解しています。');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'パッチはデータベースとファイルを直接変更し、ここから元に戻すことはできません。先にバックアップを作成してから、下のボックスにチェックして続行してください。');
