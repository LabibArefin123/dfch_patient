
<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\PatientUpdateRequest;
use App\Models\Patient;
use App\Services\Patient\PatientUpdateService;

class PatientUpdateController extends Controller
{
    public function __invoke(
        PatientUpdateRequest $request,
        Patient $patient,
        PatientUpdateService $service
    ) {
        $service->update($request, $patient);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient updated successfully.');
    }
}
