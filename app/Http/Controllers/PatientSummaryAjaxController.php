<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Patient;
use Carbon\Carbon;

class PatientSummaryHelperController extends Controller
{
    public function patientSummarySearch(Request $request)
    {
        $validated = $request->validate([
            'search' => ['required', 'string', 'max:255'],
        ]);

        $search = trim($validated['search']);
        $lower = strtolower($search);

        $query = Patient::query()
            ->with('latestEmergency')
            ->withCount([
                'documents',
                'cancerPhotos',
                'emergencies',
            ]);

        $query->where(function ($q) use ($search, $lower) {

            /* Name / Code / Phone Search  */
            $q->where('patient_name', 'like', "%{$search}%")
                ->orWhere('patient_code', 'like', "%{$search}%")
                ->orWhere('phone_1', 'like', "%{$search}%")
                ->orWhere('phone_2', 'like', "%{$search}%")
                ->orWhere('phone_f_1', 'like', "%{$search}%")
                ->orWhere('phone_m_1', 'like', "%{$search}%");

            /* Date Keywords  */
            if ($lower === 'today') {
                $q->orWhereDate(
                    'date_of_patient_added',
                    today()
                );
            }

            if ($lower === 'yesterday') {
                $q->orWhereDate(
                    'date_of_patient_added',
                    today()->subDay()
                );
            }

            if (in_array($lower, ['last 7 days', 'last7days'], true)) {
                $q->orWhereDate(
                    'date_of_patient_added',
                    '>=',
                    today()->subDays(7)
                );
            }

            if (in_array($lower, ['last 30 days', 'last30days'], true)) {
                $q->orWhereDate(
                    'date_of_patient_added',
                    '>=',
                    today()->subDays(30)
                );
            }

            if ($lower === 'this month') {
                $q->orWhereBetween('date_of_patient_added', [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ]);
            }

            /*Exact Date Search  */
            $date = null;

            foreach (['d/m/Y', 'd-m-Y', 'd F Y', 'F d Y'] as $format) {
                try {
                    $parsed = Carbon::createFromFormat('!' . $format, $search);
                    if ($parsed && $parsed->format($format) === $search) {
                        $date = $parsed;
                        break;
                    }
                } catch (\Throwable $e) {
                    // Try the next format.
                }
            }

            if ($date) {
                $q->orWhereDate(
                    'date_of_patient_added',
                    $date->toDateString()
                );
            }

            /*Day + Month Search (15 August)  */
            if (preg_match('/^(\d{1,2})\s+([a-zA-Z]+)$/', $search)) {
                try {
                    $date = Carbon::parse($search . ' ' . now()->year);
                    $q->orWhere(function ($dateQuery) use ($date) {
                        $dateQuery
                            ->whereDay('date_of_patient_added', $date->day)
                            ->whereMonth('date_of_patient_added', $date->month);
                    });
                } catch (\Throwable $e) {
                    // Invalid date.
                }
            }
        });

        /* Fetch Patients */
        $patients = $query->orderBy('patient_name')->limit(50)->get();
        if ($patients->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Patient not found.',
                'patients' => [],
                'count' => 0,
            ]);
        }

        /* Response*/
        $results = $patients->map(function ($patient) {
            $patientFolder = Str::slug($patient->patient_name);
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
                /* Referred Documents*/
                'is_referred' => (bool) $patient->is_referred,
                'recommend' => (bool) $patient->is_referred,
                'doctor' => $patient->referred_doctor_name,
                'referred_note' => $patient->referred_note,
                'document_folder' => asset(
                    "uploads/documents/{$patientFolder}/recommend_doc"
                ),

                /* Counts*/
                'documents_count' => $patient->documents_count,
                'documents' => $patient->documents_count,

                'cancer_photos_count' => $patient->cancer_photos_count,
                'cancer_reports' => $patient->cancer_photos_count,

                'emergencies_count' => $patient->emergencies_count,
                'emergency_records' => $patient->emergencies_count,

                /*Cancer  */
                'cancer_photos' => [],

                /* Emergency */

                'is_emergency' => $patient->is_emergency,

                'latest_emergency' => $patient->latestEmergency ? [
                    'id' => $patient->latestEmergency->id,
                    'is_emergency' => $patient->latestEmergency->is_emergency,
                    'reason' => $patient->latestEmergency->reason,
                    'emergency_date' => optional(
                        $patient->latestEmergency->emergency_date
                    )->format('d F Y h:i A'),
                ] : null,

                /*Treatment */
                'is_treatment' => $patient->is_treatment,
                'treatment_information' => $patient->treatment_information ?? [],
                'treatment_type' => $patient->treatment_type ?? [],
                'treatment_images' => $patient->treatment_images ?? [],

                /*Investigation*/
                'is_investigated' => $patient->is_investigated,
                'investigation_information' => $patient->investigation_information ?? [],
                'investigation_images' => $patient->investigation_images ?? [],

                /*Date*/
                'date' => optional(
                    $patient->date_of_patient_added
                )->format('d F Y'),
            ];
        })->values();

        return response()->json([
            'status' => true,
            'count' => $results->count(),
            'patients' => $results,
        ]);
    }

    public function patientSummaryAnimation(Patient $patient)
    {
        $patient->load([
            'documents' => function ($query) {
                $query->where('document_type', 'recommendation');
            },
            'cancerPhotos'
        ]);

        return response()->json([
            'success' => true,
            'patient' => [
                'id' => $patient->id,
                'patient_name' => $patient->patient_name,
                'is_referred' => (bool) $patient->is_referred,
                'referred_doctor_name' => $patient->referred_doctor_name,
                'referred_note' => $patient->referred_note,
                'documents' => $patient->documents
                    ->where('document_type', 'recommendation')
                    ->values()
                    ->map(function ($doc) {
                        return [
                            'id' => $doc->id,
                            'document_name' => $doc->document_name,
                            'file_path' => asset($doc->file_path),
                            'document_type' => $doc->document_type,
                        ];
                    })->values(),
            ]
        ]);
    }
}
