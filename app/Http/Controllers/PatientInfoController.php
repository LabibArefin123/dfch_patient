<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\JsonResponse;

class PatientInfoController extends Controller
{
    public function show(Patient $patient): JsonResponse
    {
        $patient->loadCount([
            'documents',
            'meetings',
            'cancerPhotos',
            'emergencies',
        ]);

        $photo = $patient->patient_photo;

        if ($photo && !filter_var($photo, FILTER_VALIDATE_URL)) {
            $photo = asset(ltrim($photo, '/'));
        }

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

                'patient_photo' => $photo ?: asset('uploads/images/default.jpg'),

                'phone_1' => $patient->phone_1,
                'phone_2' => $patient->phone_2,
                'phone_f_1' => $patient->phone_f_1,
                'phone_m_1' => $patient->phone_m_1,

                'location_type' => $patient->location_type,
                'full_location' => $patient->full_location,

                'patient_problem_description' => $patient->patient_problem_description,
                'patient_drug_description' => $patient->patient_drug_description,

                'is_referred' => $patient->is_referred,
                'referred_doctor_name' => $patient->referred_doctor_name,
                'referred_note' => $patient->referred_note,

                'is_emergency' => $patient->is_emergency,
                'emergency_details' => $patient->emergency_details,

                'date_of_patient_added' => $patient->date_of_patient_added?->format('d M Y'),
                'remarks' => $patient->remarks,
                'is_old_cancer' => $patient->is_old_cancer,

                'is_treatment' => $patient->is_treatment,
                'treatment_information' => $patient->treatment_information,
                'treatment_images' => $this->imageUrls($patient->treatment_images),
                'treatment_type' => $patient->treatment_type,

                'is_investigated' => $patient->is_investigated,
                'investigation_information' => $patient->investigation_information,
                'investigation_images' => $this->imageUrls($patient->investigation_images),

                'documents_count' => $patient->documents_count,
                'meetings_count' => $patient->meetings_count,
                'cancer_photos_count' => $patient->cancer_photos_count,
                'emergencies_count' => $patient->emergencies_count,
            ],
        ]);
    }

    private function imageUrls($images): array
    {
        if (!is_array($images)) {
            return [];
        }

        return collect($images)
            ->filter(fn($image) => is_string($image) && trim($image) !== '')
            ->map(function ($image) {
                return filter_var($image, FILTER_VALIDATE_URL)
                    ? $image
                    : asset(ltrim($image, '/'));
            })
            ->values()
            ->all();
    }
}
