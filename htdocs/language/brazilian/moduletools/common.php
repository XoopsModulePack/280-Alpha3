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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Suporte à biblioteca GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versão da biblioteca GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Desativado</span> (Miniaturas indisponíveis)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Ativado</span> (Miniaturas disponíveis)');
$define('_CO_MTOOLS_IMAGEINFO', 'Estado do servidor');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Tamanho máximo de postagem permitido (diretiva post_max_size no php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Tamanho máximo de envio permitido (diretiva upload_max_filesize no php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limite de memória (diretiva memory_limit no php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versão dos metadados de downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DESLIGADO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>LIGADO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Caminho no servidor até a raiz do XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Estado dos envios no servidor: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informações obtidas do arquivo PHP ini:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Observação. O caminho de envio *DEVE* conter o caminho completo no servidor da sua pasta de envio.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Imprimir</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Criar PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Falha na atualização - não foi possível renomear o campo \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Falha na atualização - não foi possível adicionar os novos campos');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Falha na atualização - não foi possível renomear a tabela \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Não foi possível criar a coluna no banco de dados : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Este módulo requer o XOOPS %s+ (%s instalado)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Este módulo requer o PHP versão %s+ (%s instalado)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Não foi possível remover as tags do módulo Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'As pastas de envio foram excluídas');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Não foi possível excluir o diretório %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Não foi possível excluir %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Não foi possível carregar o plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Voltar para a administração de ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Visão geral');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Isenção de responsabilidade');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licença');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Suporte');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Gerar dados de teste');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Número de registros');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Idioma');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Semente (opcional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Adicionar');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Substituir');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'não há gerador de texto para este idioma');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opções de geração inválidas.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulário inválido ou expirado. Abra o formulário novamente.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Substituir exclui todas as linhas existentes nestas tabelas.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Essas gravações não podem ser desfeitas.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmar substituição');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d linhas geradas com a semente %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nenhuma linha foi alterada. Não foi possível copiar os arquivos de exemplo para %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Compare estas gravações de arquivos concluídas com o backup feito antes da importação e restaure-as, se necessário: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Conjunto de dados');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'linhas');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importar dados de exemplo');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportar tabelas para YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'As exportações são armazenadas em uma pasta pública do módulo e devem conter apenas dados de exemplo.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Rótulo da exportação (opcional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Excluir este conjunto de dados');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulário inválido ou expirado. Abra o formulário novamente.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Somente uma exportação local pode ser excluída.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Excluir %s e os arquivos enviados com ele?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importar %s? Isso exclui TODOS os dados atuais do módulo. Alterações em MyISAM não podem ser desfeitas.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'O exemplo usa a versão %s do módulo. A versão instalada é %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Este conjunto não tem arquivos enviados. Arquivos referenciados podem estar faltando.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirmar');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Conjunto de dados removido.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Tentar novamente a exclusão de');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importar dados de exemplo (excluirá TODOS os dados atuais)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Tem certeza de que deseja importar os dados de exemplo? (Isso excluirá TODOS os dados atuais)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Dados de exemplo importados com sucesso');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'As linhas dos dados de exemplo foram importadas, mas estas pastas não puderam ser copiadas (copiar arquivos requer um webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportar tabelas para YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabelas exportadas para YAML com sucesso');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Limpar dados de exemplo');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Os dados de exemplo foram apagados');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Tem certeza de que deseja limpar os dados de exemplo? (Isso excluirá TODOS os dados atuais)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportar esquema do banco para YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Esquema do banco exportado para YAML com sucesso');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERRO: Falha ao exportar o esquema do banco para YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Exibir botão de exemplo?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Se sim, o botão "Adicionar dados de exemplo" ficará visível para o administrador. O padrão na primeira instalação é Sim.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ocultar os botões de importação');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Exibir os botões de importação');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Falha ao importar os dados de exemplo');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirmar');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Navegar pelos itens em ordem alfabética</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Outros');
$define('_CO_MTOOLS_' . 'ALL', 'Todos');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Direitos de acesso');
$define('_CO_MTOOLS_' . 'ACTION', 'Ação');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Direitos ativos');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administração de blocos');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descrição');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centro, meio');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centro, esquerda');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centro, direita');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Esquerda');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Direita');
$define('_CO_MTOOLS_' . 'SIDE', 'Alinhamento');
$define('_CO_MTOOLS_' . 'TITLE', 'Título');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Visível');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Visível em');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Peso');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Permissões');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administração de blocos');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administração de blocos/grupos');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gerenciar');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Adicionar novo bloco');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Editar um bloco');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clonar um bloco');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grupos de administradores');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Tempo de cache');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administração de blocos');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Atualização concluída com sucesso');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gerenciamento de modelos');
$define('_CO_MTOOLS_' . 'GENERATE', 'Gerar');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nome do arquivo');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrar');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'A pasta "%s" existe');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'A pasta "%s" não existe. Crie a pasta especificada com CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Exibir botão das ferramentas de desenvolvimento?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Se sim, a aba "Migrar" e outras ferramentas de desenvolvimento ficarão visíveis para o administrador.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Comentários');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Banco de dados migrado para o esquema atual.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Atenção! Isto se destina apenas a desenvolvedores. Confirme a gravação do arquivo de esquema a partir do banco de dados atual.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Arquivo do esquema atual gravado');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nova versão: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponível</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Indisponível</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Deveria ter a permissão ( %d ), mas tem ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Criar pasta');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Definir a permissão');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'O diretório foi criado');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Não é possível criar o diretório');
$define('_CO_MTOOLS_' . 'PERMSET', 'A permissão foi definida');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Não é possível definir a permissão');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'O arquivo foi copiado');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Não é possível copiar o arquivo');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuração de imagens EXTERNAS');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Largura de exibição da imagem');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Largura em que a imagem é exibida');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Altura de exibição da imagem');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Altura em que a imagem é exibida');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuração de imagens EXTERNAS ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Caminho de envio de imagens');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Caminho para o envio de imagens');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Tamanho do arquivo de imagem (em bytes)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Tamanho máximo do arquivo de imagem (em bytes)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Estatísticas do módulo');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorias:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Itens');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Não publicados');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicados');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Rejeitados');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Aguardando revisão');

