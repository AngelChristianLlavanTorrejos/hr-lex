<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeExport;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\Position;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class EmployeeMasterlistController extends Controller
{
    public function __construct(
        private readonly EmployeeService $service
    ) {}

    public function index(Request $request): View
    {
        $employees        = $this->service->list($request->all());
        $employmentStatuses = EmploymentStatus::orderBy('name')->get();
        $departments      = Department::orderBy('name')->get();
        $positions        = Position::with('department')->orderBy('name')->get();

        return view('employees.index', compact('employees', 'employmentStatuses', 'departments', 'positions'));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->service->find($id)->load(['position.department', 'employmentStatus', 'probationaryInformation']));
    }

    public function update(UpdateEmployeeRequest $request, int $id): JsonResponse
    {
        try {
            $employee = $this->service->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Employee record updated.',
                'data'    => $employee,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request): mixed
    {
        return Excel::download(new EmployeeExport($request->all()), 'employees_' . now()->format('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request): mixed
    {
        $employees = $this->service->list($request->all(), 9999);
        $pdf = PDF::loadView('exports.employees-pdf', compact('employees'));

        return $pdf->stream('employees_' . now()->format('Ymd') . '.pdf');
    }
}
