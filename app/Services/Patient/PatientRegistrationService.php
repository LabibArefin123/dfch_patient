<?php

namespace App\Services\Patient;

use App\Http\Requests\Patient\PatientStoreRequest;
use App\Models\Patient;
use App\Models\PatientEmergency;
use App\Models\PatientCancerPhoto;
use App\Models\PatientDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\Image\Image;

class PatientRegistrationService
{
    public function register(PatientStoreRequest $request): Patient
    {
        return DB::transaction(function () use ($request) {

            $validated = $request->validated();

            // Move your existing complete registration logic here:
            $validated['is_referred'] = $request->boolean('is_referred');
            $validated['is_emergency'] = $request->boolean('is_emergency');
            $validated['is_old_cancer'] = $request->boolean('is_old_cancer');
            $validated['is_treatment'] = $request->boolean('is_treatment');
            $validated['is_investigated'] = $request->boolean('is_investigated');

            /* Treatment Cleanup */
            if (!$validated['is_treatment']) {
                $validated['treatment_information'] = null;
                $validated['treatment_type'] = null;
                $validated['treatment_images'] = null;
                $validated['treatment_hashes'] = null;
            }

            /* Investigation Cleanup */
            if (!$validated['is_investigated']) {
                $validated['investigation_information'] = null;
                $validated['investigation_type'] = null;
                $validated['investigation_images'] = null;
                $validated['investigation_hashes'] = null;
            }

            /* Cancer Cleanup */
            if (!$validated['is_old_cancer']) {
                $validated['total_cancer'] = null;
            }

            /* Emergency Cleanup */
            if (!$validated['is_emergency']) {
                $validated['reason'] = null;
                $validated['emergency_date'] = null;
            }

            /*Location Cleanup*/
            if ($request->location_type != 1) {
                $validated['location_simple'] = null;
            }

            if ($request->location_type != 2) {
                $validated['house_address'] = null;
                $validated['city'] = null;
                $validated['district'] = null;
                $validated['post_code'] = null;
            }

            if ($request->location_type != 3) {
                $validated['country'] = null;
                $validated['passport_no'] = null;
            }

            /*Create Patient*/
            $patient = Patient::create($validated);
            if ($validated['is_emergency']) {
                PatientEmergency::create([
                    'patient_id' => $patient->id,
                    'is_emergency' => true,
                    'reason' => $request->reason,
                    'emergency_date' => $request->emergency_date,
                ]);
            }

            /* Generate Patient Code*/
            $patient->update([
                'patient_code' => 'DFCH-' . now()->format('Y') . '-' . str_pad($patient->id, 9, '0', STR_PAD_LEFT),
            ]);

            /*Patient Folder */
            $patientFolder = Str::slug($patient->patient_name . '-' . $patient->id);

            /*Folder Paths*/
            $imagePath = public_path("uploads/patients/{$patientFolder}/image");
            $documentPath = public_path("uploads/patients/{$patientFolder}/documents");
            $treatmentPath = public_path("uploads/patients/{$patientFolder}/treatment_photos");
            $investigationPath = public_path("uploads/patients/{$patientFolder}/investigation_photos");
            $cancerPath = public_path("uploads/patients/{$patientFolder}/cancer_photos");

            /* Create Directories */
            File::ensureDirectoryExists($imagePath);
            File::ensureDirectoryExists($documentPath);
            File::ensureDirectoryExists($treatmentPath);
            File::ensureDirectoryExists($investigationPath);
            File::ensureDirectoryExists($cancerPath);

            /* Upload Cancer Images*/
            if ($validated['is_old_cancer']) {
                $xrayPhotos = [];
                $xrayHashes = [];

                if ($validated['is_old_cancer'] && $request->hasFile('xray_photo')) {
                    $nextNumber = 1;
                    foreach (File::files($cancerPath) as $file) {
                        if (preg_match('/^cancer_(\d+)\.webp$/', $file->getFilename(), $match)) {
                            $nextNumber = max($nextNumber, ((int)$match[1]) + 1);
                        }
                    }

                    foreach ($request->file('xray_photo') as $image) {
                        $filename = "cancer_{$nextNumber}.webp";
                        Image::load($image->getRealPath())
                            ->width(1800)
                            ->format('webp')
                            ->quality(75)
                            ->save($cancerPath . DIRECTORY_SEPARATOR . $filename);

                        $xrayPhotos[] = "uploads/patients/{$patientFolder}/cancer_photos/{$filename}";
                        $xrayHashes[] = hash_file('sha256', $cancerPath . DIRECTORY_SEPARATOR . $filename);

                        $nextNumber++;
                    }

                    PatientCancerPhoto::create([
                        'patient_id' => $patient->id,
                        'total_cancer' => $request->total_cancer,
                        'xray_photo' => $xrayPhotos,
                        'cancer_hashes' => $xrayHashes,
                        'xray_description' => $request->xray_description,
                        'cancer_remarks' => $request->cancer_remarks,
                    ]);
                }
            }

            /* Upload Referred Documents*/
            if ($request->hasFile('documents')) {
                $nextNumber = 1;

                foreach (File::files($documentPath) as $file) {
                    if (preg_match('/^document_(\d+)/', pathinfo($file->getFilename(), PATHINFO_FILENAME), $match)) {
                        $nextNumber = max($nextNumber, ((int)$match[1]) + 1);
                    }
                }

                foreach ($request->file('documents') as $file) {
                    $extension = strtolower($file->getClientOriginalExtension());

                    $imageExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                    if (in_array($extension, $imageExtensions)) {
                        $filename = "document_{$nextNumber}.webp";
                        Image::load($file->getRealPath())
                            ->width(1800)
                            ->format('webp')
                            ->quality(75)
                            ->save($documentPath . DIRECTORY_SEPARATOR . $filename);
                    } else {

                        $filename = "document_{$nextNumber}.{$extension}";
                        $file->move($documentPath, $filename);
                    }

                    PatientDocument::create([
                        'patient_id' => $patient->id,
                        'document_name' => $file->getClientOriginalName(),
                        'file_path' => "uploads/patients/{$patientFolder}/documents/{$filename}",
                        'document_type' => 'recommendation',
                        'file_hash' => hash_file('sha256', $documentPath . DIRECTORY_SEPARATOR . $filename),
                    ]);

                    $nextNumber++;
                }
            }

            /*Upload Treatment Images  */
            if (
                $validated['is_treatment'] &&
                $request->hasFile('treatment_images')
            ) {

                $treatmentImages = [];
                $treatmentHashes = [];

                $nextNumber = 1;

                foreach (File::files($treatmentPath) as $file) {

                    if (
                        preg_match(
                            '/^treatment_(\d+)\.webp$/',
                            $file->getFilename(),
                            $match
                        )
                    ) {
                        $nextNumber = max($nextNumber, ((int) $match[1]) + 1);
                    }
                }

                foreach ($request->file('treatment_images') as $image) {

                    $filename = "treatment_{$nextNumber}.webp";
                    $fullPath = $treatmentPath . DIRECTORY_SEPARATOR . $filename;

                    Image::load($image->getRealPath())
                        ->width(1800)
                        ->format('webp')
                        ->quality(75)
                        ->save($fullPath);

                    $treatmentImages[] = "uploads/patients/{$patientFolder}/treatment_photos/{$filename}";
                    $treatmentHashes[] = hash_file('sha256', $fullPath);
                    $nextNumber++;
                }

                /*IMPORTANT: Save Treatment Images + Hashes    */
                $patient->update([
                    'treatment_images' => $treatmentImages,
                    'treatment_hashes' => $treatmentHashes,
                ]);
            }


            /* Upload Investigation Images*/
            if (
                $validated['is_investigated'] &&
                $request->hasFile('investigation_images')
            ) {

                $investigationImages = [];
                $investigationHashes = [];
                $nextNumber = 1;

                foreach (File::files($investigationPath) as $file) {

                    if (
                        preg_match(
                            '/^investigation_(\d+)\.webp$/',
                            $file->getFilename(),
                            $match
                        )
                    ) {
                        $nextNumber = max($nextNumber, ((int) $match[1]) + 1);
                    }
                }

                foreach (
                    $request->file('investigation_images') as $image
                ) {

                    $filename = "investigation_{$nextNumber}.webp";

                    $fullPath =
                        $investigationPath .
                        DIRECTORY_SEPARATOR .
                        $filename;

                    Image::load($image->getRealPath())
                        ->width(1800)
                        ->format('webp')
                        ->quality(75)
                        ->save($fullPath);

                    $investigationImages[] = "uploads/patients/{$patientFolder}/investigation_photos/{$filename}";

                    $investigationHashes[] =
                        hash_file('sha256', $fullPath);

                    $nextNumber++;
                }

                /*IMPORTANT: Save Investigation Images + Hashes */
                $patient->update([
                    'investigation_images' => $investigationImages,
                    'investigation_hashes' => $investigationHashes,
                ]);
            }

            return $patient;
        });
    }
}
