<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            StatusSeeder::class,
            ApplicationStatusSeeder::class,
            EmploymentStatusSeeder::class,
            OnboardingStatusSeeder::class,
            OnboardingTaskSeeder::class,
            RequirementSeeder::class,
            DepartmentSeeder::class,
            UserSeeder::class,
        ]);
    }
}
