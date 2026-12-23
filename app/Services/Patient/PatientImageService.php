<?php

namespace App\Services\Patient;

use Illuminate\Support\Facades\File;
use Spatie\Image\Image;

class PatientImageService
{
    public function migrateOldImage(
        string $oldPath,
        string $newDirectory,
        string $prefix
    ): string {

        if (!str_starts_with(
            $oldPath,
            'uploads/images/patients/'
        )) {
            return $oldPath;
        }

        $oldFullPath = public_path($oldPath);

        if (!File::exists($oldFullPath)) {
            return $oldPath;
        }

        File::ensureDirectoryExists($newDirectory);

        $nextNumber = 1;

        foreach (File::files($newDirectory) as $file) {

            if (preg_match(
                "/^{$prefix}_(\\d+)\\.webp$/",
                $file->getFilename(),
                $match
            )) {
                $nextNumber = max(
                    $nextNumber,
                    ((int) $match[1]) + 1
                );
            }
        }

        $filename = "{$prefix}_{$nextNumber}.webp";

        $newFullPath = $newDirectory
            . DIRECTORY_SEPARATOR
            . $filename;

        Image::load($oldFullPath)
            ->width(1800)
            ->format('webp')
            ->quality(75)
            ->save($newFullPath);

        if (File::exists($newFullPath)) {
            File::delete($oldFullPath);
        }

        $relativePath = str_replace(
            public_path(),
            '',
            $newFullPath
        );

        return str_replace(
            '\\',
            '/',
            ltrim($relativePath, '/')
        );
    }
}
