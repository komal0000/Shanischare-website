<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Upload
{
    private const MAX_WIDTH = 1800;

    /** Save an upload on the public disk. Big photos are shrunk so pages stay fast. */
    public static function store(UploadedFile $file, string $dir): string
    {
        $type = $file->getMimeType();
        if (in_array($type, ['image/jpeg', 'image/png', 'image/webp']) && extension_loaded('gd')) {
            [$width, $height] = getimagesize($file->getRealPath()) ?: [0, 0];
            if ($width > self::MAX_WIDTH) {
                $source = match ($type) {
                    'image/png' => imagecreatefrompng($file->getRealPath()),
                    'image/webp' => imagecreatefromwebp($file->getRealPath()),
                    default => imagecreatefromjpeg($file->getRealPath()),
                };
                $resized = imagescale($source, self::MAX_WIDTH, (int) round($height * self::MAX_WIDTH / $width));
                $path = $dir.'/'.Str::random(32).'.webp';
                ob_start();
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagewebp($resized, null, 82);
                Storage::disk('public')->put($path, ob_get_clean());

                return $path;
            }
        }

        return $file->store($dir, 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
