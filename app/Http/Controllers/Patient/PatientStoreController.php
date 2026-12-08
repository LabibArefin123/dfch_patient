
<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\PatientStoreRequest;
use App\Services\Patient\PatientRegistrationService;

class PatientStoreController extends Controller
{
    public function __invoke(
        PatientStoreRequest $request,
        PatientRegistrationService $service
    ) {
        $service->register($request);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient registered successfully.');
    }
}
