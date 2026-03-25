<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterfileRequest;
use App\Models\Department;
use App\Services\MasterfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterfileController extends Controller
{
    public function __construct(
        private readonly MasterfileService $service
    ) {}

    // =================== DEPARTMENTS ===================
    public function departments(Request $request): View
    {
        $departments = $this->service->getDepartments($request->all());

        return view('masterfile.departments', compact('departments'));
    }

    public function storeDepartment(StoreMasterfileRequest $request): JsonResponse
    {
        $dept = $this->service->createDepartment($request->validated());

        return response()->json(['success' => true, 'message' => 'Department created.', 'data' => $dept]);
    }

    public function updateDepartment(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $dept = $this->service->updateDepartment($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Department updated.', 'data' => $dept]);
    }

    public function destroyDepartment(int $id): JsonResponse
    {
        $this->service->deleteDepartment($id);

        return response()->json(['success' => true, 'message' => 'Department deleted.']);
    }

    // =================== POSITIONS ===================
    public function positions(Request $request): View
    {
        $positions   = $this->service->getPositions($request->all());
        $departments = Department::orderBy('name')->get();

        return view('masterfile.positions', compact('positions', 'departments'));
    }

    public function storePosition(StoreMasterfileRequest $request): JsonResponse
    {
        $pos = $this->service->createPosition($request->validated());
        $pos->load('department');

        return response()->json(['success' => true, 'message' => 'Position created.', 'data' => $pos]);
    }

    public function updatePosition(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $pos = $this->service->updatePosition($id, $request->validated());
        $pos->load('department');

        return response()->json(['success' => true, 'message' => 'Position updated.', 'data' => $pos]);
    }

    public function destroyPosition(int $id): JsonResponse
    {
        $this->service->deletePosition($id);

        return response()->json(['success' => true, 'message' => 'Position deleted.']);
    }

    // =================== STATUSES ===================
    public function statuses(Request $request): View
    {
        $statuses = $this->service->getStatuses($request->all());

        return view('masterfile.statuses', compact('statuses'));
    }

    public function storeStatus(StoreMasterfileRequest $request): JsonResponse
    {
        $s = $this->service->createStatus($request->validated());

        return response()->json(['success' => true, 'message' => 'Status created.', 'data' => $s]);
    }

    public function updateStatus(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $s = $this->service->updateStatus($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Status updated.', 'data' => $s]);
    }

    public function destroyStatus(int $id): JsonResponse
    {
        $this->service->deleteStatus($id);

        return response()->json(['success' => true, 'message' => 'Status deleted.']);
    }

    // =================== APPLICATION STATUSES ===================
    public function applicationStatuses(Request $request): View
    {
        $applicationStatuses = $this->service->getApplicationStatuses($request->all());

        return view('masterfile.application-statuses', compact('applicationStatuses'));
    }

    public function storeApplicationStatus(StoreMasterfileRequest $request): JsonResponse
    {
        $s = $this->service->createApplicationStatus($request->validated());

        return response()->json(['success' => true, 'message' => 'Application status created.', 'data' => $s]);
    }

    public function updateApplicationStatus(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $s = $this->service->updateApplicationStatus($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Application status updated.', 'data' => $s]);
    }

    public function destroyApplicationStatus(int $id): JsonResponse
    {
        $this->service->deleteApplicationStatus($id);

        return response()->json(['success' => true, 'message' => 'Application status deleted.']);
    }

    // =================== EMPLOYMENT STATUSES ===================
    public function employmentStatuses(Request $request): View
    {
        $employmentStatuses = $this->service->getEmploymentStatuses($request->all());

        return view('masterfile.employment-statuses', compact('employmentStatuses'));
    }

    public function storeEmploymentStatus(StoreMasterfileRequest $request): JsonResponse
    {
        $s = $this->service->createEmploymentStatus($request->validated());

        return response()->json(['success' => true, 'message' => 'Employment status created.', 'data' => $s]);
    }

    public function updateEmploymentStatus(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $s = $this->service->updateEmploymentStatus($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Employment status updated.', 'data' => $s]);
    }

    public function destroyEmploymentStatus(int $id): JsonResponse
    {
        $this->service->deleteEmploymentStatus($id);

        return response()->json(['success' => true, 'message' => 'Employment status deleted.']);
    }

    // =================== ONBOARDING TASKS ===================
    public function onboardingTasks(Request $request): View
    {
        $onboardingTasks = $this->service->getOnboardingTasks($request->all());

        return view('masterfile.onboarding-tasks', compact('onboardingTasks'));
    }

    public function storeOnboardingTask(StoreMasterfileRequest $request): JsonResponse
    {
        $t = $this->service->createOnboardingTask($request->validated());

        return response()->json(['success' => true, 'message' => 'Onboarding task created.', 'data' => $t]);
    }

    public function updateOnboardingTask(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $t = $this->service->updateOnboardingTask($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Onboarding task updated.', 'data' => $t]);
    }

    public function destroyOnboardingTask(int $id): JsonResponse
    {
        $this->service->deleteOnboardingTask($id);

        return response()->json(['success' => true, 'message' => 'Onboarding task deleted.']);
    }

    // =================== ONBOARDING STATUSES ===================
    public function onboardingStatuses(Request $request): View
    {
        $onboardingStatuses = $this->service->getOnboardingStatuses($request->all());

        return view('masterfile.onboarding-statuses', compact('onboardingStatuses'));
    }

    public function storeOnboardingStatus(StoreMasterfileRequest $request): JsonResponse
    {
        $s = $this->service->createOnboardingStatus($request->validated());

        return response()->json(['success' => true, 'message' => 'Onboarding status created.', 'data' => $s]);
    }

    public function updateOnboardingStatus(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $s = $this->service->updateOnboardingStatus($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Onboarding status updated.', 'data' => $s]);
    }

    public function destroyOnboardingStatus(int $id): JsonResponse
    {
        $this->service->deleteOnboardingStatus($id);

        return response()->json(['success' => true, 'message' => 'Onboarding status deleted.']);
    }

    // =================== REQUIREMENTS ===================
    public function requirements(Request $request): View
    {
        $requirements = $this->service->getRequirements($request->all());

        return view('masterfile.requirements', compact('requirements'));
    }

    public function storeRequirement(StoreMasterfileRequest $request): JsonResponse
    {
        $r = $this->service->createRequirement($request->validated());

        return response()->json(['success' => true, 'message' => 'Requirement created.', 'data' => $r]);
    }

    public function updateRequirement(StoreMasterfileRequest $request, int $id): JsonResponse
    {
        $r = $this->service->updateRequirement($id, $request->validated());

        return response()->json(['success' => true, 'message' => 'Requirement updated.', 'data' => $r]);
    }

    public function destroyRequirement(int $id): JsonResponse
    {
        $this->service->deleteRequirement($id);

        return response()->json(['success' => true, 'message' => 'Requirement deleted.']);
    }
}
