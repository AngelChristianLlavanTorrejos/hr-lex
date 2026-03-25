<?php

namespace App\Http\Controllers;

use App\Exports\PreEmploymentExport;
use App\Http\Requests\UpdatePreEmploymentRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Services\PreEmploymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class PreEmploymentController extends Controller
{
    public function __construct(
        private readonly PreEmploymentService $service
    ) {}

    /**
     * List employees (one row per employee) who have training requirements.
     */
    public function index(Request $request): View
    {
        $employees   = $this->service->listEmployees($request->all());
        $positions   = Position::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('pre-employment.index', compact('employees', 'positions', 'departments'));
    }

    /**
     * View all requirements for a specific employee (read-only).
     */
    public function show(int $employeeId): View
    {
        $employee     = Employee::with(['position.department'])->findOrFail($employeeId);
        $requirements = $this->service->getRequirementsForEmployee($employeeId);

        return view('pre-employment.show', compact('employee', 'requirements'));
    }

    /**
     * Edit all requirements for a specific employee.
     */
    public function edit(int $employeeId): View
    {
        $employee     = Employee::with(['position.department'])->findOrFail($employeeId);
        $requirements = $this->service->getRequirementsForEmployee($employeeId);

        return view('pre-employment.edit', compact('employee', 'requirements'));
    }

    /**
     * Update a single requirement record (AJAX — supports file upload via FormData).
     */
    public function update(UpdatePreEmploymentRequest $request, int $id): JsonResponse
    {
        try {
            $data = $request->validated();
            $data = $this->handleFileUpload($request, $data, $id);

            $record = $this->service->update($id, $data);

            // Append public URL if attachment exists
            $attachmentUrl = $record->attachment_file_path
                ? asset('storage/' . $record->attachment_file_path)
                : null;

            return response()->json([
                'success'        => true,
                'message'        => 'Requirement updated successfully.',
                'attachment_url' => $attachmentUrl,
                'attachment_name'=> $record->attachment_file_name,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request): mixed
    {
        return Excel::download(
            new PreEmploymentExport($request->all()),
            'pre_employment_' . now()->format('Ymd') . '.xlsx'
        );
    }

    public function exportPdf(Request $request): mixed
    {
        $requirements = $this->service->list($request->all(), 9999);
        $pdf = PDF::loadView('exports.pre-employment-pdf', compact('requirements'));

        return $pdf->stream('pre_employment_' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Export requirements for a single employee as Excel.
     */
    public function exportEmployee(int $employeeId): mixed
    {
        $employee = Employee::with(['position.department'])->findOrFail($employeeId);
        $filename = 'pre_employment_' . str_replace(' ', '_', strtolower($employee->full_name)) . '_' . now()->format('Ymd') . '.xlsx';

        return Excel::download(
            new PreEmploymentExport([], $employeeId),
            $filename
        );
    }

    /**
     * Export requirements for a single employee as PDF.
     */
    public function exportEmployeePdf(int $employeeId): mixed
    {
        $employee     = Employee::with(['position.department'])->findOrFail($employeeId);
        $requirements = $this->service->getRequirementsForEmployee($employeeId);
        $filename     = 'pre_employment_' . str_replace(' ', '_', strtolower($employee->full_name)) . '_' . now()->format('Ymd') . '.pdf';

        $pdf = PDF::loadView('exports.pre-employment-employee-pdf', compact('employee', 'requirements'));

        return $pdf->stream($filename);
    }

    // ── Private Helpers ─────────────────────────────────────────────────────

    /**
     * Handle attachment file upload. Deletes the old file if a new one is provided.
     */
    private function handleFileUpload(Request $request, array $data, int $id): array
    {
        unset($data['attachment_file']); // remove UploadedFile object

        if ($request->hasFile('attachment_file')) {
            // Delete old file if it exists
            $existing = $this->service->find($id);
            if ($existing->attachment_file_path) {
                Storage::disk('public')->delete($existing->attachment_file_path);
            }

            $file = $request->file('attachment_file');
            $path = $file->store('pre-employment', 'public');

            $data['attachment_file_name'] = $file->getClientOriginalName();
            $data['attachment_file_path'] = $path;
        }

        return $data;
    }
}
