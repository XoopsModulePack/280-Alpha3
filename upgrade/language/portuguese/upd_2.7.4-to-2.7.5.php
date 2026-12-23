<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s foi atualizado para que o Apache 2.4 negue o acesso ao mesmo como o Apache 2.2 faz');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Não foi possível escrever %s. Ainda utiliza a sintaxe do Apache 2.2, à qual o Apache 2.4 responde com um erro do servidor em vez de negar o acesso. Substitua-o pelo xoops_data/.htaccess desta versão.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Não foi possível remover o recurso obsoleto %s. Remova-o manualmente ou corrija as permissões do respetivo diretório e tente novamente.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Não foi possível inspecionar %s. Verifique as permissões dos ficheiros e diretórios e tente novamente.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arquivar os ficheiros Bootstrap não utilizados dos temas');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Limpeza opcional para xBootstrap5 e xSwatch5. Escolha esta opção apenas se os seus templates e páginas personalizadas já não carregarem o Bootstrap a partir das pastas do tema. Os ficheiros originais reconhecidos serão movidos para uma pasta de recuperação em xoops_data. Clique em Continuar para os manter no local.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Pasta de recuperação: %s. Para restaurar um ficheiro arquivado, copie-o de volta para o caminho de tema correspondente.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Não foi possível arquivar %s em segurança. Verifique se xoops_data e o diretório do tema têm permissão de escrita e suportam ligações físicas no mesmo sistema de ficheiros.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Não foi possível concluir a limpeza de %s. Reveja a entrada preservada em %s antes de a restaurar manualmente.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Não foi possível ler os índices de %1$s a partir de information_schema, pelo que o índice para remover os tokens de início de sessão expirados não pôde ser verificado nem adicionado. Verifique o registo de erros da base de dados e se o utilizador da base de dados tem privilégios sobre essa tabela e tente novamente; a atualização não pode terminar enquanto não conseguir ler os índices, mesmo que adicione o índice por si (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Não foi possível adicionar a %1$s o índice para remover os tokens de início de sessão expirados. Adicione-o por si e tente novamente: %2$s');
