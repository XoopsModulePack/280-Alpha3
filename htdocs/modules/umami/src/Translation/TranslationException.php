<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/** One exception type; `reason` tells callers (and tests) which rule refused the write. */
final class TranslationException extends \RuntimeException
{
    public const STALE_EDIT = 'stale-edit';
    public const PUBLISH_BLOCKED = 'publish-blocked';
    public const SLUG_TAKEN = 'slug-taken';
    public const NOT_FOUND = 'not-found';
    public const INVALID = 'invalid';

    /** @param list<string> $fields */
    public function __construct(public readonly string $reason, string $message, public readonly array $fields = [])
    {
        parent::__construct($message);
    }
}
