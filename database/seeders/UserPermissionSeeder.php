<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserPermissionSeeder extends Seeder
{
    # php artisan db:seed --class=UserPermissionSeeder

    public function run()
    {
        # might move this to CSV file
        $rootPerms       = [
            'create-users','edit-users','list-users', 'delete-users', 'audit-users','manage-permissions','manage-roles',
        ];

        $adminPerms      = [
            'create-users','edit-users','list-users', 'delete-users', 'audit-users','manage-permissions','manage-roles',
        ];

        $mentorPerms   = [
           'list-users'
        ];
        $menteePerms   = [

        ];

        $permissions = array_unique(array_merge($rootPerms, $adminPerms,$mentorPerms, $menteePerms));

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('permissions')->truncate();
        DB::table('role_has_permissions')->truncate();
        foreach ($permissions as $permission)
        {
            Permission::create([
                'name'      => $permission,
            ]);
        }

        $role = Role::where('name','root')->first();
        $role->syncPermissions($rootPerms);

        $role = Role::where('name','admin')->first();
        $role->syncPermissions($adminPerms);

        $role = Role::where('name','mentor')->first();
        $role->syncPermissions($mentorPerms);

        $role = Role::where('name','mentee')->first();
        $role->syncPermissions($menteePerms);


        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    }
}
