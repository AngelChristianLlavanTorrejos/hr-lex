<?php

namespace Database\Seeders;

use App\Models\ApplicationStatus;
use Illuminate\Database\Seeder;

class ApplicationStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'For Screening',
            'For Interview',
            'For Final Interview',
            'For Offer',
            'Hired',
            'Rejected',
        ];

        foreach ($statuses as $status) {
            ApplicationStatus::firstOrCreate(['name' => $status]);
        }
    }
}
