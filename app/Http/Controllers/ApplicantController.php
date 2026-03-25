<?php

namespace App\Http\Controllers;

use App\Exports\ApplicantExport;
use App\Http\Requests\StoreApplicantRequest;
use App\Http\Requests\UpdateApplicantRequest;
use App\Models\ApplicationStatus;
use App\Models\Position;
use App\Models\Status;
use App\Services\ApplicantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class ApplicantController extends Controller
{
    public function __construct(
        private readonly ApplicantService $service
    ) {}

    public function index(Request $request): View
    {
        $applicants          = $this->service->list($request->all());
        $applicationStatuses = ApplicationStatus::orderBy('id')->get();
        $positions           = Position::with('department')->orderBy('name')->get();
        $statuses            = Status::orderBy('name')->get();

        return view('applicants.index', compact('applicants', 'applicationStatuses', 'positions', 'statuses'));
    }

    public function store(StoreApplicantRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data = $this->handleFileUpload($request, $data);

            $applicant = $this->service->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Applicant added successfully.',
                'data'    => $applicant->load(['position.department', 'applicationStatus']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        $applicant = $this->service->find($id)->load([
            'position.department', 'applicationStatus',
            'initialScreeningStatus', 'initialExamStatus',
            'technicalAssessmentStatus', 'finalInterviewStatus',
        ]);

        // Append public URL for the resume if exists
        if ($applicant->resume_file_path) {
            $applicant->resume_url = asset('storage/' . $applicant->resume_file_path);
        }

        return response()->json($applicant);
    }

    public function update(UpdateApplicantRequest $request, int $id): JsonResponse
    {
        try {
            $data = $request->validated();
            $data = $this->handleFileUpload($request, $data, $id);

            $applicant = $this->service->update($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Applicant updated successfully.',
                'data'    => $applicant,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            // Delete resume file if exists
            $applicant = $this->service->find($id);
            if ($applicant->resume_file_path) {
                Storage::disk('public')->delete($applicant->resume_file_path);
            }

            $this->service->delete($id);

            return response()->json(['success' => true, 'message' => 'Applicant deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request): mixed
    {
        return Excel::download(new ApplicantExport($request->all()), 'applicants_' . now()->format('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request): mixed
    {
        $applicants = $this->service->list($request->all(), 9999);
        $pdf = PDF::loadView('exports.applicants-pdf', compact('applicants'), [], [
            'orientation' => 'L', // Landscape — more columns now
            'format'      => 'A3',
        ]);

        return $pdf->stream('applicants_' . now()->format('Ymd') . '.pdf');
    }

    // ── Private Helpers ─────────────────────────────────────────────────────

    /**
     * Handle resume file upload. Deletes the old file on update if a new one is provided.
     */
    private function handleFileUpload(Request $request, array $data, ?int $existingId = null): array
    {
        unset($data['resume_file']); // remove UploadedFile object from data array

        if ($request->hasFile('resume_file')) {
            // Delete old file on update
            if ($existingId) {
                $existing = $this->service->find($existingId);
                if ($existing->resume_file_path) {
                    Storage::disk('public')->delete($existing->resume_file_path);
                }
            }

            $file = $request->file('resume_file');
            $path = $file->store('resumes', 'public');

            $data['resume_file_name'] = $file->getClientOriginalName();
            $data['resume_file_path'] = $path;
        }

        return $data;
    }
}
