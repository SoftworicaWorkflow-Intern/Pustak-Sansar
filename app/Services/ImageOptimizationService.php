<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageOptimizationService
{
    public function processCoverUpload(UploadedFile $file, string $directory = 'books/covers'): array
    {
        $filename = Str::uuid()->toString();
        $disk = Storage::disk('public');

        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            $stored = $file->storePubliclyAs($directory, $filename . '.' . $file->extension(), 'public');

            return [
                'cover_image' => $stored,
                'cover_thumb' => $stored,
                'cover_blur' => null,
            ];
        }

        $image = Image::read($file->getRealPath());

        // Full WebP cover (max 900px width)
        $full = clone $image;
        $full->scaleDown(width: 900);
        $fullPath = "{$directory}/{$filename}.webp";
        $disk->put($fullPath, (string) $full->toWebp(84));

        // Thumbnail WebP (320px width)
        $thumb = clone $image;
        $thumb->scaleDown(width: 320);
        $thumbPath = "{$directory}/thumbs/{$filename}.webp";
        $disk->put($thumbPath, (string) $thumb->toWebp(78));

        // Tiny blur-up placeholder data URI
        $blur = clone $image;
        $blur->scaleDown(width: 24);
        $blurBase64 = base64_encode((string) $blur->toWebp(40));

        return [
            'cover_image' => $fullPath,
            'cover_thumb' => $thumbPath,
            'cover_blur' => 'data:image/webp;base64,' . $blurBase64,
        ];
    }

    public function generateCoverVariantsFromExisting(string $storageRelativePath): array
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($storageRelativePath) || (! extension_loaded('gd') && ! extension_loaded('imagick'))) {
            return [];
        }

        $image = Image::read($disk->path($storageRelativePath));
        $base = pathinfo($storageRelativePath, PATHINFO_FILENAME);
        $dir = dirname($storageRelativePath);

        $fullPath = "{$dir}/{$base}.webp";
        $full = clone $image;
        $full->scaleDown(width: 900);
        $disk->put($fullPath, (string) $full->toWebp(84));

        $thumbPath = "{$dir}/thumbs/{$base}.webp";
        $thumb = clone $image;
        $thumb->scaleDown(width: 320);
        $disk->put($thumbPath, (string) $thumb->toWebp(78));

        $blur = clone $image;
        $blur->scaleDown(width: 24);
        $blurData = 'data:image/webp;base64,' . base64_encode((string) $blur->toWebp(40));

        return [
            'cover_image' => $fullPath,
            'cover_thumb' => $thumbPath,
            'cover_blur' => $blurData,
        ];
    }
}
