<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

use Xoops\Helpers\Service\HtmlSanitizer;

/**
 * The one normalisation every write path uses (importer, admin editors, MT prefill).
 *
 * Two serialisers would produce two hashes for the same text and mark every field
 * stale on first open, so nothing hashes stored values any other way.
 */
final class Canonicalizer
{
    public function text(string $value): string
    {
        if (class_exists(\Normalizer::class)) {
            $value = \Normalizer::normalize($value, \Normalizer::FORM_C) ?: $value;
        }
        $value = str_replace(["\r\n", "\r"], "\n", $value);

        return trim(preg_replace('/[ \t]+\n/', "\n", $value) ?? $value);
    }

    public function html(string $value): string
    {
        $value = $this->text($value);
        // Templates print HTML fields raw, so this must fail closed: no purifier, no markup.
        $value = HtmlSanitizer::isAvailable() ? (HtmlSanitizer::purify($value) ?? htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'))
            : htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return $this->text($value);
    }

    public function value(string $value, bool $isHtml): string
    {
        return $isHtml ? $this->html($value) : $this->text($value);
    }

    public function hash(string $canonicalValue): string
    {
        return hash('sha256', $canonicalValue);
    }
}
