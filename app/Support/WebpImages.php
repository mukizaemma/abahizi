<?php

namespace App\Support;

/**
 * Lighter WebP copies of uploaded photos.
 *
 * Originals in storage/app/public are never modified. Each JPG/PNG gets a copy at
 * storage/app/public/_webp/<same path>.webp (e.g. images/a.jpg → _webp/images/a.jpg.webp),
 * resized to at most MAX_EDGE pixels. Delete the _webp folder to undo everything.
 */
class WebpImages
{
    public const DIR = '_webp';

    public const MAX_EDGE = 2000;

    public const QUALITY = 78;

    /** Files smaller than this are already light enough. */
    public const MIN_BYTES = 40 * 1024;

    public static function root(): string
    {
        return storage_path('app/public');
    }

    public static function webpPathFor(string $relative): string
    {
        return static::root() . '/' . static::DIR . '/' . ltrim($relative, '/') . '.webp';
    }

    public static function supported(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromjpeg');
    }

    /**
     * Create or refresh the WebP copy for one file (path relative to storage/app/public).
     *
     * @return array{status: string, before: int, after: int}
     */
    public static function convert(string $relative, bool $dryRun = false): array
    {
        $source = static::root() . '/' . ltrim($relative, '/');
        $before = (int) @filesize($source);
        $target = static::webpPathFor($relative);

        if ($before < static::MIN_BYTES) {
            return ['status' => 'small', 'before' => $before, 'after' => $before];
        }
        if (is_file($target) && filemtime($target) >= filemtime($source)) {
            return ['status' => 'fresh', 'before' => $before, 'after' => (int) filesize($target)];
        }

        $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        $image = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($source),
            'png' => @imagecreatefrompng($source),
            default => false,
        };
        if (! $image) {
            return ['status' => 'unreadable', 'before' => $before, 'after' => $before];
        }

        if ($ext === 'png') {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        } elseif (function_exists('exif_read_data')) {
            $image = static::applyExifOrientation($image, $source);
        }

        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, static::MAX_EDGE / max($w, $h));
        if ($scale < 1) {
            $resized = imagescale($image, (int) round($w * $scale), (int) round($h * $scale), IMG_BICUBIC);
            if ($resized) {
                imagedestroy($image);
                $image = $resized;
                if ($ext === 'png') {
                    imagesavealpha($image, true);
                }
            }
        }

        $tmp = tempnam(sys_get_temp_dir(), 'webp');
        imagewebp($image, $tmp, static::QUALITY);
        imagedestroy($image);
        $after = (int) filesize($tmp);

        // Only keep the copy when it is clearly lighter.
        if ($after <= 0 || $after > $before * 0.9) {
            @unlink($tmp);
            if (! $dryRun && is_file($target)) {
                @unlink($target);
            }

            return ['status' => 'no-gain', 'before' => $before, 'after' => $before];
        }

        if ($dryRun) {
            @unlink($tmp);

            return ['status' => 'would-convert', 'before' => $before, 'after' => $after];
        }

        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0755, true);
        }
        rename($tmp, $target);
        @chmod($target, 0644);

        return ['status' => 'converted', 'before' => $before, 'after' => $after];
    }

    /**
     * @param  \GdImage  $image
     * @return \GdImage
     */
    protected static function applyExifOrientation($image, string $source)
    {
        $exif = @exif_read_data($source);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };
        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /**
     * Replace /storage/… .jpg/.png image URLs in HTML with their WebP copy when one exists.
     * Only touches src, srcset, data-background, href and CSS url(...) — never meta tags,
     * so link previews keep the original JPG/PNG.
     */
    public static function rewriteHtml(string $html): string
    {
        $base = rtrim(asset('storage'), '/');
        $basePath = parse_url($base, PHP_URL_PATH) ?: '/storage';
        $cache = [];

        $swap = function (string $url) use ($basePath, &$cache): string {
            $path = parse_url(html_entity_decode($url), PHP_URL_PATH);
            if (! $path || ! str_starts_with($path, $basePath . '/')) {
                return $url;
            }
            $relative = rawurldecode(substr($path, strlen($basePath) + 1));
            if (str_starts_with($relative, static::DIR . '/') || str_contains($relative, '..')) {
                return $url;
            }
            if (! array_key_exists($relative, $cache)) {
                $cache[$relative] = is_file(static::webpPathFor($relative));
            }
            if (! $cache[$relative]) {
                return $url;
            }

            $webpPath = $basePath . '/' . static::DIR . '/' . substr($path, strlen($basePath) + 1) . '.webp';

            return str_replace($path, $webpPath, $url);
        };

        $imageUrl = '[^"\'\s)]+?\.(?:jpe?g|png)(?:\?[^"\'\s)]*)?';

        // attributes: src="…", data-background="…", href="…", data-src="…"
        $html = preg_replace_callback(
            '/\b(src|data-src|data-background|href)=(["\'])(' . $imageUrl . ')\2/i',
            fn ($m) => $m[1] . '=' . $m[2] . $swap($m[3]) . $m[2],
            $html
        );

        // CSS url(…) in inline styles
        $html = preg_replace_callback(
            '/url\(\s*(["\']?)(' . $imageUrl . ')\1\s*\)/i',
            fn ($m) => 'url(' . $m[1] . $swap($m[2]) . $m[1] . ')',
            $html
        );

        return $html;
    }
}
