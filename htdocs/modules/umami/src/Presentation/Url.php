<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Presentation;

final class Url
{
    /** Preserve the request path (including a subdirectory install) when switching content language. */
    public static function language(string $requestUri, string $locale): string
    {
        $parts = parse_url($requestUri);
        $path = '/' . ltrim((string) ($parts['path'] ?? '/modules/umami/'), '/');
        $query = [];
        parse_str((string) ($parts['query'] ?? ''), $query);
        $query['locale'] = \XoopsModules\Umami\I18n\LocaleResolver::normalize($locale);

        return $path . '?' . http_build_query($query);
    }

    public static function content(array $row): string
    {
        $type = (string) ($row['type'] ?? 'page');
        $id   = (int) ($row['id'] ?? 0);
        $file = match ($type) {
            'article' => 'article.php',
            'recipe' => 'recipe.php',
            default => 'page.php',
        };

        return XOOPS_URL . '/modules/umami/' . $file . '?' . http_build_query([
            'id' => $id,
            'locale' => isset($row['content_locale'])
                ? \XoopsModules\Umami\I18n\LocaleResolver::normalize((string) $row['content_locale'])
                : \XoopsModules\Umami\I18n\LocaleResolver::current(),
        ]);
    }

    public static function asset(string $file): string
    {
        if (str_starts_with($file, 'uploads/umami/')) {
            return XOOPS_UPLOAD_URL . '/umami/' . rawurlencode(basename($file));
        }

        return XOOPS_URL . '/modules/umami/assets/images/content/' . rawurlencode(basename($file));
    }

    public static function imageSrcset(string $file, int $sourceWidth): string
    {
        if ('' === $file || $sourceWidth < 1) {
            return '';
        }
        $candidates = [];
        foreach ([480, 1200] as $width) {
            if ($width >= $sourceWidth) {
                continue;
            }
            $variant = \XoopsModules\Umami\Media\ImageVariantGenerator::variantName($file, $width);
            $path = str_starts_with($variant, 'uploads/umami/')
                ? XOOPS_UPLOAD_PATH . '/umami/' . basename($variant)
                : XOOPS_ROOT_PATH . '/modules/umami/assets/images/content/' . basename($variant);
            if (is_file($path)) {
                $candidates[] = self::asset($variant) . ' ' . $width . 'w';
            }
        }
        $candidates[] = self::asset($file) . ' ' . $sourceWidth . 'w';

        return implode(', ', $candidates);
    }
}
