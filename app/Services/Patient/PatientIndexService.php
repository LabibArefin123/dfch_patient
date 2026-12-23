<?php

namespace App\Services\Patient;

use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PatientIndexService
{
    public function handle(Request $request)
    {
        // Move your existing global search and filters here.
        // Keep all existing filter conditions unchanged.
        $baseQuery = Patient::withCount('cancerPhotos')
            ->with('cancerPhotos')
            // Global Search (DataTables)
            ->when($request->filled('search.value'), function ($q) use ($request) {
                $search = trim($request->input('search.value'));
                $q->where(function ($query) use ($search) {
                    $query->where('patient_code', 'like', "%{$search}%")
                        ->orWhere('patient_name', 'like', "%{$search}%")
                        ->orWhere('patient_f_name', 'like', "%{$search}%")
                        ->orWhere('patient_m_name', 'like', "%{$search}%")
                        ->orWhere('phone_1', 'like', "%{$search}%")
                        ->orWhere('phone_2', 'like', "%{$search}%")
                        ->orWhere('phone_f_1', 'like', "%{$search}%")
                        ->orWhere('phone_m_1', 'like', "%{$search}%")

                        ->orWhere('age', 'like', "%{$search}%")
                        ->orWhere('gender', 'like', "%{$search}%")

                        ->orWhere('location_simple', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%")
                        ->orWhere('country', 'like', "%{$search}%");
                });
            })

            // Gender Filter
            ->when($request->gender, function ($q) use ($request) {
                $q->where('gender', $request->gender);
            })

            // Refer Filter
            ->when($request->filled('is_referred'), function ($q) use ($request) {
                $q->where('is_referred', (int) $request->is_referred);
            })
            // Emergency Filter
            ->when($request->filled('is_emergency'), function ($q) use ($request) {
                $q->where('is_emergency', (int) $request->is_emergency);
            })
            // Treatment Filter
            ->when($request->filled('is_treatment'), function ($q) use ($request) {
                $q->where('is_treatment', (int) $request->is_treatment);
            })
            // Investigation Patient Filter
            ->when($request->filled('is_investigated'), function ($q) use ($request) {
                $q->where('is_investigated', (int) $request->is_investigated);
            })
            // Old Cancer Filter
            ->when($request->filled('is_old_cancer'), function ($q) use ($request) {
                if ($request->is_old_cancer == '1') {
                    $q->has('cancerPhotos');
                } else {
                    $q->doesntHave('cancerPhotos');
                }
            })

            // Location Filter
            ->when($request->location_type, function ($q) use ($request) {

                $q->where('location_type', $request->location_type);

                if ($request->filled('location_value')) {

                    if ($request->location_type == 1) {
                        $q->where('location_simple', 'like', "%{$request->location_value}%");
                    }

                    if ($request->location_type == 2) {
                        $q->where(function ($sub) use ($request) {
                            $sub->where('city', 'like', "%{$request->location_value}%")
                                ->orWhere('district', 'like', "%{$request->location_value}%");
                        });
                    }

                    if ($request->location_type == 3) {
                        $q->where('country', 'like', "%{$request->location_value}%");
                    }
                }
            })

            // Date Filters
            ->when($request->date_filter === 'today', function ($q) {
                $q->whereDate('date_of_patient_added', now());
            })

            ->when($request->date_filter === 'yesterday', function ($q) {
                $q->whereDate('date_of_patient_added', now()->subDay());
            })

            ->when($request->date_filter === 'last_7_days', function ($q) {
                $q->whereDate('date_of_patient_added', '>=', now()->subDays(7));
            })

            ->when($request->date_filter === 'last_30_days', function ($q) {
                $q->whereDate('date_of_patient_added', '>=', now()->subDays(30));
            })

            ->when($request->date_filter === 'this_month', function ($q) {
                $q->whereBetween('date_of_patient_added', [
                    now()->startOfMonth(),
                    now()->endOfMonth()
                ]);
            })

            ->when($request->date_filter === 'last_month', function ($q) {
                $q->whereBetween('date_of_patient_added', [
                    now()->subMonth()->startOfMonth(),
                    now()->subMonth()->endOfMonth()
                ]);
            })

            ->when($request->date_filter === 'this_year', function ($q) {
                $q->whereYear('date_of_patient_added', now()->year);
            })

            ->when(
                $request->date_filter === 'custom' &&
                    $request->filled(['from_date', 'to_date']),
                function ($q) use ($request) {
                    $q->whereBetween('date_of_patient_added', [
                        $request->from_date,
                        $request->to_date
                    ]);
                }
            );

        // Move your existing AJAX DataTable implementation here.
        // Keep all existing columns, rawColumns and age counts.
        if ($request->ajax()) {
            // Clone query for counts
            /* AGE COUNTS*/
            $childPatients = (clone $baseQuery)
                ->where('age', '<', 18)
                ->count();

            $adultPatients = (clone $baseQuery)
                ->whereBetween('age', [18, 70])
                ->count();

            $seniorPatients = (clone $baseQuery)
                ->where('age', '>', 70)
                ->count();

            /* AGE FILTER */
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

            $search = trim($request->input('search.value', ''));
            $highlight = function ($text) use ($search) {
                if (empty($search) || empty($text)) {
                    return e($text);
                }

                return preg_replace(
                    '/' . preg_quote($search, '/') . '/i',
                    '<span style="background:#fff1f2;color:#c62828;padding:1px 3px;border-radius:3px;font-weight:600;">$0</span>',
                    e($text)
                );
            };

            return DataTables::of($baseQuery)
                ->addIndexColumn()
                ->addColumn('photo', function ($p) {
                    $photo = $p->patient_photo && file_exists(public_path($p->patient_photo))
                        ? asset($p->patient_photo)
                        : asset('uploads/images/default.jpg');

                    return '
                    <div class="text-center">
                        <img src="' . $photo . '"
                            alt="' . e($p->patient_name) . '"
                            class="patient-img img-thumbnail"
                            data-patient-info
                            data-patient-info-url="' . e(route('patients.info', $p->id)) . '"
                            title="View patient information">
                    </div>';
                })

                ->rawColumns(['photo'])
                ->addColumn('patient_code', function ($p) use ($highlight) {
                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">'
                        . $highlight($p->patient_code) .
                        '</a>';
                })

                ->addColumn('name', function ($p) use ($highlight) {
                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">
                    <strong>' . $highlight($p->patient_name) . '</strong><br>

                    <small class="text-muted">
                        Father: ' . $highlight($p->patient_f_name ?? 'N/A') . '
                    </small><br>

                    <small class="text-muted">
                        Mother: ' . $highlight($p->patient_m_name ?? 'N/A') . '
                    </small>
                </a>';
                })

                ->addColumn('age', function ($p) use ($highlight) {
                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">'
                        . $highlight($p->age) .
                        '</a>';
                })

                ->addColumn('gender', function ($p) {
                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' . ucfirst($p->gender) . '</a>';
                })

                ->addColumn('phone', function ($p) use ($highlight) {

                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">'
                        . $highlight($p->phone_1 ?? 'N/A')
                        . '<br><small>Alt: '
                        . $highlight($p->phone_2 ?? 'N/A')
                        . '</small>'
                        . '<br><small>Father: '
                        . $highlight($p->phone_f_1 ?? 'N/A')
                        . '</small>'
                        . '<br><small>Mother: '
                        . $highlight($p->phone_m_1 ?? 'N/A')
                        . '</small>'
                        . '</a>';
                })

                ->addColumn('location', function ($p) use ($highlight) {
                    if ($p->location_type == 1) {
                        $loc = $highlight($p->location_simple);
                    } elseif ($p->location_type == 2) {
                        $loc = $highlight($p->city) . '<br>' . $highlight($p->district);
                    } else {
                        $loc = $highlight($p->country);
                    }

                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">'
                        . $loc .
                        '</a>';
                })

                ->addColumn('is_referred', function ($p) {
                    return '
                    <a href="' . route('patients.show', $p) . '" class="hover-box">
                        <span class="badge badge-' . ($p->is_referred ? 'success' : 'secondary') . '">
                            <i class="fas fa-user-md"></i>
                            ' . ($p->is_referred ? 'Yes' : 'No') . '
                        </span>
                    </a>';
                })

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

                ->addColumn('date', function ($p) {
                    return '<a href="' . route('patients.show', $p->id) . '" class="hover-box">' .
                        \Carbon\Carbon::parse($p->date_of_patient_added)->format('d M Y') .
                        '</a>';
                })
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-checkbox" value="' . $row->id . '">';
                })

                ->addColumn('action', function ($p) {
                    $showUrl   = route('patients.show', $p->id);
                    $editUrl   = route('patients.edit', $p->id);
                    $printUrl  = route('patients.print_card', $p->id);
                    $deleteUrl = route('patients.destroy', $p->id);

                    return '
                    <a href="' . $showUrl . '" class="btn btn-primary btn-sm mr-1">
                      View
                    </a>

                    <a href="' . $editUrl . '" class="btn btn-warning btn-sm mr-1">
                     Edit
                    </a>

                    <a href="' . $printUrl . '" target="_blank" class="btn btn-info btn-sm mr-1">
                       Print Card
                    </a>

                    <div class="d-inline">
                        <button type="button"
                            class="btn btn-danger btn-sm"
                            onclick="triggerDeleteModal(\'' . $deleteUrl . '\')">
                           Delete
                        </button>
                    </div>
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
                    'date',
                    'checkbox',
                    'action'
                ])

                ->with([
                    'childPatients' => $childPatients,
                    'adultPatients' => $adultPatients,
                    'seniorPatients' => $seniorPatients,
                ])

                ->make(true);
        }
        // Initial page load:
        $childPatients = Patient::where('age', '<', 18)->count();

        $adultPatients = Patient::whereBetween('age', [18, 70])->count();

        $seniorPatients = Patient::where('age', '>', 70)->count();

        return view(
            'backend.patient_management.index',
            compact(
                'childPatients',
                'adultPatients',
                'seniorPatients'
            )
        );
    }
}
