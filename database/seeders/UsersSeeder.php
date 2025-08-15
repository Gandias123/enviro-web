<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use App\Models\User;
use Faker\Generator;
use App\Models\Admin;
use App\Models\UserInfo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Generator $faker)
    {
        User::truncate();
        $demoUser = User::create([
            'first_name'        => $faker->firstName,
            'last_name'         => $faker->lastName,
            'email'             => 'admin@demo.com',
            'password'          => Hash::make('demo'),
            'status'            => "1",
            'email_verified_at' => now(),
        ]);
        $demoUser->assignRole('superadmin');

        $role = Role::where('name', 'superadmin')->first();
        // Assign all permissions
        $allPermissions = Permission::all();
        $role->syncPermissions($allPermissions);
    }
}
