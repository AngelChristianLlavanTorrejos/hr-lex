<?php

namespace App\Services;

use App\Repositories\EmployeeRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeService
{
    public function __construct(
        private readonly EmployeeRepository $repository
    ) {}

    public function list(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function update(int $id, array $data): mixed
    {
        // Update employee fields
        $employeeFields = ['employment_status_id', 'contact_no', 'email'];
        $employeeData   = array_intersect_key($data, array_flip($employeeFields));

        // Update probationary fields
        $probatoryFields = [
            'hired_date', 'immediate_supervisor', 'payroll_bank_no',
            'sss_no', 'philhealth_no', 'pagibig_no', 'tin',
        ];
        $probaData = array_intersect_key($data, array_flip($probatoryFields));

        $employee = $this->repository->update($id, $employeeData);

        if ($employee->probationaryInformation && count($probaData)) {
            $employee->probationaryInformation->update($probaData);
        }

        return $employee->fresh(['probationaryInformation', 'position.department', 'employmentStatus']);
    }

    public function find(int $id): mixed
    {
        return $this->repository->find($id);
    }
}
