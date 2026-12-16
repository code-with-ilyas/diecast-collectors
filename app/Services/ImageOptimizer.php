<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Image uploads ko mehfooz aur tez banane wali service (P0 Fix 4 + image optimization).
 *
 * - Har upload Storage 'public' disk par jata hai (0777 wala purana tareeqa khatam)
 * - Bari image max 1200px tak resize hoti hai
 * - Product images ke liye ~400px thumbnail bhi banta hai (cards/lists tez load hon)
 * - WebP support ho to WebP, warna optimized JPEG/PNG (GD istemal hota hai,
 *   koi nayi dependency nahi)
 */
class ImageOptimizer
{
    public const MAX_WIDTH = 1200;
    public const THUMB_WIDTH = 400;

    /**
     * Uploaded image ko optimize karke public disk par store karo.
     *
     * @return array{path: string, thumbnail_path: string|null}
     */
    public function store(UploadedFile $file, string $directory, bool $withThumbnail = false): array
    {
        $sourcePath = $this->sourcePath($file);
        $image = $this->loadImage($sourcePath);

        // GD se load na ho to asal file waisay hi store kar do (upload fail na ho)
        if ($image === null) {
            return ['path' => $this->storeOriginal($file, $directory), 'thumbnail_path' => null];
        }

        $baseName = time() . '_' . Str::random(10);
        $extension = $this->outputExtension($sourcePath);

        $mainPath = $directory . '/' . $baseName . '.' . $extension;
        $this->saveResized($image, $mainPath, self::MAX_WIDTH, $extension);

        $thumbnailPath = null;
        if ($withThumbnail) {
            $thumbnailPath = $directory . '/thumbs/' . $baseName . '.' . $extension;
            $this->saveResized($image, $thumbnailPath, self::THUMB_WIDTH, $extension);
        }

        imagedestroy($image);

        return ['path' => $mainPath, 'thumbnail_path' => $thumbnailPath];
    }

    /**
     * Profile photo (avatar) store karo: beech se square crop karke
     * 400x400 resize. Circle avatar mein har photo saaf dikhti hai.
     *
     * Photo seedha public/uploads/avatars mein jati hai (SuperMart wala
     * tareeqa) — storage link par inhesaar nahi, browser ko file seedhi
     * milti hai.
     *
     * @return string Stored path (public folder ke andar, maslan uploads/avatars/x.webp)
     */
    public function storeAvatar(UploadedFile $file): string
    {
        $sourcePath = $this->sourcePath($file);
        $image = $this->loadImage($sourcePath);

        // GD se load na ho to asal file waisay hi store kar do
        if ($image === null) {
            return $this->storeOriginalToPublic($file, 'uploads/avatars');
        }

        $extension = $this->outputExtension($sourcePath);
        $path = 'uploads/avatars/' . time() . '_' . Str::random(10) . '.' . $extension;

        $width = imagesx($image);
        $height = imagesy($image);
        $side = min($width, $height);
        $srcX = (int) (($width - $side) / 2);
        $srcY = (int) (($height - $side) / 2);

        $square = imagecreatetruecolor(400, 400);
        imagealphablending($square, false);
        imagesavealpha($square, true);
        $transparent = imagecolorallocatealpha($square, 0, 0, 0, 127);
        imagefilledrectangle($square, 0, 0, 400, 400, $transparent);
        imagecopyresampled($square, $image, 0, 0, $srcX, $srcY, 400, 400, $side, $side);

        ob_start();
        match ($extension) {
            'webp' => imagewebp($square, null, 85),
            'png' => imagepng($square, null, 6),
            default => imagejpeg($square, null, 85),
        };
        $contents = ob_get_clean();

        $this->writeToPublic($path, (string) $contents);

        imagedestroy($square);
        imagedestroy($image);

        return $path;
    }

    /**
     * Disk par maujood image ke liye thumbnail banao (purani images ke liye).
     * Thumbnail ka path wapas deta hai, na ban sakay to null.
     */
    public function makeThumbnail(string $path): ?string
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        $image = $this->loadImage($disk->path($path));
        if ($image === null) {
            return null;
        }

        $directory = trim(dirname($path), '.');
        $baseName = pathinfo($path, PATHINFO_FILENAME);
        $extension = $this->outputExtension($disk->path($path));
        $thumbnailPath = ($directory !== '' ? $directory . '/' : '') . 'thumbs/' . $baseName . '.' . $extension;

