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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Suporte da biblioteca GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versão da biblioteca GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Desativada</span> (Sem miniaturas disponíveis)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Ativada</span> (Miniaturas disponíveis)');
$define('_CO_MTOOLS_IMAGEINFO', 'Estado do servidor');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Tamanho máximo permitido de envio POST (diretiva post_max_size no php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Tamanho máximo permitido de carregamento (diretiva upload_max_filesize no php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limite de memória (diretiva memory_limit no php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versão meta do Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DESLIGADO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>LIGADO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Caminho no servidor até à raiz do XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Estado dos carregamentos no servidor: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informação obtida do ficheiro ini do PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Nota. O caminho de carregamento *TEM* de conter o caminho completo no servidor da sua pasta de carregamentos.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Imprimir</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Criar PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'A atualização falhou - não foi possível mudar o nome do campo \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'A atualização falhou - não foi possível adicionar novos campos');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'A atualização falhou - não foi possível mudar o nome da tabela \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Não foi possível criar a coluna na base de dados : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Este módulo requer o XOOPS %s+ (%s instalado)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Este módulo requer o PHP versão %s+ (%s instalado)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Não foi possível remover as etiquetas do módulo Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'As pastas de carregamento foram eliminadas');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Não foi possível eliminar o diretório %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Não foi possível eliminar %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Não foi possível carregar o plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Voltar à administração de ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Visão geral');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Exclusão de responsabilidade');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licença');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Suporte');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Gerar dados de teste');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Número de registos');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Idioma');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Semente (opcional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Adicionar');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Substituir');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'não existe gerador de texto para este idioma');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opções de geração inválidas.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulário inválido ou expirado. Abra o formulário novamente.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Substituir elimina todas as linhas existentes nestas tabelas.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Estas escritas não podem ser anuladas.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmar substituição');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Foram geradas %d linhas com a semente %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nenhuma linha foi alterada. Não foi possível copiar os carregamentos de exemplo para %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Compare estas escritas de ficheiros concluídas com a cópia de segurança anterior à importação e restaure-os se necessário: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Conjunto de dados');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'linhas');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importar dados de exemplo');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportar tabelas para YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'As exportações são guardadas numa pasta pública do módulo e devem conter apenas dados de exemplo.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Rótulo da exportação (opcional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Eliminar este conjunto de dados');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulário inválido ou expirado. Abra o formulário novamente.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Só é possível eliminar uma exportação local.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Eliminar %s e os respetivos carregamentos?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importar %s? Isto elimina TODOS os dados atuais do módulo. As alterações em MyISAM não podem ser anuladas.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'O exemplo usa a versão %s do módulo. A versão instalada é a %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Este conjunto não tem carregamentos. Os ficheiros referenciados podem estar em falta.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirmar');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Conjunto de dados removido.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Tentar novamente a eliminação de');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importar dados de exemplo (elimina TODOS os dados atuais)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Tem a certeza de que pretende importar os dados de exemplo? (Serão eliminados TODOS os dados atuais)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Dados de exemplo importados com êxito');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'As linhas dos dados de exemplo foram importadas, mas não foi possível copiar estas pastas (a cópia de ficheiros requer um webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportar tabelas para YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabelas exportadas para YAML com êxito');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Limpar dados de exemplo');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Os dados de exemplo foram limpos');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Tem a certeza de que pretende limpar os dados de exemplo? (Serão eliminados TODOS os dados atuais)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportar esquema da base de dados para YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Esquema da base de dados exportado para YAML com êxito');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERRO: A exportação do esquema da base de dados para YAML falhou');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Mostrar o botão de exemplo?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Se sim, o botão «Adicionar dados de exemplo» fica visível para o administrador. Na primeira instalação, a predefinição é Sim.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ocultar os botões de importação');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Mostrar os botões de importação');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'A importação dos dados de exemplo falhou');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirmar');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Percorrer os itens por ordem alfabética</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Outro');
$define('_CO_MTOOLS_' . 'ALL', 'Todos');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Direitos de acesso');
$define('_CO_MTOOLS_' . 'ACTION', 'Ação');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Direitos ativos');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administração de blocos');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descrição');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centro ao meio');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centro à esquerda');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centro à direita');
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

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gerir');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Adicionar um novo bloco');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Editar um bloco');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clonar um bloco');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grupos de administração');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Tempo de cache');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administração de blocos');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Atualização bem-sucedida');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gestão de modelos');
$define('_CO_MTOOLS_' . 'GENERATE', 'Gerar');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nome do ficheiro');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrar');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'A pasta «%s» existe');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'A pasta «%s» não existe. Crie a pasta indicada com CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Mostrar o botão das ferramentas de desenvolvimento?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Se sim, o separador «Migrar» e outras ferramentas de desenvolvimento ficam visíveis para o administrador.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Comentários');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Base de dados migrada para o esquema atual.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Aviso! Destina-se apenas a programadores. Confirme a escrita do ficheiro de esquema a partir da base de dados atual.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Ficheiro do esquema atual escrito');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nova versão: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponível</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Não disponível</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Devia ter a permissão ( %d ), mas tem ( %d )</span>');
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

