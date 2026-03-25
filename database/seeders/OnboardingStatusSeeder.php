<?php

namespace Database\Seeders;

use App\Models\OnboardingStatus;
use Illuminate\Database\Seeder;

class OnboardingStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['Completed', 'Incomplete', 'Pending'];

        foreach ($statuses as $status) {
            OnboardingStatus::firstOrCreate(['name' => $status]);
        }
    }
}
