<?php

namespace App\Services;

use App\Repositories\ApplicantRepository;

class DashboardService
{
    public function __construct(
        private readonly ApplicantRepository $repository
    ) {}

    public function getData(): array
    {
        $year   = now()->year;
        $counts = $this->repository->getApplicationStatusCounts();
        $monthly = $this->repository->getMonthlyHires($year);
        $monthlyFull = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyFull[$i] = $monthly[$i] ?? 0;
        }

        return [
            'counts'  => $counts,
            'monthly' => $monthlyFull,
            'year'    => $year,
        ];
    }
}
