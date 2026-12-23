<?php

namespace App\Services\Patient;

use App\Models\Patient;

class PatientEditService
{
    public function __construct(
        private PatientFileMetadataService $fileMetadataService
    ) {}

    public function handle(Patient $patient): array
    {
        $patient->load([
            'cancerPhotos',
            'documents',
        ]);

        $cancerPhoto = $patient->cancerPhotos->first();

        $patient->setAttribute(
            'xray_description',
            $this->decodeContent($cancerPhoto?->xray_description)
        );

        $patient->setAttribute(
            'cancer_remarks',
            $this->decodeContent($cancerPhoto?->cancer_remarks)
        );

        return array_merge(
            [
                'patient' => $patient,
                'cancerPhoto' => $cancerPhoto,
                'documents' => $this->fileMetadataService
                    ->getReferredDocuments($patient),
            ],
            $this->fileMetadataService->getPatientImageInfo($patient)
        );
    }

    private function decodeContent(?string $value): string
    {
        if (!$value) {
            return '';
        }

        $decoded = json_decode($value, true);

        return is_array($decoded)
            ? ($decoded['content'] ?? '')
            : $value;
    }
}
