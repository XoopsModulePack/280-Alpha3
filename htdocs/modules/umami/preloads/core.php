<?php declare(strict_types=1);

/**
 * Register the module namespace during the XOOPS preload phase.
 */
final class UmamiCorePreload extends \XoopsPreloadItem
{
    /** @param array<string, mixed> $args */
    public static function eventCoreIncludeCommonEnd(array $args): void
    {
        require_once __DIR__ . '/autoloader.php';
    }

    /** Keep module content choices out of the core's UI-locale-only block cache. */
    public static function eventCoreClassTheme_blocksRetrieveBlocks(array $args): void
    {
        foreach ($args[2] ?? [] as $block) {
            if ('umami' === $block->getVar('dirname')) {
                // ponytail: render Umami blocks per request; add content-locale cache keys if profiling warrants it.
                $block->setVar('bcachetime', 0);
            }
        }
    }
}
