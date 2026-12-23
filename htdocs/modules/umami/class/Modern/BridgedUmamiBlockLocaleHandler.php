<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\HandlerToRepositoryBridge;

/** WRAP-stage adapter; opt in explicitly until legacy side effects are extracted. */
final class BridgedUmamiBlockLocaleHandler extends HandlerToRepositoryBridge
{
    public function __construct(?\XoopsDatabase $db = null)
    {
        $db ??= \XoopsDatabaseFactory::getDatabaseConnection();
        if (!$db instanceof \XoopsMySQLDatabase) {
            throw new \RuntimeException('umami requires XoopsMySQLDatabase.');
        }
        parent::__construct(new UmamiBlockLocaleRepository($db), UmamiBlockLocaleSchema::create(), $db, 'umami_block_locale', 'id');
    }
}
