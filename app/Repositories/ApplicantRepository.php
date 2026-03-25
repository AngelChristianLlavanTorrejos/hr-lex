<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ApplicantRepository implements RepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Employee::with(['position.department', 'applicationStatus', 'initialScreeningStatus',
            'technicalAssessmentStatus', 'finalInterviewStatus'])
            ->orderByDesc('application_date');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('contact_no', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['application_status_id'])) {
            $query->where('application_status_id', $filters['application_status_id']);
        }

        if (! empty($filters['position_id'])) {
            $query->where('position_id', $filters['position_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('application_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('application_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find(int $id): mixed
    {
        return Employee::with(['position.department', 'applicationStatus', 'initialScreeningStatus',
            'technicalAssessmentStatus', 'finalInterviewStatus'])->findOrFail($id);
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

    public function getApplicationStatusCounts(): array
    {
        return Employee::join('application_statuses', 'employees.application_status_id', '=', 'application_statuses.id')
            ->selectRaw('application_statuses.name, COUNT(employees.id) as count')
            ->groupBy('application_statuses.name')
            ->pluck('count', 'name')
            ->toArray();
    }

    public function getMonthlyHires(int $year): array
    {
        return Employee::join('application_statuses', 'employees.application_status_id', '=', 'application_statuses.id')
            ->where('application_statuses.name', 'Hired')
            ->whereYear('employees.application_date', $year)
            ->selectRaw('MONTH(employees.application_date) as month, COUNT(employees.id) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();
    }

    public function getSourceBreakdown(int $year): array
    {
        return Employee::whereYear('application_date', $year)
            ->selectRaw('source, COUNT(id) as count')
            ->groupBy('source')
            ->pluck('count', 'source')
            ->toArray();
    }
}
