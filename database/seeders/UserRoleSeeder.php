<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserRoleSeeder extends Seeder
{
    # php artisan db:seed --class=UserRoleSeeder
    public function run()
    {
        $roles = ['root','admin','mentor','mentee'];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('roles')->truncate();
        foreach ($roles as $role)
        {
            Role::create([
                'name'      => $role,
            ]);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
