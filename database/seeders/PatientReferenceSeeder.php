<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $patientIds = DB::table('patients')->pluck('id')->all();

        if (empty($patientIds)) {
            $this->command?->warn('No patients found. Skipping document seeder.');
            return;
        }

        $documentTypes = [
            'recommendation',
            'report',
            'prescription',
        ];

        foreach ($patientIds as $patientId) {
            $documentCount = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $documentCount; $i++) {
                $type = fake()->randomElement($documentTypes);

                DB::table('patient_documents')->insert([
                    'patient_id' => $patientId,
                    'document_name' => ucfirst($type) . ' - ' . fake()->words(2, true),
                    'file_path' => 'uploads/patient-documents/sample-' . fake()->uuid() . '.pdf',
                    'document_type' => $type,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
