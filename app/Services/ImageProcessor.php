<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageProcessor
{
    /**
     * Store a private original and public WebP variants without upscaling.
     *
     * @return array<string, mixed>
     */
    public function store(
        UploadedFile|string $source,
        string $directory = 'media',
        ?string $publicDisk = null,
        ?string $originalDisk = null,
    ): array {
        $path = $source instanceof UploadedFile ? $source->getRealPath() : $source;

        if (! is_string($path) || ! is_file($path)) {
            throw new RuntimeException('Unable to read the image.');
        }

        $binary = file_get_contents($path);

        if ($binary === false) {
            throw new RuntimeException('Unable to read the image.');
        }

        $image = @imagecreatefromstring($binary);

        if (! $image) {
            throw new RuntimeException('The file is not a valid image.');
        }

        $image = $this->applyOrientation($image, $path);
        $image = $this->flatten($image);

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width < 1 || $height < 1 || $width > 12000 || $height > 12000) {
            throw new RuntimeException('Image dimensions are not supported.');
        }

        $id = (string) Str::uuid();
        $originalDisk ??= config('studio.originals_disk', 'local');
        $publicDisk ??= config('studio.media_disk', 'public');
        $originalPath = 'originals/'.$directory.'/'.$id.'.jpg';

        Storage::disk($originalDisk)->put($originalPath, $this->encodeJpeg($image, 90));

        $targets = [];

        foreach (config('studio.image_widths', [400, 800, 1200, 1920]) as $target) {
            if ((int) $target < $width) {
                $targets[] = (int) $target;
            }
        }

        $targets[] = min($width, (int) config('studio.image_max', 1920));
        $targets = array_values(array_unique($targets));
        sort($targets);

        $variants = [];

        foreach ($targets as $target) {
            $resized = $this->resize($image, $target);
            $variantPath = 'variants/'.$directory.'/'.$id.'/'.$target.'.webp';
            Storage::disk($publicDisk)->put($variantPath, $this->encodeWebp($resized));
            $variants[(string) $target] = $variantPath;
        }

        return [
            'disk' => $publicDisk,
            'original_disk' => $originalDisk,
            'original_path' => $originalPath,
            'variants' => $variants,
            'blur_data' => $this->blurData($image),
            'width' => $width,
            'height' => $height,
            'size' => strlen($binary),
            'mime' => 'image/jpeg',
            'extension' => 'jpg',
        ];
    }

    public function storePublicFile(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'ico'], true)) {
            throw new RuntimeException('This image format cannot be used.');
        }

        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
        Storage::disk(config('studio.media_disk', 'public'))->put($path, file_get_contents($file->getRealPath()));

        return $path;
    }

    public function largestPath(array $processed): ?string
    {
        $variants = $processed['variants'] ?? [];

        if ($variants === []) {
            return null;
        }

        ksort($variants, SORT_NUMERIC);

        return (string) end($variants);
    }

    public function deleteStored(?string $disk, ?string $path): void
    {
        if ($disk && $path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    private function applyOrientation(\GdImage $image, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => false,
        };

        return $rotated instanceof \GdImage ? $rotated : $image;
    }

    private function flatten(\GdImage $image): \GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $canvas = imagecreatetruecolor($width, $height);
        $ivory = imagecolorallocate($canvas, 248, 245, 239);
        imagefilledrectangle($canvas, 0, 0, $width, $height, $ivory);
        imagecopy($canvas, $image, 0, 0, 0, 0, $width, $height);

        return $canvas;
    }

    private function resize(\GdImage $image, int $targetWidth): \GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($targetWidth >= $width) {
            return $image;
        }

        $targetHeight = (int) max(1, round($height * ($targetWidth / $width)));
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $canvas;
    }

    private function encodeWebp(\GdImage $image): string
    {
        ob_start();
        $saved = imagewebp($image, null, (int) config('studio.webp_quality', 78));
        $contents = ob_get_clean();

        if ($saved && is_string($contents) && $contents !== '') {
            return $contents;
        }

        return $this->encodeJpeg($image, (int) config('studio.jpeg_quality', 86));
    }

    private function encodeJpeg(\GdImage $image, int $quality): string
    {
        ob_start();
        imagejpeg($image, null, $quality);

        return (string) ob_get_clean();
    }

    private function blurData(\GdImage $image): string
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $targetWidth = 24;
        $targetHeight = (int) max(1, round($height * ($targetWidth / max(1, $width))));
        $small = imagecreatetruecolor($targetWidth, $targetHeight);
        imagecopyresampled($small, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return 'data:image/jpeg;base64,'.base64_encode($this->encodeJpeg($small, 40));
    }
}
