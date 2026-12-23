<?php

// _LANGCODE: pt_BR
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Atualizador</h2>

<p>
<em>Atualizar</em> examinará esta instalação do XOOPS e aplicará quaisquer patches necessários para torná-la compatível 
com o novo código XOOPS. Os patches podem incluir alterações no banco de dados, adicionando configurações padrão para novos
itens de configuração, atualizações de arquivos e dados e muito mais.
O assistente verifica cada etapa de acordo com o estado atual do seu site, portanto a etapa de uma versão anterior ainda pode ter trabalho a fazer.
<p>
Após cada patch, o atualizador reportará o status e aguardará sua entrada para continuar. No
Ao final da atualização, o controle passará para a função de atualização do módulo do sistema.

<div class="alert alert-warning">
Assim que a atualização for concluída, não se esqueça de:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> exclua a pasta de atualização</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> atualize todos os módulos que foram alterados</li>
</div>

EOT,
);

// ---- scaffolded for [brazilian] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Tenho um backup atual do banco de dados, do mainfile.php e da pasta xoops_data, e sei como restaurá-lo.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Os patches alteram o banco de dados e os arquivos diretamente e não podem ser desfeitos a partir daqui. Faça um backup primeiro e depois marque a caixa abaixo para continuar.');
