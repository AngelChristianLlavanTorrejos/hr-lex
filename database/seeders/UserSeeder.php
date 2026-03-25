<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Administrator')->first();

        User::firstOrCreate(
            ['username' => 'hrlex.admin'],
            [
                'role_id'     => $adminRole?->id,
                'first_name'  => 'Lex',
                'middle_name' => 'Sablan',
                'last_name'   => 'Razo',
                'password'    => Hash::make('hrlex.admin'),
            ]
        );
    }
}
