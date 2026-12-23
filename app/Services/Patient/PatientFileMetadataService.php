<?php

namespace App\Services\Patient;

use App\Models\Patient;
use Illuminate\Support\Str;

class PatientFileMetadataService
{
    public function formatBytes(
        int|float $bytes,
        int $precision = 2
    ): string {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $pow = min(
            (int) floor(log($bytes, 1024)),
            count($units) - 1
        );

        return round(
            $bytes / pow(1024, $pow),
            $precision
        ) . ' ' . $units[$pow];
    }

    public function getPatientImageInfo(Patient $patient): array
    {
        $photo = $patient->patient_photo;

        $patientImagePath = $photo
            ? (
                str_starts_with($photo, 'uploads/')
                ? $photo
                : 'uploads/images/patients/' . $photo
            )
            : 'uploads/images/default.jpg';

        $fullPath = public_path($patientImagePath);

        $imageInfo = file_exists($fullPath)
            ? @getimagesize($fullPath)
            : false;

        $width = $imageInfo[0] ?? null;
        $height = $imageInfo[1] ?? null;

        $orientation = 'Unknown';
        $aspectCategory = 'Unknown';

        if ($width && $height) {
            $orientation = $width > $height
                ? 'Landscape'
                : ($height > $width ? 'Portrait' : 'Square');

            $ratio = round($width / $height, 2);

            $aspectCategory = match (true) {
                $width == $height => 'Square',
                $ratio >= 1.45 && $ratio <= 1.55 => '3:2 Rectangular',
                $ratio >= 1.70 && $ratio <= 1.82 => '16:9 Wide',
                $ratio > 1 => 'Horizontal Rectangular',
                default => 'Vertical Rectangular',
            };
        }

        $size = file_exists($fullPath)
            ? filesize($fullPath)
            : 0;

        return [
            'patientImagePath' => $patientImagePath,
            'patientImageUrl' => asset($patientImagePath),
            'patientImageName' => basename($patientImagePath),
            'patientImageSize' => $size,
            'patientImageSizeFormatted' => $this->formatBytes($size),
            'patientImageWidth' => $width,
            'patientImageHeight' => $height,
            'patientImageMime' => $imageInfo['mime'] ?? null,
            'patientImageOrientation' => $orientation,
            'patientImageAspectCategory' => $aspectCategory,
            'patientImageExtension' => strtolower(
                pathinfo($patientImagePath, PATHINFO_EXTENSION)
            ),
        ];
    }

    public function getReferredDocuments(Patient $patient)
    {
        return $patient->documents
            ->where('document_type', 'recommendation')
            ->map(function ($doc) {

                $extension = strtolower(
                    pathinfo($doc->file_path, PATHINFO_EXTENSION)
                );

                $fullPath = public_path($doc->file_path);

                $exists = file_exists($fullPath);

                $isImage = in_array($extension, [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp',
                    'gif',
                    'bmp',
                ]);

                $imageInfo = $isImage && $exists
                    ? @getimagesize($fullPath)
                    : false;

                $width = $imageInfo[0] ?? null;
                $height = $imageInfo[1] ?? null;

                $orientation = 'Unknown';
                $aspectCategory = 'Unknown';

                if ($width && $height) {

                    $orientation = $width > $height
                        ? 'Landscape'
                        : ($height > $width ? 'Portrait' : 'Square');

                    $ratio = round($width / $height, 2);

                    $aspectCategory = match (true) {
                        $width == $height => 'Square',
                        $ratio >= 1.45 && $ratio <= 1.55 => '3:2 Rectangular',
                        $ratio >= 1.70 && $ratio <= 1.82 => '16:9 Wide',
                        $ratio > 1 => 'Horizontal Rectangular',
                        default => 'Vertical Rectangular',
                    };
                }

                $fileSize = $exists ? filesize($fullPath) : 0;

                $doc->file_url = asset($doc->file_path);
                $doc->extension = $extension;
                $doc->is_image = $isImage;
                $doc->file_size = $fileSize;
                $doc->file_size_formatted = $this->formatBytes($fileSize);
                $doc->mime_type = $exists
                    ? (@mime_content_type($fullPath) ?: null)
                    : null;
                $doc->width = $width;
                $doc->height = $height;
                $doc->orientation = $orientation;
                $doc->aspect_category = $aspectCategory;

                return $doc;
            });
    }
}
