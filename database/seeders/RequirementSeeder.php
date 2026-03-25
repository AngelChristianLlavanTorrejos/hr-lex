<?php

namespace Database\Seeders;

use App\Models\Requirement;
use Illuminate\Database\Seeder;

class RequirementSeeder extends Seeder
{
    public function run(): void
    {
        $requirements = [
            'Updated Resume',
            'Application Form',
            'Valid Government ID',
            'PSA Birth Certificate',
            'NBI Clearance',
            'Police Clearance',
            'Barangay Clearance',
            'Medical Certificate',
            'SSS Number',
            'PhilHealth Number',
            'Pag-IBIG Number',
            'TIN Number',
            'Diploma / TOR',
            'Certificate of Employment',
            '2x2 ID Picture',
        ];

        foreach ($requirements as $req) {
            Requirement::firstOrCreate(['name' => $req]);
        }
    }
}