$define('_CO_MTOOLS_ERROR403', 'Você não tem permissão para ver esta página!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Número de caracteres para truncar o campo de texto longo');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Defina o número máximo de caracteres para truncar os campos de texto longo');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Tem certeza de que deseja excluir este bloco?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clonar');
$define('_CO_MTOOLS_CLONE_DSC', 'Clonar um módulo nunca foi tão fácil! Basta digitar o nome desejado e clicar no botão de envio!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clonar %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Escolha um nome para o novo módulo');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Não use caracteres especiais! <br>Não escolha um nome de diretório de módulo ou de tabela do banco de dados que já exista!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERRO: Nome de módulo inválido, tente outro!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERRO: Nome de módulo já em uso, tente outro!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Parabéns! %s foi criado com sucesso!<br>Talvez você queira fazer alterações nos arquivos de idioma.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Atenção, não foi possível criar o logotipo do novo módulo. Considere modificar assets/images/logo_module.png manualmente!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Desculpe, não foi possível criar o novo clone. Talvez seja necessário definir temporariamente a permissão de escrita (CHMOD 777) na pasta \'modules\' e tentar novamente.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Gerar marcação Schema por meio de JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Marque seu módulo com dados estruturados para ajudar os mecanismos de busca a entender melhor o conteúdo da sua página web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repositório não encontrado: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Versão lançada não encontrada: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Não foi possível renomear a pasta de envio, renomeie-a manualmente');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'O TCPDF for XOOPS não está instalado em /class/libraries/vendor/tecnickcom/tcpdf/ <br> Leia o /docs/readme.txt ou clique na aba Ajuda para saber como obtê-lo!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'A exportação falhou e nada foi exportado: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'A exportação do esquema do banco de dados não está disponível.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Não foi possível salvar as permissões do bloco nem restaurar as permissões anteriores. Verifique as permissões do bloco.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Não foi possível salvar as permissões do bloco; as permissões anteriores foram mantidas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Tabelas confirmadas: %s. Gravações de arquivos concluídas: %s. Tente copiar novamente as pastas que falharam ou restaure os dados e arquivos listados a partir do backup feito antes da importação. Remova os arquivos recém-criados.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'O módulo não tem arquivo de exemplo de permissões; suas permissões não foram alteradas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Linhas de permissão inválidas ignoradas: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'As tabelas foram alteradas sem uma transação, porque %s: uma falha não poderia ter sido desfeita.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'O arquivo de exemplo de permissões contém concessões de mais de um módulo, por isso foi ignorado; as permissões do módulo não foram alteradas.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Não foi possível ler por completo as chaves estrangeiras que referenciam %s. Verifique se a exclusão de linhas afetou outras tabelas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'O arquivo de exemplo de permissões não contém nenhuma concessão válida, por isso foi ignorado; as permissões do módulo não foram alteradas.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Algumas permissões de blocos foram salvas e outras não puderam ser; esses blocos mantiveram as permissões anteriores. Verifique as permissões dos blocos.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'O bloco foi excluído, mas não foi possível remover suas permissões. Verifique as permissões do bloco.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Um webmaster precisa exportar o arquivo referenciado %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'O nome ou a extensão do arquivo em %s não é permitido. Corrija a referência antes de exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Arquivo ausente em %s. Coloque o arquivo lá ou exclua o registro que faz referência a ele e exporte novamente.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'O arquivo %s aponta para fora da pasta de envio do módulo. Coloque-o dentro dessa pasta.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'O arquivo ou a pasta de envio de %s é um link. Use um arquivo e uma pasta comuns.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'O destino da exportação de %s não é seguro. Verifique o diretório de exemplos e seus links.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Não é possível criar a pasta de exportação para %s. Verifique as permissões do diretório e o espaço disponível.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Não é possível ler ou copiar %s. Verifique as permissões do arquivo e o espaço disponível.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'A soma de verificação de %s mudou durante a exportação. Aguarde o término das atualizações dos arquivos e tente novamente.');