$define('_CO_MTOOLS_FILECOPIED', 'O ficheiro foi copiado');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Não é possível copiar o ficheiro');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuração de imagens EXTERNAS');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Largura de apresentação da imagem');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Largura de apresentação da imagem');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Altura de apresentação da imagem');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Altura de apresentação da imagem');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuração de imagens EXTERNAS ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Caminho de carregamento de imagens');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Caminho para carregar imagens');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Tamanho do ficheiro de imagem (em bytes)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Tamanho máximo do ficheiro de imagem (em bytes)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Estatísticas do módulo');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorias:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Itens');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Não publicados');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicados');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Rejeitados');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Submetidos');

$define('_CO_MTOOLS_ERROR403', 'Não tem permissão para ver esta página!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Número de caracteres a que truncar o campo de texto longo');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Defina o número máximo de caracteres a que truncar os campos de texto longo');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Tem a certeza de que pretende eliminar este bloco?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clonar');
$define('_CO_MTOOLS_CLONE_DSC', 'Clonar um módulo nunca foi tão fácil! Basta escrever o nome que pretende e premir o botão de envio!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clonar %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Escolha um nome para o novo módulo');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Não utilize caracteres especiais! <br>Não escolha um nome de diretório de módulo nem um nome de tabela da base de dados já existente!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERRO: Nome de módulo inválido, tente outro!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERRO: O nome do módulo já está a ser utilizado, tente outro!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Parabéns! %s foi criado com êxito!<br>Poderá querer fazer alterações nos ficheiros de idioma.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Atenção, não foi possível criar o logótipo do novo módulo. Considere modificar assets/images/logo_module.png manualmente!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Lamentamos, não foi possível criar o novo clone. Talvez precise de definir temporariamente permissões de escrita (CHMOD 777) na pasta \'modules\' e tentar novamente.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Gerar marcação Schema através de JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Marque o seu módulo com dados estruturados para ajudar os motores de pesquisa a compreender melhor o conteúdo da sua página Web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repositório não encontrado: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Versão lançada não encontrada: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Não foi possível mudar o nome da pasta de carregamentos, mude-o manualmente');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'O TCPDF for XOOPS não está instalado em /class/libraries/vendor/tecnickcom/tcpdf/ <br> Leia o ficheiro /docs/readme.txt ou clique no separador Ajuda para saber como obtê-lo!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'A exportação falhou e nada foi exportado: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'A exportação do esquema da base de dados não está disponível.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Não foi possível guardar as permissões do bloco nem restaurar as permissões anteriores. Verifique as permissões do bloco.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Não foi possível guardar as permissões do bloco; as permissões anteriores foram mantidas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Tabelas confirmadas: %s. Escritas de ficheiros concluídas: %s. Tente copiar novamente as pastas que falharam ou restaure os dados e ficheiros indicados a partir da cópia de segurança anterior à importação. Remova os ficheiros criados de novo.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'O módulo não tem um ficheiro de exemplo de permissões; as suas permissões não foram alteradas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Linhas de permissões inválidas ignoradas: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'As tabelas foram alteradas sem uma transação, porque %s: uma falha não poderia ter sido anulada.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'O ficheiro de exemplo de permissões contém concessões de mais do que um módulo, pelo que foi ignorado; as permissões do módulo não foram alteradas.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Não foi possível ler por completo as chaves estrangeiras que referenciam %s. Verifique se a eliminação de linhas afetou outras tabelas.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'O ficheiro de exemplo de permissões não contém nenhuma concessão válida, pelo que foi ignorado; as permissões do módulo não foram alteradas.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Algumas permissões de blocos foram guardadas e outras não puderam ser; esses blocos mantiveram as permissões anteriores. Verifique as permissões dos blocos.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'O bloco foi eliminado, mas não foi possível remover as respetivas permissões. Verifique as permissões do bloco.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'O ficheiro referenciado %s tem de ser exportado por um webmaster.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'O nome ou a extensão do ficheiro em %s não é permitido. Corrija a referência antes de exportar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Ficheiro em falta em %s. Coloque lá o ficheiro ou elimine o registo que o referencia e exporte novamente.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'O ficheiro %s aponta para fora da pasta de carregamentos do módulo. Coloque-o dentro dessa pasta.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'O ficheiro ou a pasta de carregamentos de %s é uma ligação. Utilize um ficheiro e uma pasta normais.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'O destino da exportação de %s não é seguro. Verifique o diretório de exemplo e as respetivas ligações.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Não é possível criar a pasta de exportação para %s. Verifique as permissões do diretório e o espaço disponível.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Não é possível ler ou copiar %s. Verifique as permissões do ficheiro e o espaço disponível.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'A soma de verificação de %s mudou durante a exportação. Aguarde que as atualizações do ficheiro terminem e tente novamente.');
