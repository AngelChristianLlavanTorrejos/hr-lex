<?php

namespace App\Repositories;

use App\Models\TrainingInformation;
use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TrainingRepository implements RepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = TrainingInformation::with(['employee.position.department', 'trainingStatus'])
            ->join('employees', 'training_informations.employee_id', '=', 'employees.id')
            ->select('training_informations.*')
            ->orderBy('employees.last_name');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('employees.first_name', 'like', "%{$search}%")
                    ->orWhere('employees.last_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['training_status_id'])) {
            $query->where('training_informations.training_status_id', $filters['training_status_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('training_informations.start_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('training_informations.start_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find(int $id): mixed
    {
        return TrainingInformation::with(['employee.position', 'trainingStatus'])->findOrFail($id);
    }

    public function create(array $data): mixed
    {
        return TrainingInformation::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        $record = TrainingInformation::findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        return TrainingInformation::findOrFail($id)->delete();
    }
}
