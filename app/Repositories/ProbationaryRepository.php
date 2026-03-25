<?php

namespace App\Repositories;

use App\Models\ProbationaryInformation;
use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProbationaryRepository implements RepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ProbationaryInformation::with(['employee.position.department'])
            ->join('employees', 'probationary_informations.employee_id', '=', 'employees.id')
            ->select('probationary_informations.*')
            ->orderBy('employees.last_name');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('employees.first_name', 'like', "%{$search}%")
                    ->orWhere('employees.last_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['current_status'])) {
            $query->where('probationary_informations.current_status', $filters['current_status']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('probationary_informations.hired_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('probationary_informations.hired_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find(int $id): mixed
    {
        return ProbationaryInformation::with(['employee.position.department'])->findOrFail($id);
    }

    public function findByEmployee(int $employeeId): mixed
    {
        return ProbationaryInformation::where('employee_id', $employeeId)->firstOrFail();
    }

    public function create(array $data): mixed
    {
        return ProbationaryInformation::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        $record = ProbationaryInformation::findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        return ProbationaryInformation::findOrFail($id)->delete();
    }
}
