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

        /*
        |--------------------------------------------------------------------------
        | X-Ray Descriptions
        |--------------------------------------------------------------------------
        | Plain text only. No HTML tags or list elements.
        */

        $descriptions = [
            // General skin and wound conditions
            "Skin Condition Assessment\n\nClinical observation of the affected skin area:\n\n1. Skin condition: Normal with mild irritation.\n2. Colour: Slightly reddish.\n3. Swelling: Mild local swelling.\n4. Discharge: No significant discharge observed.\n5. Overall condition: Stable.",

            "Severe Skin Condition\n\nObserved findings during clinical examination:\n\n1. Skin condition: Poor.\n2. Marked redness and inflammation.\n3. Localised swelling with tenderness.\n4. Possible secondary infection.\n5. Further surgical evaluation advised.",

            "Wound Assessment\n\nExamination of the affected wound area:\n\n1. Wound condition: Partially healed.\n2. Skin around wound: Red and irritated.\n3. Discharge: Mild serous discharge.\n4. Healing status: Requires regular dressing.\n5. Follow-up: Review after dressing.",

            // Piles and colorectal conditions
            "Haemorrhoid (Piles) Assessment\n\nClinical findings related to the patient complaints:\n\n1. Perianal condition: Swelling observed.\n2. Bleeding: History of bleeding during defecation.\n3. Pain: Discomfort during bowel movement.\n4. Local inflammation: Mild.\n5. Further colorectal surgical assessment recommended.",

            "Anal Fissure Assessment\n\nPerianal examination findings:\n\n1. Visible fissure-like lesion.\n2. Localised pain and tenderness.\n3. Mild inflammation around the affected area.\n4. Patient reports discomfort during defecation.\n5. Clinical follow-up recommended.",

            "Fistula Assessment\n\nExamination of the perianal region:\n\n1. External opening noted in the perianal area.\n2. Localised tenderness present.\n3. Intermittent discharge reported.\n4. Surrounding skin appears irritated.\n5. Further evaluation for fistula tract advised.",

            "Perianal Abscess Assessment\n\nClinical observation:\n\n1. Localised swelling around the perianal region.\n2. Skin appears reddish and inflamed.\n3. Marked tenderness on examination.\n4. Possible collection of pus.\n5. Urgent review by the surgical team advised.",

            // Liver and general surgery
            "Liver Examination Report\n\nImaging and clinical assessment summary:\n\n1. Liver size and appearance require correlation with imaging.\n2. Focal lesion assessment recommended where applicable.\n3. Relevant LFT reports should be reviewed.\n4. Previous medical and surgical history should be considered.\n5. Specialist consultation advised.",

            "Post-operative Wound Assessment\n\nFollow-up examination after surgical procedure:\n\n1. Operative wound condition: Satisfactory.\n2. Wound edges: Mostly approximated.\n3. Surrounding skin: Mild redness.\n4. No obvious active bleeding observed.\n5. Regular dressing and follow-up advised.",

            "Abdominal Imaging Review\n\nSummary of investigation and clinical findings:\n\n1. Abdominal imaging submitted for specialist review.\n2. Relevant organ findings should be correlated with the ultrasound or CT report.\n3. Previous operative history should be reviewed.\n4. Further investigation may be required according to clinical findings.",
        ];

        /*
        |--------------------------------------------------------------------------
        | Cancer Remarks
        |--------------------------------------------------------------------------
        */

        $remarks = [
            "Clinical Remarks\n\n1. Patient advised to attend the scheduled follow-up.\n2. Maintain proper personal hygiene and wound care.\n3. Continue medication as prescribed by the treating doctor.\n4. Report any increase in pain, swelling or discharge.",

            "Further Evaluation Required\n\n1. Review by the colorectal surgery department.\n2. Correlate clinical findings with investigation reports.\n3. Consider further imaging if clinically indicated.\n4. Follow the doctor's advice regarding treatment.",

            "Follow-up Instructions\n\n1. Attend the next appointment on the advised date.\n2. Bring previous reports and investigation documents.\n3. Maintain a clean and dry wound area.\n4. Contact the hospital if symptoms worsen.",

            "Surgical Review\n\n1. Review by the concerned surgical consultant.\n2. Assess the need for further investigation.\n3. Review biopsy or histopathology reports if available.\n4. Further management according to clinical assessment.",

            "Important Observation\n\n1. Current findings should not be considered a confirmed cancer diagnosis.\n2. Correlate with clinical examination and relevant reports.\n3. Biopsy and histopathology may be required when indicated.\n4. Final diagnosis and treatment plan should be determined by the treating specialist.",
        ];

        $createdCount = 0;

        foreach ($patientIds as $patientId) {

            // Approximately 35% of patients receive a sample report.
            if (fake()->boolean(65)) {
                continue;
            }

            // One to three sample findings per report.
            $totalCancer = fake()->numberBetween(1, 3);

            $selectedDescriptions = fake()->randomElements(
                $descriptions,
                $totalCancer
            );

            $selectedRemarks = fake()->randomElements(
                $remarks,
                fake()->numberBetween(1, 2)
            );

            $hashes = [];

            for ($i = 0; $i < $totalCancer; $i++) {
                $hashes[] = hash('sha256', fake()->uuid());
            }

            DB::table('patient_cancer_photos')->insert([
                'patient_id' => $patientId,
                'xray_photo' => null,
                'total_cancer' => $totalCancer,

                'xray_description' => json_encode(
                    array_values($selectedDescriptions),
                    JSON_UNESCAPED_UNICODE
                ),

                'cancer_remarks' => json_encode(
                    array_values($selectedRemarks),
                    JSON_UNESCAPED_UNICODE
                ),

                'cancer_hashes' => json_encode($hashes),

                'cancer_date' => fake()->dateTimeBetween(
                    '2025-01-01 00:00:00',
                    '2026-12-08 23:59:59'
                ),

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $createdCount++;
        }

        $this->command?->info(
            "Patient cancer sample reports created: {$createdCount}"
        );
    }
}
