<?php

namespace App\Http\Controllers;

use App\Exports\ProbationaryExport;
use App\Http\Requests\UpdateProbationaryRequest;
use App\Services\ProbationaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class ProbationaryController extends Controller
{
    public function __construct(
        private readonly ProbationaryService $service
    ) {}

    public function index(Request $request): View
    {
        $records = $this->service->list($request->all());

        return view('probationary.index', compact('records'));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->service->find($id)->load(['employee.position.department']));
    }

    public function update(UpdateProbationaryRequest $request, int $id): JsonResponse
    {
        try {
            $record = $this->service->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Probationary record updated.',
                'data'    => $record,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request): mixed
    {
        return Excel::download(new ProbationaryExport($request->all()), 'probationary_' . now()->format('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request): mixed
    {
        $records = $this->service->list($request->all(), 9999);
        $pdf = PDF::loadView('exports.probationary-pdf', compact('records'));

        return $pdf->stream('probationary_' . now()->format('Ymd') . '.pdf');
    }
}
