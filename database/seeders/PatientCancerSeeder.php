<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientCancerSeeder extends Seeder
{
    public function run(): void
    {
        $patientIds = DB::table('patients')->pluck('id')->all();

        if (empty($patientIds)) {
            $this->command?->warn('No patients found. Skipping cancer seeder.');
            return;
        }

        foreach ($patientIds as $patientId) {
            // Not every patient needs a cancer photo record.
            if (fake()->boolean(65)) {
                continue;
            }

            $totalCancer = fake()->numberBetween(1, 4);

            $photos = [];
            $descriptions = [];
            $remarks = [];
            $hashes = [];

            for ($i = 0; $i < $totalCancer; $i++) {
                $photos[] = 'uploads/patient-cancer/sample-xray-' . fake()->unique()->numberBetween(1000, 999999) . '.jpg';
                $descriptions[] = fake()->randomElement([
                    'Chest X-ray showing an abnormal opacity.',
                    'Radiology image requiring specialist review.',
                    'Follow-up imaging for suspected lesion.',
                    'X-ray image submitted for cancer assessment.',
                ]);
                $remarks[] = fake()->randomElement([
                    'Requires further clinical evaluation.',
                    'Follow-up examination recommended.',
                    'Findings should be correlated with biopsy results.',
                    'Refer to oncology specialist for review.',
                ]);
                $hashes[] = hash('sha256', fake()->uuid());
            }

            DB::table('patient_cancer_photos')->insert([
                'patient_id' => $patientId,
                'xray_photo' => json_encode($photos),
                'total_cancer' => $totalCancer,
                'xray_description' => json_encode($descriptions),
                'cancer_remarks' => json_encode($remarks),
                'cancer_hashes' => json_encode($hashes),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
