<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientCancer;
use App\Models\PatientCancerPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Spatie\Image\Image;
use Throwable;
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
            $query = PatientCancerPhoto::with([
                'patient',
                'cancers',
            ])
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
                            $patientQuery
                                ->where('patient_name', 'like', "%{$search}%")
                                ->orWhere('patient_code', 'like', "%{$search}%");
                        })
                            ->orWhere('cancer_remarks', 'like', "%{$search}%");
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
                    $photos = $report->cancers
                        ->flatMap(function ($cancer) {
                            return $this->normalizeCancerArray(
                                $cancer->xray_photo
                            );
                        })
                        ->filter()
                        ->unique()
                        ->values()
                        ->all();

                    if (empty($photos)) {
                        return '<span class="cancer-muted">No images</span>';
                    }

                    $html = '<div class="cancer-photo-list">';

                    foreach (array_slice($photos, 0, 4) as $index => $photo) {
                        $url = asset(ltrim($photo, '/'));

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
                    $descriptions = $report->cancers
                        ->pluck('xray_description')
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
                    $remarks = $this->cleanCancerText(
                        $report->cancer_remarks ?? ''
                    );

                    return $this->cancerPreviewHtml(
                        $remarks,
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
                           title="Edit report">
                            Edit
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
        $validated = $request->validate([
            'patient_id' => [
                'required',
                'exists:patients,id',
            ],

            'total_cancer' => [
                'required',
                'integer',
                'min:1',
                'max:50',
            ],

            'cancer_remarks' => [
                'nullable',
                'string',
            ],

            'cancers' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'cancers.*.cancer_date' => [
                'required',
                'date',
            ],

            'cancers.*.xray_photo' => [
                'nullable',
                'array',
            ],

            'cancers.*.xray_photo.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:12288',
            ],

            'cancers.*.xray_description' => [
                'nullable',
                'string',
            ],
        ]);

        // Ensure the number of submitted records matches total_cancer.
        if (count($validated['cancers']) !== (int) $validated['total_cancer']) {
            return back()
                ->withInput()
                ->withErrors([
                    'total_cancer' => 'The total cancer count must match the submitted cancer records.',
                ]);
        }

        DB::beginTransaction();

        $uploadedPhotos = [];

        try {
            $patient = Patient::findOrFail($validated['patient_id']);

            /*
        |--------------------------------------------------------------------------
        | Create Parent Cancer Report
        |--------------------------------------------------------------------------
        */

            $report = PatientCancerPhoto::create([
                'patient_id' => $patient->id,
                'total_cancer' => $validated['total_cancer'],
                'cancer_remarks' => $validated['cancer_remarks'] ?? null,
            ]);

            /*
        |--------------------------------------------------------------------------
        | Create Individual Cancer Records
        |--------------------------------------------------------------------------
        */

            foreach ($validated['cancers'] as $index => $cancerData) {

                $photos = $this->uploadCancerImages(
                    $request->file("cancers.{$index}.xray_photo", []),
                    $patient,
                    $index + 1,
                    $uploadedPhotos
                );

                $report->cancers()->create([
                    'cancer_date' => $cancerData['cancer_date'],
                    'xray_photo' => $photos,
                    'xray_description' => $cancerData['xray_description'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('patient-cancer-photos.index')
                ->with('success', 'Cancer report created successfully.');
        } catch (Throwable $e) {

            DB::rollBack();

            // Remove newly uploaded images if saving fails.
            $this->removeCancerFiles($uploadedPhotos);

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to create the cancer report. Please try again.');
        }
    }
    /**
     * Display the specified resource.
     */

    public function show(PatientCancerPhoto $patientCancerPhoto)
    {
        $patientCancerPhoto->load([
            'patient.documents',
            'cancers',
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
    | Normalize Individual Cancer Records
    |--------------------------------------------------------------------------
    */

        $patientCancerPhoto->cancers->each(function ($cancer) {

            $photos = $cancer->xray_photo;

            if (is_string($photos)) {
                $decoded = json_decode($photos, true);

                $cancer->xray_photo = is_array($decoded)
                    ? $decoded
                    : [];
            } elseif (!is_array($photos)) {
                $cancer->xray_photo = [];
            }

            $cancer->xray_description = is_string($cancer->xray_description)
                ? $cancer->xray_description
                : '';
        });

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

        $oldPhotos = is_array($patientCancerPhoto->xray_photo)
            ? $patientCancerPhoto->xray_photo
            : [];

        $photoLastUpdated = [];

        foreach ($oldPhotos as $photo) {
            $filePath = public_path($photo);
            $photoLastUpdated[$photo] = File::exists($filePath)
                ? Carbon::createFromTimestamp(File::lastModified($filePath))
                : null;
        }

        return view(
            'backend.patient_management.patient_cancer.edit',
            compact(
                'patientCancerPhoto',
                'patients',
                'oldPhotos',
                'photoLastUpdated'
            )
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, PatientCancerPhoto $patientCancerPhoto)
    {
        $validated = $request->validate([
            'patient_id' => [
                'required',
                'exists:patients,id',
                Rule::in([$patientCancerPhoto->patient_id]),
            ],

            'total_cancer' => [
                'required',
                'integer',
                'min:1',
                'max:50',
            ],

            'cancer_remarks' => [
                'nullable',
                'string',
            ],

            'cancers' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'cancers.*.id' => [
                'nullable',
                'integer',
            ],

            'cancers.*.cancer_date' => [
                'required',
                'date',
            ],

            'cancers.*.xray_photo' => [
                'nullable',
                'array',
            ],

            'cancers.*.xray_photo.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:12288',
            ],

            'cancers.*.xray_description' => [
                'nullable',
                'string',
            ],

            'cancers.*.delete_images' => [
                'nullable',
                'array',
            ],

            'cancers.*.delete_images.*' => [
                'nullable',
                'string',
            ],
        ]);

        if (count($validated['cancers']) !== (int) $validated['total_cancer']) {
            return back()
                ->withInput()
                ->withErrors([
                    'total_cancer' => 'The total cancer count must match the submitted cancer records.',
                ]);
        }

        DB::beginTransaction();

        $newUploadedPhotos = [];
        $oldPhotosToDelete = [];

        try {
            $patient = $patientCancerPhoto->patient;

            if (!$patient) {
                throw new \RuntimeException('The patient associated with this report was not found.');
            }

            $patientCancerPhoto->load('cancers');

            $processedIds = [];

            /*
        |--------------------------------------------------------------------------
        | Update Parent Report
        |--------------------------------------------------------------------------
        */

            $patientCancerPhoto->update([
                'total_cancer' => $validated['total_cancer'],
                'cancer_remarks' => $validated['cancer_remarks'] ?? null,
            ]);

            /*
        |--------------------------------------------------------------------------
        | Update / Create Individual Cancer Records
        |--------------------------------------------------------------------------
        */

            foreach ($validated['cancers'] as $index => $cancerData) {

                /*
             * Find Existing Child Record or Create New One
             */

                if (!empty($cancerData['id'])) {

                    $cancer = $patientCancerPhoto->cancers()
                        ->whereKey($cancerData['id'])
                        ->firstOrFail();
                } else {

                    $cancer = new PatientCancer();

                    $cancer->patient_cancer_photo_id = $patientCancerPhoto->id;
                }

                /*
             * Existing Images
             */

                $photos = is_array($cancer->xray_photo)
                    ? $cancer->xray_photo
                    : [];

                /*
             * Delete Selected Images
             */

                $deleteImages = $cancerData['delete_images'] ?? [];

                foreach ($deleteImages as $deleteImage) {

                    if (!in_array($deleteImage, $photos, true)) {
                        continue;
                    }

                    $oldPhotosToDelete[] = $deleteImage;

                    $photos = array_values(array_filter(
                        $photos,
                        fn($photo) => $photo !== $deleteImage
                    ));
                }

                /*
             * Upload New Images
             */

                $newPhotos = $this->uploadCancerImages(
                    $request->file("cancers.{$index}.xray_photo", []),
                    $patient,
                    $index + 1,
                    $newUploadedPhotos
                );

                $photos = array_merge($photos, $newPhotos);

                /*
             * Save Individual Cancer
             */

                $cancer->fill([
                    'cancer_date' => $cancerData['cancer_date'],
                    'xray_photo' => array_values($photos),
                    'xray_description' => $cancerData['xray_description'] ?? null,
                ]);

                $cancer->save();

                $processedIds[] = $cancer->id;
            }

            /*
        |--------------------------------------------------------------------------
        | Remove Cancer Records No Longer Included in the Form
        |--------------------------------------------------------------------------
        */

            $existingCancers = $patientCancerPhoto->cancers()->get();

            foreach ($existingCancers as $existingCancer) {

                if (in_array($existingCancer->id, $processedIds)) {
                    continue;
                }

                $existingPhotos = is_array($existingCancer->xray_photo)
                    ? $existingCancer->xray_photo
                    : [];

                $oldPhotosToDelete = array_merge(
                    $oldPhotosToDelete,
                    $existingPhotos
                );

                $existingCancer->delete();
            }

            DB::commit();

            /*
         * Delete old physical files only after successful commit.
         */
            $this->removeCancerFiles($oldPhotosToDelete);

            return redirect()
                ->route('patient-cancer-photos.index')
                ->with('success', 'Cancer report updated successfully.');
        } catch (Throwable $e) {

            DB::rollBack();

            // Remove newly uploaded images if the update fails.
            $this->removeCancerFiles($newUploadedPhotos);

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to update the cancer report. Please try again.');
        }
    }

    private function uploadCancerImages(
        array $images,
        Patient $patient,
        int $cancerNumber,
        array &$uploadedPhotos
    ): array {
        $photos = [];

        if (empty($images)) {
            return $photos;
        }

        $patientFolder = Str::slug($patient->patient_name)
            . '-' . $patient->id;

        $relativeFolder = "uploads/patients/{$patientFolder}/cancer_photos";

        $uploadPath = public_path($relativeFolder);

        File::ensureDirectoryExists($uploadPath);

        foreach ($images as $imageFile) {

            if (!$imageFile || !$imageFile->isValid()) {
                continue;
            }

            $filename = 'cancer_' .
                $cancerNumber . '_' .
                Str::random(12) .
                '.webp';

            $savePath = $uploadPath . DIRECTORY_SEPARATOR . $filename;

            Image::load($imageFile->getRealPath())
                ->width(1800)
                ->format('webp')
                ->quality(75)
                ->save($savePath);

            $relativePath = $relativeFolder . '/' . $filename;

            $photos[] = $relativePath;

            $uploadedPhotos[] = $relativePath;
        }

        return $photos;
    }

    private function removeCancerFiles(array $photos): void
    {
        foreach (array_unique($photos) as $photo) {

            if (
                !Str::startsWith($photo, 'uploads/patients/') ||
                str_contains($photo, '..')
            ) {
                continue;
            }

            $fullPath = public_path($photo);

            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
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
