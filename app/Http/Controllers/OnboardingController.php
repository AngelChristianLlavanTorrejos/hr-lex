<?php

namespace App\Http\Controllers;

use App\Exports\OnboardingExport;
use App\Http\Requests\UpdateOnboardingRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Services\OnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class OnboardingController extends Controller
{
    public function __construct(
        private readonly OnboardingService $service
    ) {}

    /**
     * List employees (one row per employee) who have onboarding tasks.
     */
    public function index(Request $request): View
    {
        $employees   = $this->service->listEmployees($request->all());
        $positions   = Position::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('onboarding.index', compact('employees', 'positions', 'departments'));
    }

    /**
     * View all onboarding tasks for a specific employee (read-only).
     */
    public function show(int $employeeId): View
    {
        $employee = Employee::with(['position.department'])->findOrFail($employeeId);
        $tasks    = $this->service->getTasksForEmployee($employeeId);

        return view('onboarding.show', compact('employee', 'tasks'));
    }

    /**
     * Edit all onboarding tasks for a specific employee.
     */
    public function edit(int $employeeId): View
    {
        $employee = Employee::with(['position.department'])->findOrFail($employeeId);
        $tasks    = $this->service->getTasksForEmployee($employeeId);

        return view('onboarding.edit', compact('employee', 'tasks'));
    }

    /**
     * Update a single onboarding task record (AJAX — supports file upload via FormData).
     */
    public function update(UpdateOnboardingRequest $request, int $id): JsonResponse
    {
        try {
            $data = $request->validated();
            $data = $this->handleFileUpload($request, $data, $id);

            $record = $this->service->update($id, $data);

            $attachmentUrl = $record->attachment_file_path
                ? asset('storage/' . $record->attachment_file_path)
                : null;

            return response()->json([
                'success'         => true,
                'message'         => 'Task updated successfully.',
                'attachment_url'  => $attachmentUrl,
                'attachment_name' => $record->attachment_file_name,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Export onboarding tasks for a single employee as Excel.
     */
    public function exportEmployee(int $employeeId): mixed
    {
        $employee = Employee::with(['position.department'])->findOrFail($employeeId);
        $filename = 'onboarding_' . str_replace(' ', '_', strtolower($employee->full_name)) . '_' . now()->format('Ymd') . '.xlsx';

        return Excel::download(new OnboardingExport([], $employeeId), $filename);
    }

    /**
     * Export onboarding tasks for a single employee as PDF.
     */
    public function exportEmployeePdf(int $employeeId): mixed
    {
        $employee = Employee::with(['position.department'])->findOrFail($employeeId);
        $tasks    = $this->service->getTasksForEmployee($employeeId);
        $filename = 'onboarding_' . str_replace(' ', '_', strtolower($employee->full_name)) . '_' . now()->format('Ymd') . '.pdf';

        $pdf = PDF::loadView('exports.onboarding-employee-pdf', compact('employee', 'tasks'));

        return $pdf->stream($filename);
    }

    public function export(Request $request): mixed
    {
        return Excel::download(new OnboardingExport($request->all()), 'onboarding_' . now()->format('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request): mixed
    {
        $onboardings = $this->service->list($request->all(), 9999);
        $pdf = PDF::loadView('exports.onboarding-pdf', compact('onboardings'));

        return $pdf->stream('onboarding_' . now()->format('Ymd') . '.pdf');
    }

    // ── Private Helpers ─────────────────────────────────────────────────────

    private function handleFileUpload(Request $request, array $data, int $id): array
    {
        unset($data['attachment_file']);

        if ($request->hasFile('attachment_file')) {
            $existing = $this->service->find($id);
            if ($existing->attachment_file_path) {
                Storage::disk('public')->delete($existing->attachment_file_path);
            }

            $file = $request->file('attachment_file');
            $path = $file->store('onboarding', 'public');

            $data['attachment_file_name'] = $file->getClientOriginalName();
            $data['attachment_file_path'] = $path;
        }

        return $data;
    }
}
