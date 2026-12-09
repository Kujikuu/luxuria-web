<?php

namespace App\Services;

use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Turns property photos on the public disk into compressed WebP files.
 */
class PropertyImageOptimizer
{
    public const MAX_WIDTH = 1920;

    public const QUALITY = 80;

    /**
     * Converts each local photo that is not WebP yet and returns the new paths in the same order.
     * Paths that cannot be converted (external URLs, missing or unreadable files) are kept as they are.
     *
     * @param  list<string>  $paths
     * @return list<string>
     */
    public function optimizeAll(array $paths, bool $deleteOriginals = false): array
    {
        return array_values(array_map(
            fn (string $path): string => $this->optimize($path, $deleteOriginals) ?? $path,
            $paths,
        ));
    }

    /**
     * Returns the WebP path, or null when the photo was left untouched.
     */
    public function optimize(string $path, bool $deleteOriginal = false): ?string
    {
        if (! $this->needsOptimizing($path)) {
            return null;
        }

        $disk = $this->disk();

        if (! $disk->exists($path)) {
            return null;
        }

        $image = @imagecreatefromstring($disk->get($path));

        if (! $image instanceof GdImage) {
            Log::warning("Property photo could not be read for WebP conversion: {$path}");

            return null;
        }

        $webp = $this->encode($this->resize($image));

        if ($webp === null) {
            Log::warning("Property photo could not be encoded as WebP: {$path}");

            return null;
        }

        $target = $this->webpPathFor($path);
        $disk->put($target, $webp);

        if ($deleteOriginal && $target !== $path) {
            $disk->delete($path);
        }

        return $target;
    }

    public function needsOptimizing(string $path): bool
    {
        return ! Str::startsWith($path, ['http://', 'https://', '/'])
            && strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'webp';
    }

    public function webpPathFor(string $path): string
    {
        $directory = pathinfo($path, PATHINFO_DIRNAME);
        $name = pathinfo($path, PATHINFO_FILENAME).'.webp';

        return $directory === '.' ? $name : "{$directory}/{$name}";
    }

    private function resize(GdImage $image): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= self::MAX_WIDTH) {
            return $image;
        }

        $newHeight = (int) round($height * self::MAX_WIDTH / $width);
        $resized = imagecreatetruecolor(self::MAX_WIDTH, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, self::MAX_WIDTH, $newHeight, $width, $height);

        return $resized;
    }

    private function encode(GdImage $image): ?string
    {
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        ob_start();
        $encoded = imagewebp($image, null, self::QUALITY);
        $data = ob_get_clean();

        return $encoded && is_string($data) && $data !== '' ? $data : null;
    }

    private function disk(): Filesystem
    {
        return Storage::disk('public');
    }
}
