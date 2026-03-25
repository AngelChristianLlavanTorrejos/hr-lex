<?php

namespace App\Services;

use App\Models\ApplicationStatus;
use App\Models\Requirement;
use App\Repositories\ApplicantRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ApplicantService
{
    public function __construct(
        private readonly ApplicantRepository $repository
    ) {}

    public function list(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function create(array $data): mixed
    {
        return DB::transaction(function () use ($data) {
            $employee = $this->repository->create($data);
            $this->handleHiredTrigger($employee, null, $data['application_status_id'] ?? null);
            return $employee;
        });
    }

    public function update(int $id, array $data): mixed
    {
        return DB::transaction(function () use ($id, $data) {
            $old = $this->repository->find($id);
            $oldStatusId = $old->application_status_id;

            $employee = $this->repository->update($id, $data);
            $this->handleHiredTrigger($employee, $oldStatusId, $data['application_status_id'] ?? null);

            return $employee;
        });
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function find(int $id): mixed
    {
        return $this->repository->find($id);
    }

    public function getApplicationStatusCounts(): array
    {
        return $this->repository->getApplicationStatusCounts();
    }

    public function getMonthlyHires(int $year): array
    {
        $data = $this->repository->getMonthlyHires($year);
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[$i] = $data[$i] ?? 0;
        }
        return $months;
    }

    public function getSourceBreakdown(int $year): array
    {
        return $this->repository->getSourceBreakdown($year);
    }

    /**
     * When application_status changes to "Hired", auto-generate probationary + training requirements.
     */
    private function handleHiredTrigger(mixed $employee, ?int $oldStatusId, ?int $newStatusId): void
    {
        if (! $newStatusId) {
            return;
        }

        $hiredStatus = ApplicationStatus::where('name', 'Hired')->first();

        if (! $hiredStatus || $newStatusId != $hiredStatus->id) {
            return;
        }

        // Already hired before? Skip.
        if ($oldStatusId == $hiredStatus->id) {
            return;
        }

        // Create ProbationaryInformation if not exists
        if (! $employee->probationaryInformation) {
            $employee->probationaryInformation()->create([
                'hired_date' => now()->toDateString(),
            ]);
        }

        // Create training requirements for all requirements
        $existingReqIds = $employee->trainingRequirements()->pluck('requirement_id')->toArray();
        $requirements   = Requirement::all();

        foreach ($requirements as $requirement) {
            if (! in_array($requirement->id, $existingReqIds)) {
                $employee->trainingRequirements()->create([
                    'requirement_id' => $requirement->id,
                    'is_submitted'   => false,
                ]);
            }
        }
    }
}
