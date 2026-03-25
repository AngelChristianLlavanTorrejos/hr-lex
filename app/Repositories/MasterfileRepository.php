<?php

namespace App\Repositories;

use App\Models\ApplicationStatus;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\OnboardingStatus;
use App\Models\OnboardingTask;
use App\Models\Position;
use App\Models\Requirement;
use App\Models\Status;

class MasterfileRepository
{
    // Departments
    public function getDepartments(array $filters = [], int $perPage = 10)
    {
        $query = Department::withCount('positions')->orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createDepartment(array $data): Department
    {
        return Department::create($data);
    }

    public function updateDepartment(int $id, array $data): Department
    {
        $dept = Department::findOrFail($id);
        $dept->update($data);
        return $dept;
    }

    public function deleteDepartment(int $id): bool
    {
        return Department::findOrFail($id)->delete();
    }

    // Positions
    public function getPositions(array $filters = [], int $perPage = 10)
    {
        $query = Position::with('department')->orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        if (! empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createPosition(array $data): Position
    {
        return Position::create($data);
    }

    public function updatePosition(int $id, array $data): Position
    {
        $pos = Position::findOrFail($id);
        $pos->update($data);
        return $pos;
    }

    public function deletePosition(int $id): bool
    {
        return Position::findOrFail($id)->delete();
    }

    // Statuses
    public function getStatuses(array $filters = [], int $perPage = 10)
    {
        $query = Status::orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createStatus(array $data): Status
    {
        return Status::create($data);
    }

    public function updateStatus(int $id, array $data): Status
    {
        $s = Status::findOrFail($id);
        $s->update($data);
        return $s;
    }

    public function deleteStatus(int $id): bool
    {
        return Status::findOrFail($id)->delete();
    }

    // Application Statuses
    public function getApplicationStatuses(array $filters = [], int $perPage = 10)
    {
        $query = ApplicationStatus::orderBy('id');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createApplicationStatus(array $data): ApplicationStatus
    {
        return ApplicationStatus::create($data);
    }

    public function updateApplicationStatus(int $id, array $data): ApplicationStatus
    {
        $s = ApplicationStatus::findOrFail($id);
        $s->update($data);
        return $s;
    }

    public function deleteApplicationStatus(int $id): bool
    {
        return ApplicationStatus::findOrFail($id)->delete();
    }

    // Employment Statuses
    public function getEmploymentStatuses(array $filters = [], int $perPage = 10)
    {
        $query = EmploymentStatus::orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createEmploymentStatus(array $data): EmploymentStatus
    {
        return EmploymentStatus::create($data);
    }

    public function updateEmploymentStatus(int $id, array $data): EmploymentStatus
    {
        $s = EmploymentStatus::findOrFail($id);
        $s->update($data);
        return $s;
    }

    public function deleteEmploymentStatus(int $id): bool
    {
        return EmploymentStatus::findOrFail($id)->delete();
    }

    // Onboarding Tasks
    public function getOnboardingTasks(array $filters = [], int $perPage = 10)
    {
        $query = OnboardingTask::orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createOnboardingTask(array $data): OnboardingTask
    {
        return OnboardingTask::create($data);
    }

    public function updateOnboardingTask(int $id, array $data): OnboardingTask
    {
        $t = OnboardingTask::findOrFail($id);
        $t->update($data);
        return $t;
    }

    public function deleteOnboardingTask(int $id): bool
    {
        return OnboardingTask::findOrFail($id)->delete();
    }

    // Onboarding Statuses
    public function getOnboardingStatuses(array $filters = [], int $perPage = 10)
    {
        $query = OnboardingStatus::orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createOnboardingStatus(array $data): OnboardingStatus
    {
        return OnboardingStatus::create($data);
    }

    public function updateOnboardingStatus(int $id, array $data): OnboardingStatus
    {
        $s = OnboardingStatus::findOrFail($id);
        $s->update($data);
        return $s;
    }

    public function deleteOnboardingStatus(int $id): bool
    {
        return OnboardingStatus::findOrFail($id)->delete();
    }

    // Requirements
    public function getRequirements(array $filters = [], int $perPage = 10)
    {
        $query = Requirement::orderBy('name');
        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        return $query->paginate($perPage)->withQueryString();
    }

    public function createRequirement(array $data): Requirement
    {
        return Requirement::create($data);
    }

    public function updateRequirement(int $id, array $data): Requirement
    {
        $r = Requirement::findOrFail($id);
        $r->update($data);
        return $r;
    }

    public function deleteRequirement(int $id): bool
    {
        return Requirement::findOrFail($id)->delete();
    }
}
