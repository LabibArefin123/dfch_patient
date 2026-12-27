<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            // PermissionSeeder::class,
            // PatientSeeder::class,
            CurrentPatientCancerSeeder::class,
            // PatientCancerSeeder::class,
            // PatientReferenceSeeder::class,
            // PatientEmergencySeeder::class,

            // PatientPhotoHashSeeder::class,
            // PatientDocumentHashSeeder::class,
            // PatientMeetingScheduleSeeder::class,
            // PatientHashSeeder::class,
            // SpecialistSeeder::class,
            // SpecialistCardSeeder::class,
            // AboutDoctorsSeeder::class,
            // UserSeeder::class,
        ]);
    }
}
