<?php

declare(strict_types=1);

namespace XoopsModules\Umami\I18n;

use Xmf\I18n\Direction;
use Xmf\I18n\Locale\LocaleTag;
use Xmf\Request;
use Xmf\I18n\Translation;
use Xmf\I18n\Xoops\Registry\LocaleRegistry;
use XoopsModules\Umami\Helper;

final class LocaleResolver
{
    public static function current(): string
    {
        $explicit = self::isModulePage() ? self::explicit(Request::getString('locale', '', 'GET')) : null;
        if (null !== $explicit) {
            return $explicit;
        }
        $translation = Translation::getInstance();
        if (null !== $translation) {
            return self::normalize($translation->context()->tag);
        }

        $configured = (string) ($GLOBALS['xoopsConfig']['locale'] ?? $GLOBALS['xoopsConfig']['language'] ?? 'en');

        return self::normalize($configured);
    }

    public static function explicit(string $locale): ?string
    {
        if ('' === trim($locale)) {
            return null;
        }
        $canonical = LocaleTag::normalize($locale);

        return null !== $canonical && in_array($canonical, self::configured(), true) ? $canonical : null;
    }

    public static function normalize(string $locale): string
    {
        return LocaleTag::normalize($locale) ?? 'en';
    }

    public static function bcp47(?string $locale = null): string
    {
        return (LocaleTag::of($locale ?? self::current()) ?? new LocaleTag('en'))->bcp47();
    }

    /** @return list<string> Canonical content locales; independent of installed UI catalogs. */
    public static function configured(): array
    {
        $raw = self::config('content_locales', 'en,es');
        $configured = [];
        foreach (preg_split('/[\s,;]+/', $raw) ?: [] as $locale) {
            $canonical = LocaleTag::normalize($locale);
            if (null !== $canonical && strlen($canonical) <= 35 && !in_array($canonical, $configured, true)) {
                $configured[] = $canonical;
            }
        }

        return [] === $configured ? ['en', 'es'] : $configured;
    }

    public static function fallback(): string
    {
        $fallback = self::normalize(self::config('fallback_locale', 'en'));

        return in_array($fallback, self::configured(), true) ? $fallback : (self::configured()[0] ?? 'en');
    }

    /** @return list<string> */
    public static function fallbackChain(string $requested): array
    {
        $requested = self::normalize($requested);
        $chain = [$requested];
        $parent = explode('_', $requested, 2)[0];
        if ($parent !== $requested) {
            $chain[] = $parent;
        }
        $chain[] = self::fallback();
        $chain[] = 'en';

        return array_values(array_unique($chain));
    }

    /** @return list<array{locale:string,label:string,direction:string}> */
    public static function options(): array
    {
        $registry = null;
        $db = $GLOBALS['xoopsDB'] ?? null;
        if ($db instanceof \XoopsMySQLDatabase) {
            $registry = new LocaleRegistry($db);
        }
        $options = [];
        foreach (self::configured() as $locale) {
            $row = $registry?->byTag($locale);
            $tag = LocaleTag::of($locale);
            $label = (string) ($row?->nativeName ?? '');
            if ('' === $label && class_exists(\Locale::class)) {
                $label = (string) \Locale::getDisplayName($tag?->bcp47() ?? $locale, $tag?->bcp47() ?? $locale);
            }
            // Native names can be lowercase (CLDR "español"); a switcher shows them capitalised.
            $label = mb_strtoupper(mb_substr($label, 0, 1)) . mb_substr($label, 1);
            $options[] = [
                'locale' => $locale,
                'label' => '' !== $label ? $label : $locale,
                'direction' => (string) ($row?->direction ?: Direction::dir($locale)),
            ];
        }

        return $options;
    }

    private static function isModulePage(): bool
    {
        return is_object($GLOBALS['xoopsModule'] ?? null) && 'umami' === $GLOBALS['xoopsModule']->getVar('dirname');
    }

    private static function config(string $name, string $default): string
    {
        return self::isModulePage()
            ? (string) ($GLOBALS['xoopsModuleConfig'][$name] ?? $default)
            : (string) Helper::getInstance()->getConfig($name, $default);
    }
}
