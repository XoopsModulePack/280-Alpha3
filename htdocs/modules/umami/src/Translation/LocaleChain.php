<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/**
 * Content fallback chains from the locale registry's one-hop `fallback_tag`.
 *
 * The chain is the registry's, never a module's: es-419 -> es -> (site default).
 * Walking stops at a cycle or an unknown tag, and always ends at the site default.
 */
final class LocaleChain
{
    /** @param array<string, string> $fallbackByTag canonical tag => canonical fallback tag ('' = none) */
    private function __construct(private readonly array $fallbackByTag, private readonly string $siteDefault)
    {
    }

    /** @param array<string, string> $fallbackByTag */
    public static function fromMap(array $fallbackByTag, string $siteDefault): self
    {
        $map = [];
        foreach ($fallbackByTag as $tag => $fallback) {
            $map[self::canonical((string) $tag)] = '' === $fallback ? '' : self::canonical($fallback);
        }

        return new self($map, self::canonical($siteDefault));
    }

    /** Built from 2.8's Xmf locale registry rows (tag, fallbackTag). */
    public static function fromRegistry(\Xmf\I18n\Xoops\Registry\LocaleRegistry $registry, string $siteDefault): self
    {
        $map = [];
        foreach ($registry->enabled() as $row) {
            $map[$row->tag] = $row->fallbackTag;
        }

        return self::fromMap($map, $siteDefault);
    }

    /** @return list<string> */
    public function for(string $locale): array
    {
        $chain = [];
        $tag = self::canonical($locale);
        while ('' !== $tag && !in_array($tag, $chain, true)) {
            $chain[] = $tag;
            $tag = $this->fallbackByTag[$tag] ?? '';
        }
        if (!in_array($this->siteDefault, $chain, true)) {
            $chain[] = $this->siteDefault;
        }

        return $chain;
    }

    /** BCP 47 casing: language lower, script Title, region upper (es-419, zh-Hant-TW, sr-Latn). */
    public static function canonical(string $tag): string
    {
        $parts = preg_split('/[-_]/', trim($tag)) ?: [];
        foreach ($parts as $i => $part) {
            $parts[$i] = match (true) {
                0 === $i => strtolower($part),
                4 === strlen($part) && ctype_alpha($part) => ucfirst(strtolower($part)),
                2 === strlen($part) || (3 === strlen($part) && ctype_digit($part)) => strtoupper($part),
                default => strtolower($part),
            };
        }
        $canonical = implode('-', array_filter($parts, static fn (string $p): bool => '' !== $p));
        if (strlen($canonical) > 35 || !preg_match('/^[a-z]{2,8}(-[A-Za-z0-9]{1,8})*$/', $canonical)) {
            throw new \InvalidArgumentException('Not a BCP 47 tag: ' . $tag);
        }

        return $canonical;
    }
}
