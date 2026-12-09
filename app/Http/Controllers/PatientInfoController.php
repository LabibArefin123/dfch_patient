<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\JsonResponse;

class PatientInfoController extends Controller
{
    public function show(Patient $patient): JsonResponse
    {
        $patient->load([
            'documents',
            'meetings',
            'cancerPhotos',
            'emergencies',
        ])->loadCount([
            'documents',
            'meetings',
            'cancerPhotos',
            'emergencies',
        ]);

        return response()->json([
            'success' => true,

            'patient' => [
                'id' => $patient->id,
                'patient_code' => $patient->patient_code,
                'patient_name' => $patient->patient_name,
                'patient_f_name' => $patient->patient_f_name,
                'patient_m_name' => $patient->patient_m_name,
                'age' => $patient->age,
                'gender' => $patient->gender,

                'phone_1' => $patient->phone_1,
                'phone_2' => $patient->phone_2,
                'phone_f_1' => $patient->phone_f_1,
                'phone_m_1' => $patient->phone_m_1,

                'location_type' => $patient->location_type,
                'location_simple' => $patient->location_simple,
                'house_address' => $patient->house_address,
                'city' => $patient->city,
                'district' => $patient->district,
                'post_code' => $patient->post_code,
                'country' => $patient->country,
                'passport_no' => $patient->passport_no,
                'full_location' => $patient->full_location,

                'patient_photo' => $this->imageUrl($patient->patient_photo)
                    ?: asset('uploads/images/default.jpg'),

                // Medical rich text
                'patient_problem_description' => $this->normalizeRichText(
                    $patient->patient_problem_description
                ),
                'patient_drug_description' => $this->normalizeRichText(
                    $patient->patient_drug_description
                ),
                'remarks' => $this->normalizeRichText($patient->remarks),
                'is_old_cancer' => (bool) $patient->is_old_cancer,

                // Referral
                'is_referred' => (bool) $patient->is_referred,
                'referred_doctor_name' => $patient->referred_doctor_name,
                'referred_note' => $this->normalizeRichText(
                    $patient->referred_note
                ),

                // Emergency
                'is_emergency' => (bool) $patient->is_emergency,
                'emergency_details' => $this->normalizeRichText(
                    $patient->emergency_details
                ),

                'date_of_patient_added' => $patient->date_of_patient_added
                    ?->format('d M Y'),

                // Treatment
                'is_treatment' => (bool) $patient->is_treatment,
                'treatment_information' => $this->normalizeRichText(
                    $patient->treatment_information
                ),
                'treatment_type' => $this->normalizeRichText(
                    $patient->treatment_type
                ),
                'treatment_images' => $this->imageUrls(
                    $patient->treatment_images
                ),

                // Investigation
                'is_investigated' => (bool) $patient->is_investigated,
                'investigation_information' => $this->normalizeRichText(
                    $patient->investigation_information
                ),
                'investigation_images' => $this->imageUrls(
                    $patient->investigation_images
                ),

                // Documents
                'documents' => $patient->documents->map(function ($document) {
                    return [
                        'id' => $document->id,
                        'document_name' => $document->document_name,
                        'document_type' => $document->document_type,
                        'file_path' => $this->imageUrl($document->file_path),
                        'created_at' => $document->created_at?->format('d M Y'),
                    ];
                })->values(),

                // Cancer records
                'cancer_photos' => $patient->cancerPhotos->map(function ($record) {
                    return [
                        'id' => $record->id,
                        'xray_photo' => $this->imageUrls($record->xray_photo),
                        'total_cancer' => $record->total_cancer,

                        'xray_description' => $this->normalizeRichText(
                            $record->xray_description
                        ),

                        'cancer_date' => $record->cancer_date?->format('d M Y'),

                        'cancer_remarks' => $this->normalizeRichText(
                            $record->cancer_remarks
                        ),
                    ];
                })->values(),

                // Emergency records
                'emergency_records' => $patient->emergencies->map(function ($record) {
                    return [
                        'id' => $record->id,
                        'is_emergency' => (bool) $record->is_emergency,
                        'reason' => $record->reason,
                        'emergency_date' => $record->emergency_date
                            ?->format('d M Y h:i A'),
                    ];
                })->values(),

                // Meeting records
                'meeting_records' => $patient->meetings
                    ->map(fn($meeting) => $meeting->toArray())
                    ->values(),

                // Statistics
                'documents_count' => $patient->documents_count,
                'meetings_count' => $patient->meetings_count,
                'cancer_photos_count' => $patient->cancer_photos_count,
                'emergencies_count' => $patient->emergencies_count,
            ],
        ]);
    }

    /**
     * Normalize editor content without stripping HTML formatting.
     */
    private function normalizeRichText($content)
    {
        if (is_array($content)) {
            return collect($content)
                ->map(fn($item) => $this->normalizeRichText($item))
                ->values()
                ->all();
        }

        if (!is_string($content)) {
            return $content;
        }

        $content = str_replace(
            ['<\\/', '\\r\\n', '\\n', '\\r'],
            ['</', "\n", "\n", "\n"],
            $content
        );

        return trim($content);
    }

    private function imageUrl(?string $path): ?string
    {
        if (!$path || trim($path) === '') {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    private function imageUrls($images): array
    {
        if (!is_array($images)) {
            return [];
        }

        return collect($images)
            ->filter(fn($image) => is_string($image) && trim($image) !== '')
            ->map(fn($image) => $this->imageUrl($image))
            ->filter()
            ->values()
            ->all();
    }
}
