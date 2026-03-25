<?php

namespace App\Services;

use App\Repositories\PreEmploymentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PreEmploymentService
{
    public function __construct(
        private readonly PreEmploymentRepository $repository
    ) {}

    /**
     * Paginate employees (one per row) for the index listing.
     */
    public function listEmployees(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginateEmployees($filters, $perPage);
    }

    /**
     * Get all requirements belonging to a specific employee.
     */
    public function getRequirementsForEmployee(int $employeeId): Collection
    {
        return $this->repository->getByEmployee($employeeId);
    }

    /**
     * Legacy list (used for exports).
     */
    public function list(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    /**
     * Update a single requirement record.
     */
    public function update(int $id, array $data): mixed
    {
        if (empty($data['is_submitted'])) {
            $data['is_submitted']   = false;
            $data['date_submitted'] = null;
        } else {
            $data['is_submitted'] = true;
        }

        return $this->repository->update($id, $data);
    }

    public function find(int $id): mixed
    {
        return $this->repository->find($id);
    }
}
