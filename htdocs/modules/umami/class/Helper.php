<?php declare(strict_types=1);

namespace XoopsModules\Umami;

use RuntimeException;

/**
 * Module-local facade for configuration, language catalogs, and handlers.
 */
class Helper extends \Xmf\Module\Helper
{
    /** Prefix of the shared translation-service tables (Sql::shared): umami_* twins until they move to xmf_*. */
    public const SHARED_TABLES = 'umami';

    public $debug;

    public function __construct(bool $debug = false)
    {
        $this->debug = $debug;
        parent::__construct(basename(dirname(__DIR__)));
    }

    public static function getInstance(bool $debug = false): self
    {
        static $instance;
        if (!$instance instanceof self) {
            $instance = new static($debug);
        }

        return $instance;
    }

    public function getDirname(): string
    {
        return $this->dirname;
    }

    public function repository(): Infrastructure\ContentRepository
    {
        /** @var \XoopsMySQLDatabase $db */
        $db = \XoopsDatabaseFactory::getDatabaseConnection();

        return new Infrastructure\ContentRepository($db);
    }

    public function getHandler($name)
    {
        $class = __NAMESPACE__ . '\\' . ucfirst((string) $name) . 'Handler';
        if (!class_exists($class)) {
            throw new RuntimeException("Class '{$class}' not found");
        }

        /** @var \XoopsMySQLDatabase $db */
        $db = \XoopsDatabaseFactory::getDatabaseConnection();
        $this->addLog("Getting handler '{$name}'");

        return new $class($db, self::getInstance());
    }
}
