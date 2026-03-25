<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Technical Department' => [
                'Junior Programmer',
                'Senior Programmer',
            ],
        ];

        foreach ($data as $deptName => $positions) {
            $dept = Department::firstOrCreate(['name' => $deptName]);

            foreach ($positions as $pos) {
                Position::firstOrCreate([
                    'department_id' => $dept->id,
                    'name'          => $pos,
                ]);
            }
        }
    }
}
