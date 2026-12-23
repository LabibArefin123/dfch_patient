<?php

namespace App\Services\Patient;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PatientQueryService
{
    public function filteredPatients(Request $request): Builder
    {
        return Patient::query()

            ->when(
                $request->filled('gender'),
                fn($q) => $q->where('gender', $request->gender)
            )

            ->when(
                $request->filled('is_referred'),
                fn($q) => $q->where(
                    'is_referred',
                    (int) $request->is_referred
                )
            )

            ->when(
                $request->filled('is_emergency'),
                fn($q) => $q->where(
                    'is_emergency',
                    (int) $request->is_emergency
                )
            )

            ->when(
                $request->filled('is_treatment'),
                fn($q) => $q->where(
                    'is_treatment',
                    (int) $request->is_treatment
                )
            )

            ->when(
                $request->filled('is_investigated'),
                fn($q) => $q->where(
                    'is_investigated',
                    (int) $request->is_investigated
                )
            )

            ->when(
                $request->filled('is_old_cancer'),
                function ($q) use ($request) {
                    $request->boolean('is_old_cancer')
                        ? $q->has('cancerPhotos')
                        : $q->doesntHave('cancerPhotos');
                }
            )

            ->when(
                $request->filled('location_type'),
                function ($q) use ($request) {
                    $q->where('location_type', $request->location_type);

                    if (!$request->filled('location_value')) {
                        return;
                    }

                    $value = '%' . $request->location_value . '%';

                    switch ((int) $request->location_type) {
                        case 1:
                            $q->where('location_simple', 'like', $value);
                            break;

                        case 2:
                            $q->where(function ($sub) use ($value) {
                                $sub->where('city', 'like', $value)
                                    ->orWhere('district', 'like', $value);
                            });
                            break;

                        case 3:
                            $q->where('country', 'like', $value);
                            break;
                    }
                }
            )

            ->when(
                $request->date_filter === 'today',
                fn($q) => $q->whereDate(
                    'date_of_patient_added',
                    today()
                )
            )

            ->when(
                $request->date_filter === 'yesterday',
                fn($q) => $q->whereDate(
                    'date_of_patient_added',
                    today()->subDay()
                )
            )

            ->when(
                $request->date_filter === 'last_7_days',
                fn($q) => $q->whereDate(
                    'date_of_patient_added',
                    '>=',
                    today()->subDays(7)
                )
            )

            ->when(
                $request->date_filter === 'last_30_days',
                fn($q) => $q->whereDate(
                    'date_of_patient_added',
                    '>=',
                    today()->subDays(30)
                )
            )

            ->when(
                $request->date_filter === 'this_month',
                fn($q) => $q->whereBetween(
                    'date_of_patient_added',
                    [
                        now()->startOfMonth(),
                        now()->endOfMonth(),
                    ]
                )
            )

            ->when(
                $request->date_filter === 'last_month',
                fn($q) => $q->whereBetween(
                    'date_of_patient_added',
                    [
                        now()->subMonth()->startOfMonth(),
                        now()->subMonth()->endOfMonth(),
                    ]
                )
            )

            ->when(
                $request->date_filter === 'this_year',
                fn($q) => $q->whereYear(
                    'date_of_patient_added',
                    now()->year
                )
            )

            ->when(
                $request->date_filter === 'custom'
                    && $request->filled(['from_date', 'to_date']),
                fn($q) => $q->whereBetween(
                    'date_of_patient_added',
                    [
                        $request->from_date,
                        $request->to_date,
                    ]
                )
            );
    }
}
