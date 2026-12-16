<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

/**
 * Server-side safety net: any uploaded JPG/PNG/WebP photo over 700 KB is resized and
 * re-compressed before the controller stores it. (The admin photo picker already does
 * this in the browser; this catches uploads that bypass it.)
 *
 * Transparent PNGs stay PNG. Opaque PNG photos become JPG, the format they belong in.
 * GIFs are left alone so animations survive.
 */
class ResizeLargeUploads
{
    public const MAX_BYTES = 700 * 1024;

    public const MAX_EDGE = 2400;

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->files->count() > 0 && function_exists('imagecreatefromjpeg')) {
            $changed = false;
            $files = $this->walk($request->files->all(), $changed);
            if ($changed) {
                $request->files->replace($files);
                // Laravel caches converted files; make it rebuild them from the new bag.
                (function () {
                    $this->convertedFiles = null;
                })->call($request);
            }
        }

        return $next($request);
    }

    private function walk(array $files, bool &$changed): array
    {
        foreach ($files as $key => $file) {
            if (is_array($file)) {
                $files[$key] = $this->walk($file, $changed);
            } elseif ($file instanceof UploadedFile) {
                $next = $this->shrink($file);
                if ($next !== $file) {
                    $files[$key] = $next;
                    $changed = true;
                }
            }
        }

        return $files;
    }

    private function shrink(UploadedFile $file): UploadedFile
    {
        if (! $file->isValid() || $file->getSize() <= self::MAX_BYTES) {
            return $file;
        }

        $path = $file->getPathname();
        $info = @getimagesize($path);
        $type = $info[2] ?? null;
        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };
        if (! $image) {
            return $file;
        }

        if ($type === IMAGETYPE_JPEG) {
            $image = $this->orient($image, $path);
        }

        $keepAlpha = $type === IMAGETYPE_PNG && $this->hasTransparency($image);
        $format = match (true) {
            $keepAlpha => 'png',
            $type === IMAGETYPE_WEBP => 'webp',
            default => 'jpg',
        };

        $edge = min(self::MAX_EDGE, max(imagesx($image), imagesy($image)));
        $quality = 84;
        $bytes = null;

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $bytes = $this->encode($image, $edge, $format, $quality);
            if ($bytes !== null && strlen($bytes) <= self::MAX_BYTES) {
                break;
            }
            if ($format !== 'png' && $quality > 68) {
                $quality -= 8;
            } else {
                $edge = (int) round($edge * 0.82);
            }
        }
        imagedestroy($image);

        if ($bytes === null || strlen($bytes) >= $file->getSize()) {
            return $file;
        }

        // Overwrite the uploaded temp file in place, so it still counts as a real upload.
        file_put_contents($path, $bytes);
        clearstatcache(true, $path);

        $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'photo';
        $mime = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][$format];

        return new UploadedFile($path, $base . '.' . $format, $mime, UPLOAD_ERR_OK);
    }

    /** @param \GdImage $image */
    private function encode($image, int $edge, string $format, int $quality): ?string
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, $edge / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $canvas = imagecreatetruecolor($nw, $nh);
        if ($format === 'png' || $format === 'webp') {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        } else {
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        }
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        $ok = match ($format) {
            'png' => imagepng($canvas, null, 9),
            'webp' => imagewebp($canvas, null, $quality),
            default => imagejpeg($canvas, null, $quality),
        };
        $bytes = ob_get_clean();
        imagedestroy($canvas);

        return $ok && $bytes !== false ? $bytes : null;
    }

    /** @param \GdImage $image */
    private function hasTransparency($image): bool
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $step = max(1, (int) floor(max($w, $h) / 120));
        for ($y = 0; $y < $h; $y += $step) {
            for ($x = 0; $x < $w; $x += $step) {
                if (((imagecolorat($image, $x, $y) >> 24) & 0x7F) > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /** @param \GdImage $image */
    private function orient($image, string $path)
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }
        $orientation = (int) (@exif_read_data($path)['Orientation'] ?? 1);
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle === 0) {
            return $image;
        }
        $rotated = imagerotate($image, $angle, 0);
        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }
}
