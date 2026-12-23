<?php

namespace App\Services\Patient;

use App\Http\Requests\Patient\PatientUpdateRequest;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\PatientEmergency;
use App\Models\PatientCancerPhoto;
use Spatie\Image\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class PatientUpdateService
{
    public function __construct(
        private PatientImageService $imageService
    ) {}

    public function update(PatientUpdateRequest $request, Patient $patient):void {
        $validated = $request->validated();

        // Normalize checkbox values.
        $validated['is_referred'] = $request->boolean('is_referred');
        $validated['is_emergency'] = $request->boolean('is_emergency');
        $validated['is_old_cancer'] = $request->boolean('is_old_cancer');
        $validated['is_treatment'] = $request->boolean('is_treatment');
        $validated['is_investigated'] = $request->boolean('is_investigated');

        // Treatment cleanup.
        if (!$validated['is_treatment']) {
            $validated['treatment_information'] = null;
            $validated['treatment_type'] = null;
        }

        // Investigation cleanup.
        if (!$validated['is_investigated']) {
            $validated['investigation_information'] = null;
            $validated['investigation_type'] = null;
        }

        // Cancer cleanup.
        if (!$validated['is_old_cancer']) {
            $validated['total_cancer'] = null;
        }

        // Emergency cleanup.
        if (!$validated['is_emergency']) {
            $validated['reason'] = null;
            $validated['emergency_date'] = null;
        }

        // Location cleanup.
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

        // Remove fields handled separately by file/related-record logic.
        unset(
            $validated['documents'],
            $validated['patient_photo'],
            $validated['treatment_images'],
            $validated['investigation_images'],
            $validated['xray_photo'],
            $validated['xray_description'],
            $validated['cancer_remarks'],
            $validated['total_cancer'],
            $validated['reason'],
            $validated['emergency_date']
        );

        // Save ordinary patient fields and flags.
        $patient->update($validated);
        $patientFolder = Str::slug($patient->patient_name . '-' . $patient->id);

        /*Folder Paths*/
        $imagePath = public_path("uploads/patients/{$patientFolder}/image");
        $documentPath = public_path("uploads/patients/{$patientFolder}/documents");
        $treatmentPath = public_path("uploads/patients/{$patientFolder}/treatment_photos");
        $investigationPath = public_path("uploads/patients/{$patientFolder}/investigation_photos");
        $cancerPath = public_path("uploads/patients/{$patientFolder}/cancer_photos");

        /*Ensure Directories*/
        File::ensureDirectoryExists($imagePath);
        File::ensureDirectoryExists($documentPath);
        File::ensureDirectoryExists($treatmentPath);
        File::ensureDirectoryExists($investigationPath);
        File::ensureDirectoryExists($cancerPath);

        $documents = PatientDocument::where('patient_id', $patient->id)->get();
        foreach ($documents as $document) {
            if (str_starts_with($document->file_path, 'uploads/images/patients/')) {
                $newPath = $this->imageService->migrateOldImage(
                    $document->file_path,
                    $documentPath,
                    'document'
                );
                if ($newPath !== $document->file_path) {
                    $document->update([
                        'file_path' => $newPath,
                        'file_hash' => hash_file('sha256', public_path($newPath)),
                    ]);
                }
            }
        }
        /* Upload Referred Documents */
        if ($request->hasFile('documents')) {
            $nextNumber = 1;
            foreach (File::files($documentPath) as $file) {
                if (preg_match('/^document_(\d+)/', $file->getFilename(), $match)) {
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
                    'file_hash' => hash_file(
                        'sha256',
                        $documentPath . DIRECTORY_SEPARATOR . $filename
                    ),
                ]);
                $nextNumber++;
            }
        }

        /* Update Emergency Information*/
        if ($validated['is_emergency']) {
            $emergency = PatientEmergency::firstOrNew([
                'patient_id' => $patient->id,
            ]);

            $emergency->is_emergency = true;
            $emergency->reason = $request->reason;
            $emergency->emergency_date = $request->emergency_date;
            $emergency->save();
        } else {
            PatientEmergency::where('patient_id', $patient->id)->delete();
        }


        /* Migrate Old Treatment Images*/
        $treatmentImages = $patient->treatment_images ?? [];
        $treatmentHashes = $patient->treatment_hashes ?? [];
        foreach ($treatmentImages as $key => $oldImage) {

            $newPath = $this->imageService->migrateOldImage(
                $oldImage,
                $treatmentPath,
                'treatment'
            );

            if ($newPath !== $oldImage) {

                $treatmentImages[$key] = $newPath;
                $treatmentHashes[$key] = hash_file('sha256', public_path($newPath));
            }
        }

        $patient->update([
            'treatment_images' => $treatmentImages,
            'treatment_hashes' => $treatmentHashes,
        ]);

        /* Upload Treatment Images */
        if ($validated['is_treatment'] && $request->hasFile('treatment_images')) {
            $treatmentImages = $patient->treatment_images ?? [];
            $treatmentHashes = $patient->treatment_hashes ?? [];
            $nextNumber = 1;
            foreach (File::files($treatmentPath) as $file) {
                if (preg_match('/^treatment_(\d+)\.webp$/', $file->getFilename(), $match)) {
                    $nextNumber = max(
                        $nextNumber,
                        ((int)$match[1]) + 1
                    );
                }
            }

            foreach ($request->file('treatment_images') as $image) {
                $filename = "treatment_{$nextNumber}.webp";
                Image::load($image->getRealPath())
                    ->width(1800)
                    ->format('webp')
                    ->quality(75)
                    ->save($treatmentPath . DIRECTORY_SEPARATOR . $filename);


                $treatmentImages[] = "uploads/patients/{$patientFolder}/treatment_photos/{$filename}";
                $treatmentHashes[] = hash_file(
                    'sha256',
                    $treatmentPath . DIRECTORY_SEPARATOR . $filename
                );

                $nextNumber++;
            }

            $patient->update([
                'treatment_images' => $treatmentImages,
                'treatment_hashes' => $treatmentHashes,
            ]);
        }

        /* Migrate Old Investigation Images */
        $investigationImages = $patient->investigation_images ?? [];
        $investigationHashes = $patient->investigation_hashes ?? [];

        foreach ($investigationImages as $key => $oldImage) {

            $newPath = $this->imageService->migrateOldImage(
                $oldImage,
                $investigationPath,
                'investigation'
            );

            if ($newPath !== $oldImage) {

                $investigationImages[$key] = $newPath;
                $investigationHashes[$key] = hash_file('sha256', public_path($newPath));
            }
        }

        $patient->update([
            'investigation_images' => $investigationImages,
            'investigation_hashes' => $investigationHashes,
        ]);

        /* Upload Investigation Images */
        if ($validated['is_investigated'] && $request->hasFile('investigation_images')) {
            $investigationImages = $patient->investigation_images ?? [];
            $investigationHashes = $patient->investigation_hashes ?? [];
            $nextNumber = 1;

            foreach (File::files($investigationPath) as $file) {
                if (preg_match('/^investigation_(\d+)\.webp$/', $file->getFilename(), $match)) {
                    $nextNumber = max($nextNumber, ((int)$match[1]) + 1);
                }
            }

            foreach ($request->file('investigation_images') as $image) {
                $filename = "investigation_{$nextNumber}.webp";
                Image::load($image->getRealPath())
                    ->width(1800)
                    ->format('webp')
                    ->quality(75)
                    ->save($investigationPath . DIRECTORY_SEPARATOR . $filename);

                $investigationImages[] = "uploads/patients/{$patientFolder}/investigation_photos/{$filename}";

                $investigationHashes[] =
                    hash_file(
                        'sha256',
                        $investigationPath . DIRECTORY_SEPARATOR . $filename
                    );

                $nextNumber++;
            }

            $patient->update([
                'investigation_images' => $investigationImages,
                'investigation_hashes' => $investigationHashes,
            ]);
        }

        /*Migrate Old Cancer Images*/
        $cancer = PatientCancerPhoto::where('patient_id', $patient->id)->first();

        if ($cancer) {
            $photos = $cancer->xray_photo ?? [];
            $hashes = $cancer->cancer_hashes ?? [];

            foreach ($photos as $key => $oldImage) {
                $newPath = $this->imageService->migrateOldImage($oldImage, $cancerPath, 'cancer');
                if ($newPath !== $oldImage) {
                    $photos[$key] = $newPath;
                    $hashes[$key] = hash_file('sha256', public_path($newPath));
                }
            }

            $cancer->update([
                'xray_photo' => $photos,
                'cancer_hashes' => $hashes,
            ]);
        }

        /*Update Cancer Information*/
        $cancer = PatientCancerPhoto::firstOrNew(['patient_id' => $patient->id]);

        if ($validated['is_old_cancer']) {
            $cancer = $cancer ?: new PatientCancerPhoto();

            /* Existing Cancer Images  */
            $photos = is_array($cancer->xray_photo) ? $cancer->xray_photo : [];
            $hashes = is_array($cancer->cancer_hashes) ? $cancer->cancer_hashes : [];

            /* Migrate Old Cancer Images */
            foreach ($photos as $key => $oldImage) {
                if (!$oldImage) {
                    continue;
                }

                $newPath = $this->imageService->migrateOldImage($oldImage, $cancerPath, 'cancer');

                if ($newPath !== $oldImage) {
                    $photos[$key] = $newPath;
                    $absolutePath = public_path($newPath);

                    if (File::exists($absolutePath)) {
                        $hashes[$key] = hash_file(
                            'sha256',
                            $absolutePath
                        );
                    }
                }
            }

            /*Upload New Cancer Images */
            if ($request->hasFile('xray_photo')) {
                $nextNumber = 1;
                foreach (File::files($cancerPath) as $file) {
                    if (
                        preg_match('/^cancer_(\d+)\.webp$/', $file->getFilename(), $match)
                    ) {
                        $nextNumber = max($nextNumber, ((int) $match[1]) + 1);
                    }
                }

                foreach ($request->file('xray_photo') as $image) {
                    $filename = "cancer_{$nextNumber}.webp";
                    $fullPath = $cancerPath . DIRECTORY_SEPARATOR . $filename;

                    Image::load($image->getRealPath())
                        ->width(1800)
                        ->format('webp')
                        ->quality(75)
                        ->save($fullPath);

                    $photos[] = "uploads/patients/{$patientFolder}/cancer_photos/{$filename}";
                    $hashes[] = hash_file('sha256', $fullPath);
                    $nextNumber++;
                }
            }

            /*
            | Save Cancer Information
            | xray_description and cancer_remarks are SINGLE values.
            | They are not connected to individual images.
            */

            $cancer->patient_id = $patient->id;
            $cancer->total_cancer = $request->total_cancer;
            $cancer->xray_photo = array_values($photos);
            $cancer->cancer_hashes = array_values($hashes);
            $cancer->xray_description = $request->filled('xray_description')
                ? json_encode([
                    'content' => $request->xray_description,
                ], JSON_UNESCAPED_UNICODE)
                : null;

            $cancer->cancer_remarks = $request->filled('cancer_remarks')
                ? json_encode([
                    'content' => $request->cancer_remarks,
                ], JSON_UNESCAPED_UNICODE)
                : null;
            $cancer->save();
        } else {

            /*Cancer Disabled */
            if ($cancer) {
                $cancer->delete();
            }

            /* Remove Cancer Files= */
            if (File::exists($cancerPath)) {
                File::deleteDirectory($cancerPath);
                File::ensureDirectoryExists($cancerPath);
            }
        }

        /* Migrate Old Profile Photo */

        if (
            $patient->patient_photo &&
            str_starts_with($patient->patient_photo, 'uploads/images/patients/')
        ) {

            $newProfile = $this->imageService->migrateOldImage(
                $patient->patient_photo,
                $imagePath,
                'patient_profile'
            );

            if ($newProfile !== $patient->patient_photo) {

                $patient->update([
                    'patient_photo' => $newProfile,
                    'photo_hash' => hash_file(
                        'sha256',
                        public_path($newProfile)
                    ),
                ]);
            }
        }

        /* Update Patient Profile Photo  */

        if ($request->hasFile('patient_photo')) {
            // Delete current profile image
            if (
                $patient->patient_photo &&
                file_exists(public_path($patient->patient_photo))
            ) {
                unlink(public_path($patient->patient_photo));
            }

            // Find next file number
            $nextNumber = 1;

            foreach (File::files($imagePath) as $file) {
                if (preg_match('/^patient_profile_(\d+)\.webp$/', $file->getFilename(), $match)) {
                    $nextNumber = max($nextNumber, ((int) $match[1]) + 1);
                }
            }

            $filename = "patient_profile_{$nextNumber}.webp";

            Image::load($request->file('patient_photo')->getRealPath())
                ->width(1800)
                ->format('webp')
                ->quality(75)
                ->save($imagePath . DIRECTORY_SEPARATOR . $filename);

            $patient->update([
                'patient_photo' => "uploads/patients/{$patientFolder}/image/{$filename}",
                'photo_hash' => hash_file(
                    'sha256',
                    $imagePath . DIRECTORY_SEPARATOR . $filename
                ),
            ]);
        }
    }
}
