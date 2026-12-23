<?php

namespace App\Http\Controllers;

use App\Http\Requests\Patient\PatientStoreRequest;
use App\Http\Requests\Patient\PatientUpdateRequest;
use App\Models\Organization;
use App\Models\Patient;
use App\Services\Patient\PatientEditService;
use App\Services\Patient\PatientIndexService;
use App\Services\Patient\PatientQueryService;
use App\Services\Patient\PatientReferralIndexService;
use App\Services\Patient\PatientRegistrationService;
use App\Services\Patient\PatientService;
use App\Services\Patient\PatientUpdateService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Patient Index
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request,
        PatientIndexService $service
    ) {
        return $service->handle($request);
    }

    /*
    |--------------------------------------------------------------------------
    | Patient Referral Index
    |--------------------------------------------------------------------------
    */

    public function patient_referred(
        Request $request,
        PatientReferralIndexService $service
    ) {
        return $service->handle($request);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Patient
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('backend.patient_management.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Store Patient
    |--------------------------------------------------------------------------
    */

    public function store(
        PatientStoreRequest $request,
        PatientRegistrationService $service
    ) {
        $service->register($request);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient registered successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show Patient
    |--------------------------------------------------------------------------
    */

    public function show(Patient $patient)
    {
        $patient->load([
            'documents',
            'cancerPhotos',
        ]);

        return view(
            'backend.patient_management.show',
            compact('patient')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Patient
    |--------------------------------------------------------------------------
    */

    public function edit(
        Patient $patient,
        PatientEditService $service
    ) {
        return view(
            'backend.patient_management.edit',
            $service->handle($patient)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Patient
    |--------------------------------------------------------------------------
    */

    public function update(
        PatientUpdateRequest $request,
        Patient $patient,
        PatientUpdateService $service
    ) {
        $service->update($request, $patient);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Single Patient
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Patient $patient,
        PatientService $service
    ) {
        $result = $service->destroy($patient);

        return back()->with(
            $result['status'],
            $result['message']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Selected Patients
    |--------------------------------------------------------------------------
    */

    public function deleteSelected(
        Request $request,
        PatientService $service
    ) {
        return response()->json(
            $service->deleteSelected($request->ids)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Export Patients
    |--------------------------------------------------------------------------
    */

    public function exportExcel(
        Request $request,
        PatientService $service,
        PatientQueryService $queryService
    ) {
        return $service->exportExcel(
            $request,
            $queryService->filteredPatients($request)
        );
    }

    public function exportPdf(
        Request $request,
        PatientService $service,
        PatientQueryService $queryService
    ) {
        return $service->exportPdf(
            $request,
            $queryService->filteredPatients($request)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Import Patients
    |--------------------------------------------------------------------------
    */

    public function importExcel(
        Request $request,
        PatientService $service
    ) {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        return response()->json(
            $service->importExcel($request->file('file'))
        );
    }

    public function importWord(
        Request $request,
        PatientService $service
    ) {
        $request->validate([
            'file' => 'required|mimes:doc,docx',
        ]);

        return response()->json(
            $service->importWord($request->file('file'))
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Patient Card List
    |--------------------------------------------------------------------------
    */

    public function patientCardList()
    {
        $organization = Organization::first();

        return view(
            'backend.patient_management.patient_card_list',
            compact('organization')
        );
    }

    public function patientCardListSearch(
        Request $request,
        PatientService $service
    ) {
        $data = $service->patientCardListSearch($request);

        $patients = $data['patients'];

        return response()->json([
            'html' => view(
                'backend.patient_management.patient_card_items',
                [
                    'patients' => $patients,
                    'organization' => $data['organization'],
                    'organizationLogo' => $data['organizationLogo'],
                ]
            )->render(),

            'pagination' => $patients
                ->links('pagination::bootstrap-5')
                ->render(),

            'total' => $patients->total(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Print Patient Card
    |--------------------------------------------------------------------------
    */

    public function printCard(
        $id,
        PatientService $service
    ) {
        return $service->printCard($id);
    }
}
