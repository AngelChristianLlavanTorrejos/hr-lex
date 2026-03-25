<?php

namespace App\Services;

use App\Models\OnboardingTask;
use App\Models\Status;
use App\Repositories\TrainingRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TrainingService
{
    public function __construct(
        private readonly TrainingRepository $repository
    ) {}

    public function list(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function create(array $data): mixed
    {
        return DB::transaction(function () use ($data) {
            $record = $this->repository->create($data);
            $this->handlePassedTrigger($record, null, $data['training_status_id'] ?? null);
            return $record;
        });
    }

    public function update(int $id, array $data): mixed
    {
        return DB::transaction(function () use ($id, $data) {
            $old    = $this->repository->find($id);
            $record = $this->repository->update($id, $data);
            $this->handlePassedTrigger($record, $old->training_status_id, $data['training_status_id'] ?? null);
            return $record;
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

    // ── Private Helpers ─────────────────────────────────────────────────────

    /**
     * When training status changes to "Passed", auto-generate onboarding tasks.
     */
    private function handlePassedTrigger(mixed $record, ?int $oldStatusId, ?int $newStatusId): void
    {
        if (! $newStatusId) {
            return;
        }

        $passedStatus = Status::where('name', 'Passed')->first();

        if (! $passedStatus || $newStatusId != $passedStatus->id) {
            return;
        }

        // Already triggered before? Skip.
        if ($oldStatusId == $passedStatus->id) {
            return;
        }

        $employee = $record->employee;
        if (! $employee) {
            return;
        }

        // Create onboarding task rows for every OnboardingTask not yet assigned
        $existingTaskIds = $employee->onboardingRequirements()->pluck('onboarding_task_id')->toArray();
        $tasks           = OnboardingTask::all();

        foreach ($tasks as $task) {
            if (! in_array($task->id, $existingTaskIds)) {
                $employee->onboardingRequirements()->create([
                    'onboarding_task_id' => $task->id,
                    'is_completed'       => false,
                    'start_date'         => now()->toDateString(),
                ]);
            }
        }
    }
}
