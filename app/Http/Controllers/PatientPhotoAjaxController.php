<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientCancerPhoto;

class PatientPhotoHelperController extends Controller
{
    public function patientPhotoSearch(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:10240',
        ]);

        $hash = hash_file(
            'sha256',
            $request->file('photo')->getRealPath()
        );

        $results = collect();

        /* 1. Profile Photo */
        $profilePatients = Patient::withCount([
            'documents',
            'cancerPhotos',
        ])
            ->where('photo_hash', $hash)
            ->get();

        foreach ($profilePatients as $patient) {
            $patient->matched_image = 'Profile Photo';
            $results->push($patient);
        }

        /*2. Treatment Images */
        $treatmentPatients = Patient::withCount([
            'documents',
            'cancerPhotos',
        ])
            ->whereJsonContains('treatment_hashes', $hash)
            ->get();

        foreach ($treatmentPatients as $patient) {
            if (!$results->contains('id', $patient->id)) {
                $patient->matched_image = 'Treatment Image';
                $results->push($patient);
            }
        }

        /* 3. Investigation Images */
        $investigationPatients = Patient::withCount(['documents',  'cancerPhotos',])
            ->whereJsonContains('investigation_hashes', $hash)
            ->get();

        foreach ($investigationPatients as $patient) {
            if (!$results->contains('id', $patient->id)) {
                $patient->matched_image = 'Investigation Image';
                $results->push($patient);
            }
        }

        /*| 4. Cancer Images */
        $cancerReports = PatientCancerPhoto::whereJsonContains('cancer_hashes', $hash)->with('patient')->get();

        foreach ($cancerReports as $report) {

            if (!$report->patient) {
                continue;
            }

            $patient = Patient::withCount(['documents', 'cancerPhotos',])->find($report->patient_id);

            if (
                $patient &&
                !$results->contains('id', $patient->id)
            ) {

                $patient->matched_image = 'Cancer Image';
                $results->push($patient);
            }
        }

        if ($results->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No matching patient photo found.',
            ]);
        }

        return response()->json([
            'status' => true,
            'count' => $results->count(),
            'patients' => $results->map(function ($patient) {

                return [
                    'id' => $patient->id,
                    'matched_image' => $patient->matched_image,
                    'patient_code' => $patient->patient_code,
                    'patient_name' => $patient->patient_name,

                    'patient_photo' => $patient->patient_photo
                        ? asset($patient->patient_photo)
                        : asset('uploads/images/default.jpg'),

                    'age' => $patient->age,
                    'gender' => $patient->gender,
                    'phone' => $patient->phone_1,
                    'father' => $patient->patient_f_name,
                    'mother' => $patient->patient_m_name,
                    'problem' => $patient->patient_problem_description,
                    'drug' => $patient->patient_drug_description,
                    'remarks' => $patient->remarks,
                    'recommend' => $patient->is_referred,
                    'doctor' => $patient->referred_doctor_name,
                    'referred_note' => $patient->referred_note,
                    'documents' => $patient->documents_count,
                    'cancer_reports' => $patient->cancer_photos_count,
                    'date' => optional(
                        $patient->date_of_patient_added
                    )->format('d F Y'),
                ];
            })->values(),
        ]);
    }

    public function patientCancerPhotoContents(Patient $patient)
    {
        $patient->load('cancerPhotos');
        $photos = [];

        foreach ($patient->cancerPhotos as $report) {
            if (empty($report->xray_photo)) {
                continue;
            }

            foreach ($report->xray_photo as $index => $photo) {
                $photos[] = [
                    'report_id' => $report->id,
                    'photo' => asset($photo),
                    'description' => $report->xray_description[$index] ?? '',
                    'cancer_remarks' => $report->cancer_remarks,
                    'total_cancer' => $report->total_cancer,
                ];
            }
        }

        return response()->json([
            'status' => true,
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->patient_name,
                'code' => $patient->patient_code,
            ],

            'photos' => $photos,
        ]);
    }
}
