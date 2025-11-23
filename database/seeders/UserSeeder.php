<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $systemAdminRole = Role::where('name', 'system_admin')->first();
        $teamAdminRole = Role::where('name', 'team_admin')->first();
        $teamMemberRole = Role::where('name', 'team_member')->first();

        // Create 1 System Admin
        $systemAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'systemadmin@example.com',
            'password' => Hash::make('password'),
        ]);
        $systemAdmin->roles()->attach($systemAdminRole);

        // Create 2 Teams with Team Admins
        for ($i = 1; $i <= 2; $i++) {
            $team = Team::create([
                'name' => "Team {$i}",
            ]);

            $teamAdmin = User::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'team_id' => $team->id,
            ]);
            $teamAdmin->roles()->attach($teamAdminRole);

            // Update team admin_id

            // Create 2 Team Members for each Team
            for ($j = 1; $j <= 2; $j++) {
                $teamMember = User::create([
                    'name' => $faker->name(),
                    'email' => $faker->unique()->safeEmail(),
                    'password' => Hash::make('password'),
                    'team_id' => $team->id,
                ]);
                $teamMember->roles()->attach($teamMemberRole);
            }
        }
    }
}
