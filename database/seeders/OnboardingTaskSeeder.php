<?php

namespace Database\Seeders;

use App\Models\OnboardingTask;
use Illuminate\Database\Seeder;

class OnboardingTaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            'Job Offer Signing',
            'Contract Signing',
            'Employee Information Sheet',
            'Company ID Processing',
            'Biometrics Enrollment',
            'Email Creation',
            'System Access Setup',
            'HR Orientation',
            'Department Introduction',
            'Training Schedule',
            'HMO Enrollment',
            'Payroll Account Setup',
        ];

        foreach ($tasks as $task) {
            OnboardingTask::firstOrCreate(['name' => $task]);
        }
    }
}
