<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientEmergencySeeder extends Seeder
{
    public function run(): void
    {
        $patientIds = DB::table('patients')->pluck('id')->all();

        if (empty($patientIds)) {
            $this->command?->warn('No patients found. Skipping emergency seeder.');
            return;
        }

        $reasons = [
            'Severe pain requiring urgent medical attention.',
            'Difficulty breathing and chest discomfort.',
            'Sudden worsening of existing symptoms.',
            'High fever and physical weakness.',
            'Unexpected bleeding requiring immediate assessment.',
            'Adverse reaction after medication.',
            'Urgent review due to worsening clinical condition.',
        ];

        foreach ($patientIds as $patientId) {
            // Create emergency records for a subset of patients.
            if (fake()->boolean(75)) {
                continue;
            }

            DB::table('patient_emergencies')->insert([
                'patient_id' => $patientId,
                'is_emergency' => true,
                'reason' => fake()->randomElement($reasons),
                'emergency_date' => fake()->dateTimeBetween(
                    '2026-12-01 00:00:00',
                    '2027-06-30 23:59:59'
                ),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
