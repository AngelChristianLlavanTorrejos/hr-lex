<?php

namespace Database\Seeders;

use App\Models\EmploymentStatus;
use Illuminate\Database\Seeder;

class EmploymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['Active', 'Resigned'];

        foreach ($statuses as $status) {
            EmploymentStatus::firstOrCreate(['name' => $status]);
        }
    }
}
