<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    /**
     * Convert uploaded image file to WebP format and save to public/images/
     *
     * @param UploadedFile $file
     * @param string|null $oldFilename
     * @return string $filename
     */
    public static function convertAndSave(UploadedFile $file, ?string $oldFilename = null): string
    {
        // Hapus foto lama jika ada
        if ($oldFilename && file_exists(public_path('images/' . $oldFilename))) {
            @unlink(public_path('images/' . $oldFilename));
        }

        $rawName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugName = Str::slug($rawName);
        $filename = time() . '_' . ($slugName ?: 'image') . '.webp';
        $destinationPath = public_path('images/' . $filename);

        // Pastikan folder public/images ada
        if (!file_exists(public_path('images'))) {
            mkdir(public_path('images'), 0755, true);
        }

        // 1. Coba menggunakan Intervention Image (Laravel integration)
        try {
            $img = Image::read($file);
            $encoded = $img->toWebp(82);
            $encoded->save($destinationPath);

            return $filename;
        } catch (\Throwable $e) {
            // 2. Fallback: Gunakan ImageMagick CLI (magick / convert) jika extension GD/Imagick PHP belum diaktifkan
            $magickBin = trim(shell_exec('which magick 2>/dev/null') ?: 'magick');
            $cmd = sprintf('%s %s -quality 82 %s 2>&1', escapeshellarg($magickBin), escapeshellarg($file->getRealPath()), escapeshellarg($destinationPath));

            exec($cmd, $output, $returnCode);

            if ($returnCode === 0 && file_exists($destinationPath)) {
                return $filename;
            }

            // 3. Fallback terakhir: Pindahkan file jika konversi gagal
            $file->move(public_path('images'), $filename);

            return $filename;
        }
    }

    /**
     * Delete image file from public/images/ if exists
     *
     * @param string|null $filename
     * @return void
     */
    public static function delete(?string $filename): void
    {
        if ($filename && file_exists(public_path('images/' . $filename))) {
            @unlink(public_path('images/' . $filename));
        }
    }
}
