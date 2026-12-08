<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\PatientCancerPhoto;

class PatientDocumentAjaxController extends Controller
{
    public function patientDocumentSearch(Request $request)
    {
        $request->validate(['document' => 'required|file|max:20480']);
        $hash = hash_file(
            'sha256',
            $request->file('document')->getRealPath()
        );

        $documents = PatientDocument::with([
            'patient'
        ])
            ->where('file_hash', $hash)
            ->get();

        if ($documents->isEmpty()) {

            return response()->json([
                'status' => false,
                'message' => 'No matching recommendation document found.'
            ]);
        }

        $patients = $documents
            ->pluck('patient')
            ->unique('id')
            ->values();

        return response()->json([
            'status' => true,
            'count' => $patients->count(),
            'patients' => $patients->map(function ($patient) {
                return [
                    'id' => $patient->id,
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
                    'documents' => $patient->documents()->count(),
                    'cancer_reports' => $patient->cancerPhotos()->count(),
                    'date' => optional($patient->date_of_patient_added)->format('d F Y')
                ];
            })
        ]);
    }

    public function patientDocumentContents(Patient $patient)
    {
        $patient->load('documents');

        $documents = $patient->documents->map(function ($document) {

            $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));

            return [
                'id'        => $document->id,
                'name'      => $document->document_name,
                'path'      => asset($document->file_path),
                'extension' => $extension,
                'is_image'  => in_array($extension, [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp',
                ]),
                'is_pdf'    => $extension === 'pdf',
            ];
        });

        return response()->json([
            'status'   => true,
            'patient'  => [
                'id'   => $patient->id,
                'name' => $patient->patient_name,
                'code' => $patient->patient_code,
            ],
            'documents' => $documents,
        ]);
    }

  
}
