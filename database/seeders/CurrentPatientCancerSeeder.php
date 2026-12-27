<?php

namespace Database\Seeders;

use App\Models\PatientCancer;
use App\Models\PatientCancerPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrentPatientCancerSeeder extends Seeder
{
    public function run(): void
    {
        PatientCancerPhoto::query()
            ->orderBy('id')
            ->chunkById(100, function ($reports) {
                foreach ($reports as $report) {
                    // Avoid creating duplicate child records.
                    if ($report->cancers()->exists()) {
                        continue;
                    }

                    DB::transaction(function () use ($report) {
                        $photos = $this->decodeLegacyValue(
                            $report->getRawOriginal('xray_photo')
                        );

                        $descriptions = $this->decodeLegacyValue(
                            $report->getRawOriginal('xray_description')
                        );

                        $photos = is_array($photos) ? $photos : [];

                        $descriptions = is_array($descriptions)
                            ? $descriptions
                            : [$descriptions];

                        $totalCancer = max(
                            0,
                            (int) $report->total_cancer
                        );

                        // Preserve legacy data even if total_cancer is zero.
                        if (
                            $totalCancer === 0 &&
                            (!empty($photos) || !empty(array_filter($descriptions)))
                        ) {
                            $totalCancer = 1;
                        }

                        if ($totalCancer === 0) {
                            return;
                        }

                        for ($i = 0; $i < $totalCancer; $i++) {
                            PatientCancer::create([
                                'patient_cancer_photo_id' => $report->id,

                                // The legacy structure did not store
                                // individual cancer dates.
                                'cancer_date' => null,

                                // Old images were stored as one flat array.
                                // Preserve all images in the first record.
                                'xray_photo' => $i === 0
                                    ? array_values($photos)
                                    : [],

                                'xray_description' => $descriptions[$i] ?? null,
                            ]);
                        }
                    });
                }
            });
    }

    private function decodeLegacyValue($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $decoded = json_decode($value, true);

        return json_last_error() === JSON_ERROR_NONE
            ? $decoded
            : $value;
    }
}