        $this->saveResized($image, $thumbnailPath, self::THUMB_WIDTH, $extension);
        imagedestroy($image);

        return $thumbnailPath;
    }

    /**
     * Image delete karo — nayi disk wali bhi aur purani public/storage wali bhi.
     */
    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        // Naya tareeqa: profile photo public/uploads mein hoti hai
        if (str_starts_with($path, 'uploads/')) {
            $publicFile = public_path($path);
            if (is_file($publicFile)) {
                @unlink($publicFile);
            }

            return;
        }

        Storage::disk('public')->delete($path);

        // Purana tareeqa: file seedha public/storage mein hoti thi.
        // Symlink ke baad ye path disk wali file hi hai; agar alag real file
        // maujood ho (legacy) to use bhi hata do.
        $legacyPath = public_path('storage/' . $path);
        if (is_file($legacyPath) && ! is_link(public_path('storage'))) {
            @unlink($legacyPath);
        }
    }

    public function deleteProductImage(?string $path, ?string $thumbnailPath): void
    {
        $this->delete($path);
        $this->delete($thumbnailPath);
    }

    /**
     * Uploaded file ka asal path. Kuch Windows/Laragon setups par
     * getRealPath() false de deta hai — phir pathname use karo, warna
     * khaali path par PHP 8.4 "Path must not be empty" error deta hai.
     */
    /**
     * Save the uploaded file as-is without going through UploadedFile::store(),
     * which can hit an empty getRealPath() on some Windows setups and crash
     * with "Path must not be empty".
     */
    private function storeOriginal(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg'));
        $path = $directory.'/'.time().'_'.Str::random(10).'.'.$extension;

        $sourcePath = $this->sourcePath($file);
        $contents = ($sourcePath !== '' && is_file($sourcePath))
            ? (string) file_get_contents($sourcePath)
            : $file->getContent();

        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    /**
     * Uploaded file ko waisay hi public folder mein save karo (avatar fallback).
     */
    private function storeOriginalToPublic(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg'));
        $path = $directory.'/'.time().'_'.Str::random(10).'.'.$extension;

        $sourcePath = $this->sourcePath($file);
        $contents = ($sourcePath !== '' && is_file($sourcePath))
            ? (string) file_get_contents($sourcePath)
            : $file->getContent();

        $this->writeToPublic($path, $contents);

        return $path;
    }

    private function writeToPublic(string $path, string $contents): void
    {
        $fullPath = public_path($path);
        $directory = dirname($fullPath);

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        file_put_contents($fullPath, $contents);
    }

    private function sourcePath(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();

        return $realPath !== false && $realPath !== '' ? $realPath : $file->getPathname();
    }

    private function loadImage(string $path): ?\GdImage
    {
        if ($path === '' || ! is_file($path)) {
            return null;
        }

        $info = @getimagesize($path);
        if ($info === false) {
            return null;
        }

        $image = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            IMAGETYPE_BMP => function_exists('imagecreatefrombmp') ? @imagecreatefrombmp($path) : false,
            IMAGETYPE_GIF => @imagecreatefromgif($path),
            default => false,
        };

        return $image instanceof \GdImage ? $image : null;
    }

    private function outputExtension(string $sourcePath): string
    {
        // WebP sab se halki hai — support ho to wohi
        if (function_exists('imagewebp')) {
            return 'webp';
        }

        $info = $sourcePath !== '' ? @getimagesize($sourcePath) : false;

        return ($info !== false && $info[2] === IMAGETYPE_PNG) ? 'png' : 'jpg';
    }

    private function saveResized(\GdImage $image, string $targetPath, int $maxWidth, string $extension): void
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width > $maxWidth) {
            $newHeight = (int) round($height * ($maxWidth / $width));
            $resized = imagecreatetruecolor($maxWidth, $newHeight);

            // Transparency barqarar rakho (PNG/WebP)
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $maxWidth, $newHeight, $transparent);

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
        } else {
            $resized = $image;
        }

        ob_start();
        match ($extension) {
            'webp' => imagewebp($resized, null, 82),
            'png' => imagepng($resized, null, 6),
            default => imagejpeg($resized, null, 82),
        };
        $contents = ob_get_clean();

        Storage::disk('public')->put($targetPath, $contents);

        if ($resized !== $image) {
            imagedestroy($resized);
        }
    }
}
