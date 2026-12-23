<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/**
 * Exact-match translation memory (the 2.8 twin of xmf_translation_memory).
 *
 * Only reviewed segments may enter: otherwise an unreviewed machine translation
 * would come back as origin `tm` and walk past the publish gate.
 * Domain is `{module}.{field}`, so "home" the page and "home" the ingredient never collide.
 */
final class TranslationMemory
{
    public function __construct(private readonly Sql $sql, private readonly Canonicalizer $canon)
    {
    }

    public function lookup(string $sourceLocale, string $targetLocale, string $domain, string $sourceText): ?string
    {
        $row = $this->sql->one('SELECT target_text FROM ' . $this->sql->shared('translation_memory')
            . ' WHERE source_locale = ' . $this->sql->q(LocaleChain::canonical($sourceLocale))
            . ' AND target_locale = ' . $this->sql->q(LocaleChain::canonical($targetLocale))
            . ' AND domain = ' . $this->sql->q($domain)
            . ' AND source_hash = ' . $this->sql->q($this->canon->hash($this->canon->text($sourceText))));

        return null === $row ? null : (string) $row['target_text'];
    }

    public function remember(string $sourceLocale, string $targetLocale, string $domain, string $sourceText, string $targetText, string $origin, int $reviewedBy, int $reviewedAt): void
    {
        if ($reviewedBy <= 0) {
            throw new TranslationException(TranslationException::INVALID, 'Only reviewed segments may enter translation memory.');
        }
        $source = $this->canon->text($sourceText);
        $this->sql->exec('INSERT INTO ' . $this->sql->shared('translation_memory')
            . ' (source_locale, target_locale, domain, source_hash, source_text, target_text, origin, reviewed_by, reviewed_at) VALUES ('
            . $this->sql->q(LocaleChain::canonical($sourceLocale)) . ', ' . $this->sql->q(LocaleChain::canonical($targetLocale)) . ', '
            . $this->sql->q($domain) . ', ' . $this->sql->q($this->canon->hash($source)) . ', ' . $this->sql->q($source) . ', '
            . $this->sql->q($this->canon->text($targetText)) . ', ' . $this->sql->q($origin) . ", {$reviewedBy}, {$reviewedAt})"
            . ' ON DUPLICATE KEY UPDATE target_text = VALUES(target_text), origin = VALUES(origin),'
            . ' reviewed_by = VALUES(reviewed_by), reviewed_at = VALUES(reviewed_at)');
    }
}
