<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeRepository implements RepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Employee::with(['position.department', 'employmentStatus', 'probationaryInformation'])
            ->whereHas('probationaryInformation')
            ->orderBy('last_name');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['employment_status_id'])) {
            $query->where('employment_status_id', $filters['employment_status_id']);
        }

        if (! empty($filters['department_id'])) {
            $query->whereHas('position', fn($q) => $q->where('department_id', $filters['department_id']));
        }

        if (! empty($filters['position_id'])) {
            $query->where('position_id', $filters['position_id']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find(int $id): mixed
    {
        return Employee::with(['position.department', 'employmentStatus', 'probationaryInformation'])->findOrFail($id);
    }

    public function create(array $data): mixed
    {
        return Employee::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        $employee = Employee::findOrFail($id);
        $employee->update($data);
        return $employee->fresh();
    }

    public function delete(int $id): bool
    {
        return Employee::findOrFail($id)->delete();
    }
}
