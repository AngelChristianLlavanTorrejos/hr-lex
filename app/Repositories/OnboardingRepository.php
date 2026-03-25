<?php

namespace App\Repositories;

use App\Models\ApplicantOnboardingRequirement;
use App\Models\Employee;
use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OnboardingRepository implements RepositoryInterface
{
    /**
     * Paginate employees who have onboarding tasks (one row per employee).
     */
    public function paginateEmployees(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Employee::with(['position.department', 'onboardingRequirements'])
            ->whereHas('onboardingRequirements')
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
     * Get all onboarding tasks for a specific employee.
     */
    public function getByEmployee(int $employeeId): Collection
    {
        return ApplicantOnboardingRequirement::with(['onboardingTask', 'onboardingStatus'])
            ->where('employee_id', $employeeId)
            ->orderBy('onboarding_task_id')
            ->get();
    }

    // ── Legacy paginate (kept for all-records export) ─────────────────────
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ApplicantOnboardingRequirement::with([
            'employee.position.department', 'onboardingTask', 'onboardingStatus',
        ])
            ->join('employees', 'applicant_onboarding_requirements.employee_id', '=', 'employees.id')
            ->select('applicant_onboarding_requirements.*')
            ->orderBy('employees.last_name');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('employees.first_name', 'like', "%{$search}%")
                    ->orWhere('employees.last_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['onboarding_status_id'])) {
            $query->where('applicant_onboarding_requirements.onboarding_status_id', $filters['onboarding_status_id']);
        }

        if (! empty($filters['employee_id'])) {
            $query->where('applicant_onboarding_requirements.employee_id', $filters['employee_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('applicant_onboarding_requirements.start_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('applicant_onboarding_requirements.start_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find(int $id): mixed
    {
        return ApplicantOnboardingRequirement::with(['employee.position', 'onboardingTask', 'onboardingStatus'])->findOrFail($id);
    }

    public function create(array $data): mixed
    {
        return ApplicantOnboardingRequirement::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        $record = ApplicantOnboardingRequirement::findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        return ApplicantOnboardingRequirement::findOrFail($id)->delete();
    }
}
