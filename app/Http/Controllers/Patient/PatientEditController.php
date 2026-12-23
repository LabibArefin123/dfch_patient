<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\Patient\PatientEditService;

class PatientEditController extends Controller
{
    public function __invoke(
        Patient $patient,
        PatientEditService $service
    ) {
        return view(
            'backend.patient_management.edit',
            $service->handle($patient)
        );
    }
}
