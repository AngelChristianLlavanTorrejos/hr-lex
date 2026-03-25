<?php

namespace App\Services;

use App\Repositories\MasterfileRepository;

class MasterfileService
{
    public function __construct(
        private readonly MasterfileRepository $repository
    ) {}

    // --- Departments ---
    public function getDepartments(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getDepartments($filters, $perPage);
    }

    public function createDepartment(array $data)
    {
        return $this->repository->createDepartment($data);
    }

    public function updateDepartment(int $id, array $data)
    {
        return $this->repository->updateDepartment($id, $data);
    }

    public function deleteDepartment(int $id): bool
    {
        return $this->repository->deleteDepartment($id);
    }

    // --- Positions ---
    public function getPositions(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getPositions($filters, $perPage);
    }

    public function createPosition(array $data)
    {
        return $this->repository->createPosition($data);
    }

    public function updatePosition(int $id, array $data)
    {
        return $this->repository->updatePosition($id, $data);
    }

    public function deletePosition(int $id): bool
    {
        return $this->repository->deletePosition($id);
    }

    // --- Statuses ---
    public function getStatuses(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getStatuses($filters, $perPage);
    }

    public function createStatus(array $data)
    {
        return $this->repository->createStatus($data);
    }

    public function updateStatus(int $id, array $data)
    {
        return $this->repository->updateStatus($id, $data);
    }

    public function deleteStatus(int $id): bool
    {
        return $this->repository->deleteStatus($id);
    }

    // --- Application Statuses ---
    public function getApplicationStatuses(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getApplicationStatuses($filters, $perPage);
    }

    public function createApplicationStatus(array $data)
    {
        return $this->repository->createApplicationStatus($data);
    }

    public function updateApplicationStatus(int $id, array $data)
    {
        return $this->repository->updateApplicationStatus($id, $data);
    }

    public function deleteApplicationStatus(int $id): bool
    {
        return $this->repository->deleteApplicationStatus($id);
    }

    // --- Employment Statuses ---
    public function getEmploymentStatuses(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getEmploymentStatuses($filters, $perPage);
    }

    public function createEmploymentStatus(array $data)
    {
        return $this->repository->createEmploymentStatus($data);
    }

    public function updateEmploymentStatus(int $id, array $data)
    {
        return $this->repository->updateEmploymentStatus($id, $data);
    }

    public function deleteEmploymentStatus(int $id): bool
    {
        return $this->repository->deleteEmploymentStatus($id);
    }

    // --- Onboarding Tasks ---
    public function getOnboardingTasks(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getOnboardingTasks($filters, $perPage);
    }

    public function createOnboardingTask(array $data)
    {
        return $this->repository->createOnboardingTask($data);
    }

    public function updateOnboardingTask(int $id, array $data)
    {
        return $this->repository->updateOnboardingTask($id, $data);
    }

    public function deleteOnboardingTask(int $id): bool
    {
        return $this->repository->deleteOnboardingTask($id);
    }

    // --- Onboarding Statuses ---
    public function getOnboardingStatuses(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getOnboardingStatuses($filters, $perPage);
    }

    public function createOnboardingStatus(array $data)
    {
        return $this->repository->createOnboardingStatus($data);
    }

    public function updateOnboardingStatus(int $id, array $data)
    {
        return $this->repository->updateOnboardingStatus($id, $data);
    }

    public function deleteOnboardingStatus(int $id): bool
    {
        return $this->repository->deleteOnboardingStatus($id);
    }

    // --- Requirements ---
    public function getRequirements(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getRequirements($filters, $perPage);
    }

    public function createRequirement(array $data)
    {
        return $this->repository->createRequirement($data);
    }

    public function updateRequirement(int $id, array $data)
    {
        return $this->repository->updateRequirement($id, $data);
    }

    public function deleteRequirement(int $id): bool
    {
        return $this->repository->deleteRequirement($id);
    }
}
