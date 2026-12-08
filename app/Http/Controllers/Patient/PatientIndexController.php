
<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\Patient\PatientIndexService;
use Illuminate\Http\Request;

class PatientIndexController extends Controller
{
    public function __invoke(
        Request $request,
        PatientIndexService $service
    ) {
        return $service->handle($request);
    }
}
