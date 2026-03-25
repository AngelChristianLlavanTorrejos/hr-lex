<?php

namespace App\Repositories;

use App\Models\ApplicantTrainingRequirement;
use App\Models\Employee;
use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PreEmploymentRepository implements RepositoryInterface
{
    /**
     * Paginate employees who have training requirements (one row per employee).
     */
    public function paginateEmployees(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Employee::with(['position.department', 'trainingRequirements'])
            ->whereHas('trainingRequirements')
            ->orderBy('last_name');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['position_id'])) {
            $query->where('position_id', $filters['position_id']);
        }

        if (! empty($filters['department_id'])) {
            $query->whereHas('position', fn ($q) => $q->where('department_id', $filters['department_id']));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get all requirements for a specific employee.
     */
    public function getByEmployee(int $employeeId): Collection
    {
        return ApplicantTrainingRequirement::with('requirement')
            ->where('employee_id', $employeeId)
            ->orderBy('requirement_id')
            ->get();
    }

    // ── Legacy paginate (kept for exports) ────────────────────────────────────
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ApplicantTrainingRequirement::with(['employee.position.department', 'requirement'])
            ->join('employees', 'applicant_training_requirements.employee_id', '=', 'employees.id')
            ->join('requirements', 'applicant_training_requirements.requirement_id', '=', 'requirements.id')
            ->select('applicant_training_requirements.*')
            ->orderBy('employees.last_name');

        if (! empty($filters['employee_id'])) {
            $query->where('applicant_training_requirements.employee_id', $filters['employee_id']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find(int $id): mixed
    {
        return ApplicantTrainingRequirement::with(['employee', 'requirement'])->findOrFail($id);
    }

    public function create(array $data): mixed
    {
        return ApplicantTrainingRequirement::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        $record = ApplicantTrainingRequirement::findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        return ApplicantTrainingRequirement::findOrFail($id)->delete();
    }
}
