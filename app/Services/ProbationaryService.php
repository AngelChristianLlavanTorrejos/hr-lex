<?php

namespace App\Services;

use App\Repositories\ProbationaryRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class ProbationaryService
{
    public function __construct(
        private readonly ProbationaryRepository $repository
    ) {}

    public function list(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function update(int $id, array $data): mixed
    {
        return $this->repository->update($id, $data);
    }

    public function find(int $id): mixed
    {
        return $this->repository->find($id);
    }
}
