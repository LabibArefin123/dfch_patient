<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemProblem;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Notifications\SystemProblemNotification;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;

class SystemProblemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = SystemProblem::latest();

            return DataTables::of($data)
                ->addIndexColumn()

                // Status with badge
                ->editColumn('status', function ($row) {
                    $badge = match ($row->status) {
                        'low' => 'success',
                        'medium' => 'primary',
                        'high' => 'warning',
                        'critical' => 'danger',
                        default => 'secondary',
                    };
                    return '<span class="badge bg-' . $badge . '">' . ucfirst($row->status) . '</span>';
                })

                ->editColumn('status_email', function ($row) {
                    return $row->status_email ?
                        '<span class="badge bg-info">' . $row->status_email . '</span>' :
                        '<span class="text-muted">Not Notified</span>';
                })
                ->editColumn('remarks', function ($row) {
                    return $row->remarks ? e($row->remarks) : 'N/A';
                })
                ->addColumn('notify', function ($row) {

                    if ($row->status_email === 'Sent') {

                        $time = $row->updated_at
                            ? $row->updated_at->format('d M Y, h:i A')
                            : 'N/A';

                        return '<span class="badge bg-success"
                    data-bs-toggle="tooltip"
                    title="Sent at: ' . $time . '">
                    Already Sent
                </span>';
                    }

                    return '<button class="btn btn-sm btn-success notify-btn"
                data-id="' . $row->id . '">
                <i class="fas fa-paper-plane"></i> Notify
            </button>';
                })
                // Attachments column (images & PDFs)
                ->editColumn('problem_file', function ($row) {
                    $attachments = [];

                    if ($row->problem_file) {
                        $attachments[] = ['name' => $row->problem_file, 'type' => pathinfo($row->problem_file, PATHINFO_EXTENSION)];
                    }
                    if (!empty($row->multiple_images) && is_array($row->multiple_images)) {
                        foreach ($row->multiple_images as $img) {
                            if ($img) $attachments[] = ['name' => $img, 'type' => pathinfo($img, PATHINFO_EXTENSION)];
                        }
                    }
                    if (!empty($row->multiple_pdfs) && is_array($row->multiple_pdfs)) {
                        foreach ($row->multiple_pdfs as $pdf) {
                            if ($pdf) $attachments[] = ['name' => $pdf, 'type' => pathinfo($pdf, PATHINFO_EXTENSION)];
                        }
                    }

                    $html = '';
                    foreach ($attachments as $file) {
                        $ext = strtolower($file['type']);
                        $name = $file['name'];

                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                            $filePath = asset('uploads/problem/images/' . $name);
                            $html .= '<a href="' . $filePath . '" target="_blank"><img src="' . $filePath . '" style="max-height:40px;margin:2px;" class="img-thumbnail"></a>';
                        } elseif ($ext === 'pdf') {
                            $filePath = asset('uploads/problem/files/' . $name);
                            $html .= '<a href="' . $filePath . '" target="_blank" class="btn btn-sm btn-outline-info me-1"><i class="fas fa-file-pdf"></i></a>';
                        } else {
                            $filePath = asset('uploads/problem/files/' . $name);
                            $html .= '<a href="' . $filePath . '" target="_blank" class="btn btn-sm btn-outline-secondary me-1"><i class="fas fa-file"></i></a>';
                        }
                    }
                    return $html ?: '<span class="text-muted">No attachments</span>';
                })

                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y, h:i A');
                })

                ->addColumn('action', function ($row) {
                    return '
                    <div class="system-problem-actions">
                        <a href="' . route('system_problems.show', $row->id) . '"
                            class="btn btn-sm btn-primary"
                            title="View Problem">
                            <i class="fas fa-eye"></i>
                            <span>View</span>
                        </a>

                        <a href="' . route('system_problems.edit', $row->id) . '"
                            class="btn btn-sm btn-warning"
                            title="Edit Problem">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </a>
                    </div>
                ';
                })

                ->rawColumns(['status', 'status_email', 'problem_file', 'notify', 'action'])
                ->make(true);
        }

        return view('backend.setting_management.system_problem.index');
    }

    public function notify($id)
    {
        $problem = SystemProblem::findOrFail($id);

        // Always send to your email
        Notification::route('mail', 'mdlabibarefin@gmail.com')
            ->notify(new SystemProblemNotification($problem));

        // Optional: update status_email column
        $problem->update([
            'status_email' => 'Sent'
        ]);

        return response()->json(['success' => true]);
    }

    public function saveRemarks(Request $request, $id)
    {
        $problem = SystemProblem::findOrFail($id);

        // Generate remarks
        if ($request->type === 'solved') {
            $remarks = '✅ This issue has been resolved successfully.';

            // Optional: auto update status
            $problem->status = 'low';
        } else {
            $remarks = $request->custom;
        }

        $problem->remarks = $remarks;
        $problem->save();

        return response()->json(['success' => true]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SystemProblem $systemProblem)
    {
        // Priority styling
        $priority = strtolower($systemProblem->status ?? 'low');

        $priorityClasses = [
            'low' => 'priority-low',
            'medium' => 'priority-medium',
            'high' => 'priority-high',
            'critical' => 'priority-critical',
        ];

        $priorityClass = $priorityClasses[$priority] ?? 'priority-default';

        // Decode multiple images
        $images = $systemProblem->multiple_images ?? [];

        if (is_string($images)) {
            $images = json_decode($images, true) ?: [];
        }

        $images = is_array($images) ? $images : [];

        // Decode multiple PDFs
        $pdfs = $systemProblem->multiple_pdfs ?? [];

        if (is_string($pdfs)) {
            $pdfs = json_decode($pdfs, true) ?: [];
        }

        $pdfs = is_array($pdfs) ? $pdfs : [];

        // Primary file information
        $singleFile = $systemProblem->problem_file;

        $singleExtension = $singleFile
            ? strtolower(pathinfo($singleFile, PATHINFO_EXTENSION))
            : '';

        $singleIsImage = in_array(
            $singleExtension,
            ['jpg', 'jpeg', 'png', 'gif', 'webp']
        );

        $singleIsPdf = $singleExtension === 'pdf';

        return view(
            'backend.setting_management.system_problem.show',
            compact(
                'systemProblem',
                'priority',
                'priorityClass',
                'images',
                'pdfs',
                'singleFile',
                'singleExtension',
                'singleIsImage',
                'singleIsPdf'
            )
        );
    }


    /**
     * Show the form for editing the specified resource.
     */

    public function edit(SystemProblem $system_problem)
    {
        // Decode multiple images
        $images = $system_problem->multiple_images ?? [];

        if (is_string($images)) {
            $images = json_decode($images, true) ?: [];
        }

        $images = is_array($images) ? $images : [];

        // Decode multiple PDFs
        $pdfs = $system_problem->multiple_pdfs ?? [];

        if (is_string($pdfs)) {
            $pdfs = json_decode($pdfs, true) ?: [];
        }

        $pdfs = is_array($pdfs) ? $pdfs : [];

        // Primary file information
        $primaryExtension = strtolower(
            pathinfo($system_problem->problem_file ?? '', PATHINFO_EXTENSION)
        );

        $primaryIsImage = in_array(
            $primaryExtension,
            ['jpg', 'jpeg', 'png', 'webp', 'gif']
        );

        $primaryPath = $system_problem->problem_file
            ? asset(
                ($primaryIsImage ? 'uploads/problem/images/' : 'uploads/problem/files/') .
                    $system_problem->problem_file
            )
            : null;

        return view(
            'backend.setting_management.system_problem.edit',
            compact(
                'system_problem',
                'images',
                'pdfs',
                'primaryExtension',
                'primaryIsImage',
                'primaryPath'
            )
        );
    }

    public function update(Request $request, SystemProblem $system_problem)
    {
        $validated = $request->validate([
            'problem_title' => ['required', 'string', 'max:255'],
            'problem_description' => ['required', 'string'],
            'status' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'remarks' => ['nullable', 'string', 'max:5000'],

            'problem_file' => [
                'nullable',
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,txt,zip',
            ],

            'multiple_images' => ['nullable', 'array', 'max:10'],
            'multiple_images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:5120',
            ],

            'multiple_pdfs' => ['nullable', 'array', 'max:10'],
            'multiple_pdfs.*' => [
                'file',
                'mimes:pdf',
                'max:10240',
            ],

            'remove_problem_file' => ['nullable', 'boolean'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['string'],
            'remove_pdfs' => ['nullable', 'array'],
            'remove_pdfs.*' => ['string'],
        ]);

        $imageDirectory = public_path('uploads/problem/images');
        $fileDirectory = public_path('uploads/problem/files');

        File::ensureDirectoryExists($imageDirectory);
        File::ensureDirectoryExists($fileDirectory);

        // Normalize attachment values in case the model returns JSON strings.
        $images = $system_problem->multiple_images;

        if (is_string($images)) {
            $images = json_decode($images, true) ?: [];
        }

        $images = is_array($images) ? $images : [];

        $pdfs = $system_problem->multiple_pdfs;

        if (is_string($pdfs)) {
            $pdfs = json_decode($pdfs, true) ?: [];
        }

        $pdfs = is_array($pdfs) ? $pdfs : [];

        $removedImages = $request->input('remove_images', []);
        $removedPdfs = $request->input('remove_pdfs', []);

        // Remove selected existing images.
        $imagesToDelete = array_intersect($images, $removedImages);

        $images = array_values(array_diff($images, $removedImages));

        foreach ($imagesToDelete as $filename) {
            $path = $imageDirectory . '/' . basename($filename);

            if (File::exists($path)) {
                File::delete($path);
            }
        }

        // Remove selected existing PDFs.
        $pdfsToDelete = array_intersect($pdfs, $removedPdfs);

        $pdfs = array_values(array_diff($pdfs, $removedPdfs));

        foreach ($pdfsToDelete as $filename) {
            $path = $fileDirectory . '/' . basename($filename);

            if (File::exists($path)) {
                File::delete($path);
            }
        }

        // Replace or remove the primary attachment.
        $problemFile = $system_problem->problem_file;

        if ($request->boolean('remove_problem_file') && $problemFile) {
            $oldPath = $this->getSystemProblemFilePath($problemFile);

            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $problemFile = null;
        }

        if ($request->hasFile('problem_file')) {
            if ($problemFile) {
                $oldPath = $this->getSystemProblemFilePath($problemFile);

                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $uploadedFile = $request->file('problem_file');
            $extension = strtolower($uploadedFile->getClientOriginalExtension());

            $directory = in_array($extension, [
                'jpg',
                'jpeg',
                'png',
                'webp',
                'gif'
            ]) ? $imageDirectory : $fileDirectory;

            $problemFile = Str::uuid() . '.' . $extension;

            $uploadedFile->move($directory, $problemFile);
        }

        // Add newly uploaded images.
        if ($request->hasFile('multiple_images')) {
            foreach ($request->file('multiple_images') as $image) {
                $filename = Str::uuid() . '.' .
                    strtolower($image->getClientOriginalExtension());

                $image->move($imageDirectory, $filename);

                $images[] = $filename;
            }
        }

        // Add newly uploaded PDFs.
        if ($request->hasFile('multiple_pdfs')) {
            foreach ($request->file('multiple_pdfs') as $pdf) {
                $filename = Str::uuid() . '.' .
                    strtolower($pdf->getClientOriginalExtension());

                $pdf->move($fileDirectory, $filename);

                $pdfs[] = $filename;
            }
        }

        DB::transaction(function () use (
            $system_problem,
            $validated,
            $problemFile,
            $images,
            $pdfs
        ) {
            $system_problem->update([
                'problem_title' => $validated['problem_title'],
                'problem_description' => $validated['problem_description'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
                'problem_file' => $problemFile,
                'multiple_images' => array_values($images),
                'multiple_pdfs' => array_values($pdfs),
            ]);
        });

        return redirect()
            ->route('system_problems.show', $system_problem->id)
            ->with('success', 'System problem updated successfully.');
    }

    /**
     * Resolve an existing attachment to its correct public directory.
     */
    private function getSystemProblemFilePath($filename)
    {
        $filename = basename($filename);

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        $directory = in_array($extension, $imageExtensions)
            ? 'uploads/problem/images'
            : 'uploads/problem/files';

        return public_path($directory . '/' . $filename);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
