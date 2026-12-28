<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientCancerPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Image\Image;
use Spatie\Image\Enums\Fit;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class PatientCancerPhotoController extends Controller
{
    /** Display a listing. */

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PatientCancerPhoto::with('patient')
                ->select('patient_cancer_photos.*')
                ->latest();

            return DataTables::eloquent($query)
                ->filter(function ($query) use ($request) {
                    $search = trim($request->input('search.value', ''));

                    if ($search === '') {
                        return;
                    }

                    $query->where(function ($q) use ($search) {
                        $q->whereHas('patient', function ($patientQuery) use ($search) {
                            $patientQuery->where('patient_name', 'like', "%{$search}%")
                                ->orWhere('patient_code', 'like', "%{$search}%");
                        })->orWhere('cancer_remarks', 'like', "%{$search}%");
                    });
                }, true)

                ->addIndexColumn()


                ->addColumn('patient', function ($report) {
                    $patient = $report->patient;

                    if (!$patient) {
                        return '
                            <div class="cancer-patient-empty">
                                <i class="fas fa-user-slash"></i>
                                <span>Patient unavailable</span>
                            </div>
                        ';
                    }

                    $name = e($patient->patient_name ?? 'Unknown Patient');
                    $code = e($patient->patient_code ?? 'N/A');

                    $photo = $patient->patient_photo
                        ? asset(ltrim($patient->patient_photo, '/'))
                        : asset('uploads/images/default.jpg');

                    $patientUrl = route('patients.info', $patient->id);

                    return '
                    <button type="button"
                        class="cancer-patient cancer-patient-info-trigger"
                        data-patient-info
                        data-patient-info-url="' . e($patientUrl) . '"
                        title="View patient information">

                        <img src="' . e($photo) . '"
                            class="cancer-patient-avatar"
                            alt="' . $name . '">

                        <span class="cancer-patient-details">
                            <span class="cancer-patient-name">' . $name . '</span>

                            <span class="cancer-patient-code">
                                <i class="fas fa-id-card"></i>
                                ' . $code . '
                            </span>
                        </span>
                    </button>
                ';
                })


                ->addColumn('total_cancer', function ($report) {
                    return '
                    <span class="cancer-count-badge">
                        <i class="fas fa-ribbon"></i>
                        ' . (int) $report->total_cancer . '
                    </span>
                ';
                })


                ->addColumn('photos', function ($report) {
                    $photos = $this->normalizeCancerArray($report->xray_photo);

                    if (empty($photos)) {
                        return '<span class="cancer-muted">No images</span>';
                    }

                    $html = '<div class="cancer-photo-list">';

                    foreach (array_slice($photos, 0, 4) as $index => $photo) {
                        $url = asset($photo);

                        $html .= '
                        <button type="button"
                            class="cancer-photo-preview"
                            data-global-image="' . e($url) . '"
                            data-caption="Cancer X-ray Image ' . ($index + 1) . '"
                            title="View X-ray image">

                            <img src="' . e($url) . '" alt="Cancer X-ray">
                        </button>
                    ';
                    }

                    if (count($photos) > 4) {
                        $html .= '
                        <span class="cancer-photo-more">
                            +' . (count($photos) - 4) . '
                        </span>
                    ';
                    }

                    $html .= '</div>';

                    return $html;
                })


                ->addColumn('description', function ($report) {
                    $descriptions = $this->normalizeCancerArray(
                        $report->xray_description
                    );

                    $descriptions = collect($descriptions)
                        ->filter(fn($value) => is_string($value) && trim($value) !== '')
                        ->map(fn($value) => $this->cleanCancerText($value))
                        ->values()
                        ->all();

                    return $this->cancerPreviewHtml(
                        implode("\n\n", $descriptions),
                        'description'
                    );
                })

                ->addColumn('remarks', function ($report) {
                    $remarks = $this->normalizeCancerArray($report->cancer_remarks);

                    $remarks = collect($remarks)
                        ->filter(fn($value) => is_string($value) && trim($value) !== '')
                        ->map(fn($value) => $this->cleanCancerText($value))
                        ->values()
                        ->all();

                    return $this->cancerPreviewHtml(
                        implode("\n\n", $remarks),
                        'remarks'
                    );
                })

                ->addColumn('report_date', function ($report) {
                    return $report->created_at
                        ? '<div class="cancer-date">
                            <i class="far fa-calendar-alt"></i>
                            <span>' . e($report->created_at->format('d M Y')) . '</span>
                       </div>'
                        : '<span class="cancer-muted">-</span>';
                })

                ->addColumn('action', function ($report) {
                    $showUrl = route('patient-cancer-photos.show', $report->id);
                    $editUrl = route('patient-cancer-photos.edit', $report->id);
                    $deleteUrl = route('patient-cancer-photos.destroy', $report->id);

                    return '
                    <div class="cancer-actions">
                        <a href="' . $showUrl . '"
                           class="cancer-action-btn view"
                           title="View report">
                          View
                        </a>

                        <a href="' . $editUrl . '"
                           class="cancer-action-btn edit"
                           title="Edit report">Edit
                        </a>

                        <button type="button"
                           class="cancer-action-btn delete cancer-delete-btn"
                           data-url="' . e($deleteUrl) . '"
                           title="Delete report">
                           Delete
                        </button>
                    </div>
                ';
                })

                ->rawColumns([
                    'patient',
                    'total_cancer',
                    'photos',
                    'description',
                    'remarks',
                    'report_date',
                    'action',
                ])
                ->toJson();
        }

        $totalReports = PatientCancerPhoto::count();

        $patientsWithReports = PatientCancerPhoto::distinct('patient_id')
            ->count('patient_id');

        return view(
            'backend.patient_management.patient_cancer.index',
            compact('totalReports', 'patientsWithReports')
        );
    }

    /**
     * Normalize JSON / array attributes.
     */
    private function normalizeCancerArray($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Convert rich text into readable plain text.
     */
    private function cleanCancerText($value): string
    {
        $value = html_entity_decode(
            (string) $value,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $value = preg_replace('/<li[^>]*>/i', '• ', $value);
        $value = preg_replace('/<\/li>/i', "\n", $value);
        $value = preg_replace('/<br\s*\/?>/i', "\n", $value);
        $value = preg_replace('/<\/p>/i', "\n", $value);

        $value = strip_tags($value);
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        $value = preg_replace('/[ \t]+/', ' ', $value);
        $value = preg_replace('/\n{2,}/', "\n", $value);

        return trim($value);
    }

    /**
     * Generate a safe text preview.
     */
    private function cancerPreviewHtml($text, $type): string
    {
        $text = trim((string) $text);

        if ($text === '') {
            return '<span class="cancer-muted">No information</span>';
        }

        $words = preg_split('/\s+/', $text);
        $preview = implode(' ', array_slice($words, 0, 9));

        $html = '<div class="cancer-text-preview">'
            . '<span>' . e($preview) . '</span>';

        if (count($words) > 9 || str_contains($text, "\n")) {
            $html .= '
            <button type="button"
                class="cancer-more-btn patient-cancer-desc-info-btn"
                data-type="' . e($type) . '"
                data-text="' . e($text) . '">
                Read more
            </button>
        ';
        }

        $html .= '</div>';

        return $html;
    }


    public function patientsSync()
    {
        /*Find Patients Who Have Cancer Photos*/
        $patientsWithCancerPhotos = Patient::whereHas('cancerPhotos')
            ->select('id', 'patient_name', 'patient_code', 'is_old_cancer')
            ->get();

        /* Find Patients That Need Synchronization*/
        $patientsToSync = $patientsWithCancerPhotos->where('is_old_cancer', false);

        /* Already Synced Patients */
        $alreadySynced = $patientsWithCancerPhotos->where('is_old_cancer', true)->count();

        /*If Everything Is Already Synced*/
        if ($patientsToSync->isEmpty()) {
            return response()->json([
                'success' => true,
                'status' => 'already_synced',
                'message' => 'All cancer photo patients are already synchronized.',
                'total_patients' => $patientsWithCancerPhotos->count(),
                'already_synced' => $alreadySynced,
                'synced_now' => 0,
                'remaining' => 0,
            ]);
        }

        /*Synchronize Patients*/
        $syncedNow = 0;
        DB::transaction(function () use (
            $patientsToSync,
            &$syncedNow
        ) {
            foreach ($patientsToSync as $patient) {
                $patient->update([
                    'is_old_cancer' => true,
                ]);

                $syncedNow++;
            }
        });

        /* Return Result */
        return response()->json([
            'success' => true,
            'status' => 'synced',
            'message' => 'Cancer photo patients synchronized successfully.',
            'total_patients' => $patientsWithCancerPhotos->count(),
            'already_synced' => $alreadySynced,
            'synced_now' => $syncedNow,
            'remaining' => 0,
        ]);
    }

    public function patientCancerPhotos(Patient $patient)
    {
        $patientCancerPhotos = $patient->cancerPhotos()
            ->latest()
            ->paginate(20);

        return view(
            'backend.patient_management.patient_cancer.index',
            compact('patient', 'patientCancerPhotos')
        );
    }

    /**
     * Show create page.
     */
    public function create()
    {
        $patients = Patient::query()
            ->where(function ($query) {
                $query->where('is_old_cancer', '!=', 1)
                    ->orWhereNull('is_old_cancer');
            })
            ->select(
                'id',
                'patient_name',
                'patient_code',
                'is_old_cancer'
            )
            ->orderBy('patient_name')
            ->get();

        return view(
            'backend.patient_management.patient_cancer.create',
            compact('patients')
        );
    }

    /**
     * Store new cancer report.
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'total_cancer' => 'required|integer|min:0',
            'cancer_remarks' => 'nullable|string',
            'xray_photo' => 'required|array',
            'xray_photo.*' => 'image|mimes:jpg,jpeg,png,webp|max:12288',
            'xray_description' => 'nullable|array',
            'xray_description.*' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        $uploadedPhotos = [];

        try {
            $patient = Patient::findOrFail($request->patient_id);

            /* Build patient folder*/
            $patientFolder = Str::slug($patient->patient_name) . '-' . $patient->id;

            $relativeFolder = "uploads/patients/{$patientFolder}/cancer_photos";
            $uploadPath = public_path($relativeFolder);

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0777, true);
            }

            /* Find Next Cancer Image Number*/
            $nextNumber = 1;
            $existingFiles = File::files($uploadPath);
            foreach ($existingFiles as $file) {
                if (preg_match('/^cancer_(\d+)\.webp$/', $file->getFilename(), $matches)) {
                    $nextNumber = max($nextNumber, ((int) $matches[1]) + 1);
                }
            }

            /*Upload images and convert to WEBP */
            $photos = [];

            foreach ($request->file('xray_photo') as $imageFile) {
                $filename = 'cancer_' . $nextNumber . '.webp';
                $savePath = $uploadPath . DIRECTORY_SEPARATOR . $filename;

                Image::load($imageFile->getRealPath())
                    ->width(1800)
                    ->format('webp')
                    ->quality(75)
                    ->save($savePath);

                $relativePath = $relativeFolder . '/' . $filename;

                $photos[] = $relativePath;
                $uploadedPhotos[] = $relativePath;
                $nextNumber++;
            }

            /* Create DB record*/
            PatientCancerPhoto::create([
                'patient_id' => $request->patient_id,
                'total_cancer' => $request->total_cancer,
                'cancer_remarks' => $request->cancer_remarks,
                'xray_photo' => $photos,
                'xray_description' => $request->xray_description,
            ]);

            DB::commit();

            return redirect()
                ->route('patient-cancer-photos.index')
                ->with('success', 'Cancer report created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            /* Delete uploaded files if store fails */
            if (!empty($uploadedPhotos)) {
                foreach ($uploadedPhotos as $photo) {
                    $fullPath = public_path($photo);

                    if (file_exists($fullPath)) {
                        @unlink($fullPath);
                    }
                }
            }

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(PatientCancerPhoto $patientCancerPhoto)
    {
        $patientCancerPhoto->load([
            'patient.documents',
        ]);

        $patient = $patientCancerPhoto->patient;

        if ($patient) {

            /*
        |--------------------------------------------------------------------------
        | Normalize Treatment Type
        |--------------------------------------------------------------------------
        */

            $treatmentType = $patient->treatment_type;

            if (is_string($treatmentType)) {
                $decoded = json_decode($treatmentType, true);

                $patient->treatment_type = is_array($decoded)
                    ? $decoded
                    : [$treatmentType];
            } elseif (!is_array($treatmentType)) {
                $patient->treatment_type = [];
            }

            /*
        |--------------------------------------------------------------------------
        | Normalize Treatment Images
        |--------------------------------------------------------------------------
        */

            $treatmentImages = $patient->treatment_images;

            if (is_string($treatmentImages)) {
                $decoded = json_decode($treatmentImages, true);

                $patient->treatment_images = is_array($decoded)
                    ? $decoded
                    : [];
            } elseif (!is_array($treatmentImages)) {
                $patient->treatment_images = [];
            }

            /*
        |--------------------------------------------------------------------------
        | Normalize Investigation Images
        |--------------------------------------------------------------------------
        */

            $investigationImages = $patient->investigation_images;

            if (is_string($investigationImages)) {
                $decoded = json_decode($investigationImages, true);

                $patient->investigation_images = is_array($decoded)
                    ? $decoded
                    : [];
            } elseif (!is_array($investigationImages)) {
                $patient->investigation_images = [];
            }

            /*
        |--------------------------------------------------------------------------
        | Normalize Patient Location
        |--------------------------------------------------------------------------
        */

            switch ((int) $patient->location_type) {

                case 1:
                    $patient->display_location = [
                        'type' => 'Simple Location',
                        'fields' => [
                            [
                                'label' => 'Location',
                                'value' => $patient->location_simple,
                                'icon' => 'fas fa-map-marker-alt',
                                'col' => 'col-md-6',
                            ],
                        ],
                    ];
                    break;

                case 2:
                    $patient->display_location = [
                        'type' => 'Bangladesh Address',
                        'fields' => [
                            [
                                'label' => 'House / Address',
                                'value' => $patient->house_address,
                                'icon' => 'fas fa-home',
                                'col' => 'col-md-6',
                            ],
                            [
                                'label' => 'City',
                                'value' => $patient->city,
                                'icon' => 'fas fa-city',
                                'col' => 'col-md-3',
                            ],
                            [
                                'label' => 'District',
                                'value' => $patient->district,
                                'icon' => 'fas fa-map',
                                'col' => 'col-md-3',
                            ],
                            [
                                'label' => 'Post Code',
                                'value' => $patient->post_code,
                                'icon' => 'fas fa-mail-bulk',
                                'col' => 'col-md-3',
                            ],
                        ],
                    ];
                    break;

                case 3:
                    $patient->display_location = [
                        'type' => 'Outside Bangladesh',
                        'fields' => [
                            [
                                'label' => 'Country',
                                'value' => $patient->country,
                                'icon' => 'fas fa-globe',
                                'col' => 'col-md-6',
                            ],
                            [
                                'label' => 'Passport Number',
                                'value' => $patient->passport_no,
                                'icon' => 'fas fa-passport',
                                'col' => 'col-md-6',
                            ],
                        ],
                    ];
                    break;

                default:
                    $patient->display_location = [
                        'type' => 'Location',
                        'fields' => [],
                    ];
                    break;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Normalize Cancer / X-Ray Images
    |--------------------------------------------------------------------------
    */

        $xrayPhotos = $patientCancerPhoto->xray_photo;

        if (is_string($xrayPhotos)) {

            $decoded = json_decode($xrayPhotos, true);

            $patientCancerPhoto->xray_photo = is_array($decoded)
                ? $decoded
                : [];
        } elseif (is_array($xrayPhotos)) {

            $patientCancerPhoto->xray_photo = $xrayPhotos;
        } else {

            $patientCancerPhoto->xray_photo = [];
        }

        return view(
            'backend.patient_management.patient_cancer.show',
            compact('patientCancerPhoto')
        );
    }
    /**
     * Show the form for editing the specified resource.
     */

    public function edit(PatientCancerPhoto $patientCancerPhoto)
    {
        $patients = Patient::orderBy('patient_name')->get();

        /*
    |--------------------------------------------------------------------------
    | Existing X-Ray Photos
    |--------------------------------------------------------------------------
    */

        $oldPhotos = is_array($patientCancerPhoto->xray_photo)
            ? $patientCancerPhoto->xray_photo
            : $this->normalizeCancerArray($patientCancerPhoto->xray_photo);

        $photoLastUpdated = [];

        foreach ($oldPhotos as $photo) {
            $filePath = public_path($photo);

            $photoLastUpdated[$photo] = File::exists($filePath)
                ? Carbon::createFromTimestamp(File::lastModified($filePath))
                : null;
        }

        /*
    |--------------------------------------------------------------------------
    | Normalize X-Ray Descriptions
    |--------------------------------------------------------------------------
    |
    | Preserve CKEditor HTML formatting for the edit page.
    |
    */

        $xrayDescriptions = $this->normalizeCancerArray(
            $patientCancerPhoto->xray_description
        );

        /*
    |--------------------------------------------------------------------------
    | Remove Empty Descriptions
    |--------------------------------------------------------------------------
    */

        $xrayDescriptions = array_values(
            array_filter(
                $xrayDescriptions,
                fn($description) => trim(strip_tags($description)) !== ''
            )
        );

        /*
    |--------------------------------------------------------------------------
    | Return Edit View
    |--------------------------------------------------------------------------
    */

        return view(
            'backend.patient_management.patient_cancer.edit',
            compact(
                'patientCancerPhoto',
                'patients',
                'oldPhotos',
                'photoLastUpdated',
                'xrayDescriptions'
            )
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, PatientCancerPhoto $patientCancerPhoto)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'total_cancer' => 'required|integer|min:0',
            'cancer_remarks' => 'nullable|string',
            'xray_photo.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:12288',
            'xray_description' => 'nullable|string',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'nullable|string',
        ]);

        DB::beginTransaction();
        $newUploadedPhotos = [];
        $deletedOldPhotos = [];

        try {
            $patient = Patient::findOrFail($request->patient_id);
            /* Build patient folder */
            $patientName = $patient->patient_name ?? ('patient-' . $patient->id);
            $patientFolderName = Str::slug($patientName);

            $relativeFolder = 'uploads/images/patient_photos/' . $patientFolderName . '/cancer';
            $uploadPath = public_path($relativeFolder);

            $patientFolder = Str::slug($patient->patient_name) . '-' . $patient->id;
            $relativeFolder = "uploads/patients/{$patientFolder}/cancer_photos";
            $uploadPath = public_path($relativeFolder);

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0777, true);
            }

            /* Current photos from DB */
            $photos = is_array($patientCancerPhoto->xray_photo)
                ? $patientCancerPhoto->xray_photo
                : [];

            /*Delete selected old images  */
            if ($request->filled('delete_images')) {
                foreach ($request->delete_images as $deleteImage) {
                    $deleteImage = trim($deleteImage);

                    if ($deleteImage === '') {
                        continue;
                    }

                    // Keep backup in case rollback is needed
                    if (in_array($deleteImage, $photos)) {
                        $deletedOldPhotos[] = $deleteImage;
                    }

                    // Delete physical file from public folder
                    $fullPath = public_path($deleteImage);

                    if (file_exists($fullPath)) {
                        @unlink($fullPath);
                    }

                    // Remove from array
                    $photos = array_values(array_filter($photos, function ($img) use ($deleteImage) {
                        return $img !== $deleteImage;
                    }));
                }
            }

            /*Upload new images and convert to WEBP */
            if ($request->hasFile('xray_photo')) {
                // Find the next available cancer number
                $nextNumber = 1;

                $existingFiles = File::files($uploadPath);

                foreach ($existingFiles as $file) {
                    if (preg_match('/^cancer_(\d+)\.webp$/', $file->getFilename(), $matches)) {
                        $nextNumber = max($nextNumber, ((int) $matches[1]) + 1);
                    }
                }

                foreach ($request->file('xray_photo') as $imageFile) {
                    $filename = 'cancer_' . $nextNumber . '.webp';
                    $savePath = $uploadPath . DIRECTORY_SEPARATOR . $filename;

                    Image::load($imageFile->getRealPath())
                        ->width(1800)
                        ->format('webp')
                        ->quality(75)
                        ->save($savePath);

                    $relativePath = $relativeFolder . '/' . $filename;
                    $photos[] = $relativePath;
                    $newUploadedPhotos[] = $relativePath;
                    $nextNumber++;
                }
            }

            /*Update DB record */
            $patientCancerPhoto->update([
                'patient_id' => $request->patient_id,
                'total_cancer' => $request->total_cancer,
                'cancer_remarks' => $request->cancer_remarks,
                'xray_photo' => $photos,
                'xray_description' => $request->xray_description,
            ]);

            DB::commit();

            return redirect()
                ->route('patient-cancer-photos.index')
                ->with('success', 'Cancer report updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            /* Delete newly uploaded files if update fails */
            if (!empty($newUploadedPhotos)) {
                foreach ($newUploadedPhotos as $photo) {
                    $fullPath = public_path($photo);

                    if (file_exists($fullPath)) {
                        @unlink($fullPath);
                    }
                }
            }

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PatientCancerPhoto $patientCancerPhoto)
    {
        DB::beginTransaction();

        try {

            // Delete all stored X-ray images
            if (!empty($patientCancerPhoto->xray_photo)) {

                foreach ($patientCancerPhoto->xray_photo as $photo) {

                    Storage::disk('public')
                        ->delete('patient_cancer_photos/' . $photo);
                }
            }

            // Delete database record
            $patientCancerPhoto->delete();

            DB::commit();

            return redirect()
                ->route('patient-cancer-photos.index')
                ->with('success', 'Cancer report deleted successfully.');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('patient-cancer-photos.index')
                ->with('error', $e->getMessage());
        }
    }
}
