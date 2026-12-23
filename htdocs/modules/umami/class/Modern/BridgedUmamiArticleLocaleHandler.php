<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\HandlerToRepositoryBridge;

/** WRAP-stage adapter; opt in explicitly until legacy side effects are extracted. */
final class BridgedUmamiArticleLocaleHandler extends HandlerToRepositoryBridge
{
    public function __construct(?\XoopsDatabase $db = null)
    {
        $db ??= \XoopsDatabaseFactory::getDatabaseConnection();
        if (!$db instanceof \XoopsMySQLDatabase) {
            throw new \RuntimeException('umami requires XoopsMySQLDatabase.');
        }
        parent::__construct(new UmamiArticleLocaleRepository($db), UmamiArticleLocaleSchema::create(), $db, 'umami_article_locale', 'id');
    }
}
