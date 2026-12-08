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

        $descriptions = [
            // General skin and wound conditions
            '<h4>Skin Condition Assessment</h4>
            <p>Clinical observation of the affected skin area:</p>
            <ol>
                <li>Skin condition: Normal with mild irritation.</li>
                <li>Colour: Slightly reddish.</li>
                <li>Swelling: Mild local swelling.</li>
                <li>Discharge: No significant discharge observed.</li>
                <li>Overall condition: Stable.</li>
            </ol>',

            '<h4>Severe Skin Condition</h4>
            <p>Observed findings during clinical examination:</p>
            <ol>
                <li>Skin condition: Poor.</li>
                <li>Marked redness and inflammation.</li>
                <li>Localised swelling with tenderness.</li>
                <li>Possible secondary infection.</li>
                <li>Further surgical evaluation advised.</li>
            </ol>',

            '<h4>Wound Assessment</h4>
            <p>Examination of the affected wound area:</p>
            <ol>
                <li>Wound condition: Partially healed.</li>
                <li>Skin around wound: Red and irritated.</li>
                <li>Discharge: Mild serous discharge.</li>
                <li>Healing status: Requires regular dressing.</li>
                <li>Follow-up: Review after dressing.</li>
            </ol>',

            // Piles and colorectal conditions
            '<h4>Haemorrhoid (Piles) Assessment</h4>
            <p>Clinical findings related to the patient complaints:</p>
            <ol>
                <li>Perianal condition: Swelling observed.</li>
                <li>Bleeding: History of bleeding during defecation.</li>
                <li>Pain: Discomfort during bowel movement.</li>
                <li>Local inflammation: Mild.</li>
                <li>Further colorectal surgical assessment recommended.</li>
            </ol>',

            '<h4>Anal Fissure Assessment</h4>
            <p>Perianal examination findings:</p>
            <ol>
                <li>Visible fissure-like lesion.</li>
                <li>Localised pain and tenderness.</li>
                <li>Mild inflammation around the affected area.</li>
                <li>Patient reports discomfort during defecation.</li>
                <li>Clinical follow-up recommended.</li>
            </ol>',

            '<h4>Fistula Assessment</h4>
            <p>Examination of the perianal region:</p>
            <ol>
                <li>External opening noted in the perianal area.</li>
                <li>Localised tenderness present.</li>
                <li>Intermittent discharge reported.</li>
                <li>Surrounding skin appears irritated.</li>
                <li>Further evaluation for fistula tract advised.</li>
            </ol>',

            '<h4>Perianal Abscess Assessment</h4>
            <p>Clinical observation:</p>
            <ol>
                <li>Localised swelling around the perianal region.</li>
                <li>Skin appears reddish and inflamed.</li>
                <li>Marked tenderness on examination.</li>
                <li>Possible collection of pus.</li>
                <li>Urgent review by the surgical team advised.</li>
            </ol>',

            // Liver and general surgery
            '<h4>Liver Examination Report</h4>
            <p>Imaging and clinical assessment summary:</p>
            <ol>
                <li>Liver size and appearance require correlation with imaging.</li>
                <li>Focal lesion assessment recommended where applicable.</li>
                <li>Relevant LFT reports should be reviewed.</li>
                <li>Previous medical and surgical history should be considered.</li>
                <li>Specialist consultation advised.</li>
            </ol>',

            '<h4>Post-operative Wound Assessment</h4>
            <p>Follow-up examination after surgical procedure:</p>
            <ol>
                <li>Operative wound condition: Satisfactory.</li>
                <li>Wound edges: Mostly approximated.</li>
                <li>Surrounding skin: Mild redness.</li>
                <li>No obvious active bleeding observed.</li>
                <li>Regular dressing and follow-up advised.</li>
            </ol>',

            '<h4>Abdominal Imaging Review</h4>
            <p>Summary of investigation and clinical findings:</p>
            <ol>
                <li>Abdominal imaging submitted for specialist review.</li>
                <li>Relevant organ findings should be correlated with the ultrasound or CT report.</li>
                <li>Previous operative history should be reviewed.</li>
                <li>Further investigation may be required according to clinical findings.</li>
            </ol>',
        ];

        $remarks = [
            '<h4>Clinical Remarks</h4>
            <ul>
                <li>Patient advised to attend the scheduled follow-up.</li>
                <li>Maintain proper personal hygiene and wound care.</li>
                <li>Continue medication as prescribed by the treating doctor.</li>
                <li>Report any increase in pain, swelling or discharge.</li>
            </ul>',

            '<h4>Further Evaluation Required</h4>
            <ul>
                <li>Review by the colorectal surgery department.</li>
                <li>Correlate clinical findings with investigation reports.</li>
                <li>Consider further imaging if clinically indicated.</li>
                <li>Follow the doctors advice regarding treatment.</li>
            </ul>',

            '<h4>Follow-up Instructions</h4>
            <ol>
                <li>Attend the next appointment on the advised date.</li>
                <li>Bring previous reports and investigation documents.</li>
                <li>Maintain a clean and dry wound area.</li>
                <li>Contact the hospital if symptoms worsen.</li>
            </ol>',

            '<h4>Surgical Review</h4>
            <ul>
                <li>Review by the concerned surgical consultant.</li>
                <li>Assess the need for further investigation.</li>
                <li>Review biopsy or histopathology reports if available.</li>
                <li>Further management according to clinical assessment.</li>
            </ul>',

            '<h4>Important Observation</h4>
            <ol>
                <li>Current findings should not be considered a confirmed cancer diagnosis.</li>
                <li>Correlate with clinical examination and relevant reports.</li>
                <li>Biopsy and histopathology may be required when indicated.</li>
                <li>Final diagnosis and treatment plan should be determined by the treating specialist.</li>
            </ol>',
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
                    $selectedDescriptions,
                    JSON_UNESCAPED_UNICODE
                ),
                'cancer_remarks' => json_encode(
                    $selectedRemarks,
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
