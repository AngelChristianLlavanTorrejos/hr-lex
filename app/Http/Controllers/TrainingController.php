<?php

namespace App\Http\Controllers;

use App\Exports\TrainingExport;
use App\Http\Requests\StoreTrainingRequest;
use App\Http\Requests\UpdateTrainingRequest;
use App\Models\Employee;
use App\Models\Status;
use App\Services\TrainingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class TrainingController extends Controller
{
    public function __construct(
        private readonly TrainingService $service
    ) {}

    public function index(Request $request): View
    {
        $trainings = $this->service->list($request->all());
        $statuses  = Status::orderBy('name')->get();
        $employees = Employee::orderBy('last_name')->get();

        return view('training.index', compact('trainings', 'statuses', 'employees'));
    }

    public function store(StoreTrainingRequest $request): JsonResponse
    {
        try {
            $training = $this->service->create($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Training record created.',
                'data'    => $training->load(['employee.position', 'trainingStatus']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->service->find($id));
    }

    public function update(UpdateTrainingRequest $request, int $id): JsonResponse
    {
        try {
            $training = $this->service->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Training record updated.',
                'data'    => $training,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json(['success' => true, 'message' => 'Training record deleted.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request): mixed
    {
        return Excel::download(new TrainingExport($request->all()), 'training_' . now()->format('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request): mixed
    {
        $trainings = $this->service->list($request->all(), 9999);
        $pdf = PDF::loadView('exports.training-pdf', compact('trainings'));

        return $pdf->stream('training_' . now()->format('Ymd') . '.pdf');
    }
}
