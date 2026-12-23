<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\Patient\PatientReferralIndexService;
use Illuminate\Http\Request;

class PatientReferralController extends Controller
{
    public function __invoke(
        Request $request,
        PatientReferralIndexService $service
    ) {
        return $service->handle($request);
    }
}
