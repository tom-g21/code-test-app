<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'system_admin',
        ]);

        Role::create([
            'name' => 'team_admin',
        ]);

        Role::create([
            'name' => 'team_member',
        ]);
    }
}
