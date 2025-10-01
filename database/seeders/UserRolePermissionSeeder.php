<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserRolePermissionSeeder extends Seeder
{
    # php artisan db:seed --class=UserRolePermissionSeeder
    public function run()
    {
        $this->call([
            UserRoleSeeder::class,
            UserPermissionSeeder::class,
        ]);
    }
}
