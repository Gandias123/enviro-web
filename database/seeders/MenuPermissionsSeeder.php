<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MenuPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            [
                'name' => 'users',
                'guard_name' => 'web'
            ],
            [
                'name' => 'roles',
                'guard_name' => 'web'
            ],
            [
                'name' => 'settings',
                'guard_name' => 'web'
            ],
        ];


        foreach ($datas as $data) {
            Permission::create($data);
        }
    }
}
