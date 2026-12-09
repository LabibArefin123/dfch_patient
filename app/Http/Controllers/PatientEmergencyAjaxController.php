<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientEmergency;
use Illuminate\Support\Facades\DB;

class PatientEmergencyHelperController extends Controller
{
    public function updateEmergency(Request $request)
    {
        $validated = $request->validate([
            'patient_ids'   => ['required', 'array', 'min:1'],
            'patient_ids.*' => ['integer', 'exists:patients,id'],
            'is_emergency'  => ['required', 'boolean'],
            'reason'        => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {

            Patient::whereIn('id', $validated['patient_ids'])
                ->update([
                    'is_emergency' => $validated['is_emergency'],
                ]);

            foreach ($validated['patient_ids'] as $patientId) {

                PatientEmergency::create([
                    'patient_id'     => $patientId,
                    'is_emergency'   => $validated['is_emergency'],
                    'reason'         => $validated['reason'],
                    'emergency_date' => now(),
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => count($validated['patient_ids']) . ' patient(s) updated successfully.',
        ]);
    }
}
