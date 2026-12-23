<?php

namespace App\Services\Patient;

use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PatientReferralIndexService
{
    public function handle(Request $request)
    {
        // Clean null string values.
        foreach ($request->all() as $key => $value) {
            if ($value === 'null' || $value === '') {
                $request->merge([$key => null]);
            }
        }

        // Move the complete existing referral filters here.
        $baseQuery = Patient::query()
            ->with('cancerPhotos')
            ->where('is_referred', 1)

            ->when($request->filled('gender'), function ($q) use ($request) {
                $q->where('gender', $request->gender);
            })

            ->when($request->filled('location_type'), function ($q) use ($request) {
                $q->where('location_type', $request->location_type);
                if ($request->filled('location_value')) {
                    if ($request->location_type == 1) {
                        $q->where('location_simple', 'like', "%{$request->location_value}%");
                    } elseif ($request->location_type == 2) {

                        $q->where(function ($sub) use ($request) {
                            $sub->where('city', 'like', "%{$request->location_value}%")
                                ->orWhere('district', 'like', "%{$request->location_value}%");
                        });
                    } elseif ($request->location_type == 3) {

                        $q->where('country', 'like', "%{$request->location_value}%");
                    }
                }
            })

            ->when($request->filled('is_emergency'), function ($q) use ($request) {
                $q->where('is_emergency', (int) $request->is_emergency);
            })

            ->when($request->filled('is_treatment'), function ($q) use ($request) {
                $q->where('is_treatment', (int) $request->is_treatment);
            })

            ->when($request->filled('is_investigated'), function ($q) use ($request) {
                $q->where('is_investigated', (int) $request->is_investigated);
            })

            ->when($request->filled('is_old_cancer'), function ($q) use ($request) {
                $q->where('is_old_cancer', (int) $request->is_old_cancer);
            })

            ->when($request->filled('date_filter'), function ($q) use ($request) {
                switch ($request->date_filter) {
                    case 'today':
                        $q->whereDate('date_of_patient_added', today());
                        break;

                    case 'yesterday':
                        $q->whereDate('date_of_patient_added', today()->subDay());
                        break;

                    case 'last_7_days':
                        $q->whereBetween('date_of_patient_added', [
                            now()->subDays(6)->toDateString(),
                            now()->toDateString()
                        ]);
                        break;

                    case 'last_30_days':
                        $q->whereBetween('date_of_patient_added', [
                            now()->subDays(29)->toDateString(),
                            now()->toDateString()
                        ]);
                        break;

                    case 'this_month':
                        $q->whereBetween('date_of_patient_added', [
                            now()->startOfMonth()->toDateString(),
                            now()->endOfMonth()->toDateString()
                        ]);
                        break;

                    case 'last_month':
                        $lastMonth = now()->subMonth();
                        $q->whereMonth('date_of_patient_added', $lastMonth->month)
                            ->whereYear('date_of_patient_added', $lastMonth->year);

                        break;

                    case 'this_year':
                        $q->whereYear('date_of_patient_added', now()->year);
                        break;

                    case 'custom':
                        if ($request->filled('from_date') && $request->filled('to_date')) {
                            $q->whereBetween('date_of_patient_added', [
                                $request->from_date,
                                $request->to_date
                            ]);
                        }

                        break;
                }
            });

        if ($request->ajax()) {
            $childPatients  = (clone $baseQuery)->where('age', '<', 18)->count();
            $adultPatients  = (clone $baseQuery)->whereBetween('age', [18, 70])->count();
            $seniorPatients = (clone $baseQuery)->where('age', '>', 70)->count();

            /* AGE FILTER*/
            switch ($request->input('age_group')) {
                case 'child':
                    $baseQuery->where('age', '<', 18);
                    break;

                case 'adult':
                    $baseQuery->whereBetween('age', [18, 70]);
                    break;

                case 'senior':
                    $baseQuery->where('age', '>', 70);
                    break;
            }

            return DataTables::of($baseQuery)
                ->addIndexColumn()
                ->addColumn('photo', function ($p) {

                    $photo = $p->patient_photo && file_exists(public_path($p->patient_photo))
                        ? asset($p->patient_photo)
                        : asset('uploads/images/default.jpg');

                    return '
                    <div class="text-center">
                        <img src="' . $photo . '" 
                            class="patient-img"
                            alt="photo">
                    </div>
                ';
                })
                ->addColumn('patient_code', fn($p) => '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' . $p->patient_code . '</a>')
                ->addColumn('name', fn($p) => '<a href="' . route('patients.show', $p->id) . '" class="hover-box"><strong>' . $p->patient_name . '</strong><br><small class="text-muted">Father: ' . ($p->patient_f_name ?? 'N/A') . '</small><br><small class="text-muted">Mother: ' . ($p->patient_m_name ?? 'N/A') . '</small></a>')
                ->addColumn('age', fn($p) => '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' . $p->age . '</a>')
                ->addColumn('gender', fn($p) => '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' . ucfirst($p->gender) . '</a>')
                ->addColumn('phone', fn($p) => '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' . ($p->phone_1 ?? 'N/A') . '</a>')
                ->addColumn('location', function ($p) {
                    $loc = $p->location_type == 1 ? $p->location_simple : ($p->location_type == 2 ? $p->city . '<br>' . $p->district : $p->country);
                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' . $loc . '</a>';
                })
                ->addColumn('is_referred', fn() => '<span class="badge badge-success">Recommended</span>')
                ->addColumn('does_old_cancer', function ($p) {

                    return '
                    <a href="' . route('patients.show', $p) . '" class="hover-box">
                        <span class="badge badge-' . ($p->cancerPhotos->isNotEmpty() ? 'danger' : 'success') . '">
                            <i class="fas ' . ($p->cancerPhotos->isNotEmpty()
                        ? 'fa-radiation'
                        : 'fa-check-circle') . '"></i>
                            ' . ($p->cancerPhotos->isNotEmpty() ? 'Yes' : 'No') . '
                        </span>
                    </a>';
                })

                ->addColumn('total_cancer_photos', function ($p) {
                    $reports = $p->cancerPhotos->count();
                    $totalCancer = $p->cancerPhotos->sum('total_cancer');

                    return '
                    <a href="' . route('patients.show', $p) . '" class="hover-box">
                        <span class="badge badge-primary">
                            Reports : ' . $reports . '
                        </span>

                        <br>

                        <span class="badge badge-danger">
                            Cancer : ' . $totalCancer . '
                        </span>
                    </a>';
                })

                ->addColumn('emergency', function ($p) {
                    return '
                    <a href="' . route('patients.show', $p) . '" class="hover-box">
                        <span class="badge badge-' . ($p->is_emergency ? 'danger' : 'success') . '">
                            <i class="fas ' . ($p->is_emergency
                        ? 'fa-ambulance'
                        : 'fa-check-circle') . '"></i>
                            ' . ($p->is_emergency ? 'Emergency' : 'Normal') . '
                        </span>
                    </a>';
                })

                ->addColumn('treatment', function ($p) {

                    return '
                    <a href="' . route('patients.show', $p) . '" class="hover-box">
                        <span class="badge badge-' . ($p->is_treatment ? 'success' : 'secondary') . '">
                            <i class="fas ' . ($p->is_treatment
                        ? 'fa-procedures'
                        : 'fa-times-circle') . '"></i>
                            ' . ($p->is_treatment ? 'Yes' : 'No') . '
                        </span>
                    </a>';
                })

                ->addColumn('investigation', function ($p) {

                    return '
                    <a href="' . route('patients.show', $p) . '" class="hover-box">
                        <span class="badge badge-' . ($p->is_investigated ? 'info' : 'secondary') . '">
                            <i class="fas ' . ($p->is_investigated
                        ? 'fa-microscope'
                        : 'fa-times-circle') . '"></i>
                            ' . ($p->is_investigated ? 'Yes' : 'No') . '
                        </span>
                    </a>';
                })
                ->addColumn('date', fn($p) => \Carbon\Carbon::parse($p->date_of_patient_added)->format('d M Y'))
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-checkbox" value="' . $row->id . '">';
                })

                ->addColumn('action', function ($p) {
                    $showUrl   = route('patients.show', $p->id);
                    $editUrl   = route('patients.edit', $p->id);
                    $printUrl  = route('patients.print_card', $p->id);
                    $deleteUrl = route('patients.destroy', $p->id);

                    return '
                    <a href="' . $showUrl . '" class="btn btn-secondary btn-sm mr-1">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="' . $editUrl . '" class="btn btn-warning btn-sm mr-1">
                        <i class="fas fa-edit"></i>
                    </a>

                    <a href="' . $printUrl . '" target="_blank" class="btn btn-info btn-sm mr-1">
                        <i class="fas fa-print"></i>
                    </a>

                    <form action="' . $deleteUrl . '" method="POST" style="display:inline-block;" 
                        onsubmit="return confirm(\'Are you sure you want to delete this patient?\')">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                ';
                })

                ->rawColumns([
                    'photo',
                    'patient_code',
                    'name',
                    'age',
                    'gender',
                    'phone',
                    'location',
                    'is_referred',
                    'does_old_cancer',
                    'total_cancer_photos',
                    'emergency',
                    'treatment',
                    'investigation',
                    'checkbox',
                    'action'
                ])
                ->with([
                    'childPatients'  => $childPatients,
                    'adultPatients'  => $adultPatients,
                    'seniorPatients' => $seniorPatients,
                ])
                ->make(true);
        }

        $childPatients = (clone $baseQuery)
            ->where('age', '<', 18)
            ->count();

        $adultPatients = (clone $baseQuery)
            ->whereBetween('age', [18, 70])
            ->count();

        $seniorPatients = (clone $baseQuery)
            ->where('age', '>', 70)
            ->count();

        return view(
            'backend.patient_management.recommend_index',
            compact(
                'childPatients',
                'adultPatients',
                'seniorPatients'
            )
        );
    }
}
