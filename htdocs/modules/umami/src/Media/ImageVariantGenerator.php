<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Media;

/** Generates deterministic, same-format responsive derivatives beside an image. */
final class ImageVariantGenerator
{
    /** @param list<int> $widths @return list<array{file_name:string,path:string,width:int,height:int}> */
    public static function generate(string $sourcePath, string $publicName, array $widths = [480, 1200]): array
    {
        if (!extension_loaded('gd')) {
            return [];
        }

        $info = @getimagesize($sourcePath);
        if (!is_array($info) || !isset($info[0], $info[1], $info['mime'])) {
            return [];
        }
        $sourceWidth = (int) $info[0];
        $sourceHeight = (int) $info[1];
        $mime = (string) $info['mime'];
        if ($sourceWidth < 2 || $sourceHeight < 2 || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return [];
        }
        $source = self::open($sourcePath, $mime);
        if (!$source instanceof \GdImage) {
            return [];
        }
        $variants = [];
        foreach (array_values(array_unique(array_map('intval', $widths))) as $width) {
            if ($width < 1 || $width >= $sourceWidth) {
                continue;
            }
            $height = max(1, (int) round($sourceHeight * ($width / $sourceWidth)));
            $canvas = imagecreatetruecolor($width, $height);
            if (!$canvas instanceof \GdImage) {
                continue;
            }
            if (in_array($mime, ['image/png', 'image/webp'], true)) {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefilledrectangle($canvas, 0, 0, $width, $height, $transparent);
            }
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);
            $fileName = self::variantName($publicName, $width);
            $path = dirname($sourcePath) . DIRECTORY_SEPARATOR . basename($fileName);
            $saved = match ($mime) {
                'image/jpeg' => imagejpeg($canvas, $path, 84),
                'image/png' => imagepng($canvas, $path, 7),
                'image/webp' => imagewebp($canvas, $path, 84),
                default => false,
            };
            if ($saved) {
                $variants[] = ['file_name' => $fileName, 'path' => $path, 'width' => $width, 'height' => $height];
            }
        }

        return $variants;
    }

    public static function variantName(string $publicName, int $width): string
    {
        $directory = str_replace('\\', '/', dirname($publicName));
        $prefix = '.' === $directory ? '' : $directory . '/';
        $extension = strtolower(pathinfo($publicName, PATHINFO_EXTENSION));
        $stem = pathinfo($publicName, PATHINFO_FILENAME);

        return $prefix . $stem . '-' . $width . 'w.' . $extension;
    }

    private static function open(string $path, string $mime): \GdImage|false
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
            default => false,
        };
    }
}
