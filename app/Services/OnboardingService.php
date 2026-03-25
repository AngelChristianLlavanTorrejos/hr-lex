<?php

namespace App\Services;

use App\Repositories\OnboardingRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OnboardingService
{
    public function __construct(
        private readonly OnboardingRepository $repository
    ) {}

    /**
     * Paginate employees (one per row) for the index listing.
     */
    public function listEmployees(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginateEmployees($filters, $perPage);
    }

    /**
     * Get all onboarding tasks belonging to a specific employee.
     */
    public function getTasksForEmployee(int $employeeId): Collection
    {
        return $this->repository->getByEmployee($employeeId);
    }

    /**
     * Legacy list (used for all-records export).
     */
    public function list(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    /**
     * Update a single onboarding task record.
     */
    public function update(int $id, array $data): mixed
    {
        // If not completed, clear completion date
        if (empty($data['is_completed'])) {
            $data['is_completed']    = false;
            $data['completion_date'] = null;
        } else {
            $data['is_completed'] = true;
        }

        return $this->repository->update($id, $data);
    }

    public function find(int $id): mixed
    {
        return $this->repository->find($id);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
