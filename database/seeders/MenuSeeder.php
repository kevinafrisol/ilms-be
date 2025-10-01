<?php

namespace Database\Seeders;

use App\Models\Base\Permission;
use App\Models\Base\UserMenu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    # php artisan db:seed --class=MenuSeeder
    # should be called after creating the permissions
    public function run()
    {
        $items = [
            [
                'model' => [
                    'name' => 'User Management',
                    'icon' => 'fas fa-users-cog',
                    'url'  => '#'
                ],
                'submenus' => [
                    [
                        'name' => 'System Users',
                        'icon' => 'fas fa-users-cog',
                        'url'  => '/users',
                        'permissions' => [
                            'create-users','edit-users','list-users', 'delete-users', 'audit-users','manage-permissions','manage-roles',
                        ]
                    ],
                    [
                        'name' => 'Roles & Permissions',
                        'icon' => 'fas fa-users-cog',
                        'url'  => '/roles-and-permissions',
                        'permissions' => [
                           'manage-permissions','manage-roles',
                        ]
                    ],
                ]
            ],
        ];
        # add new items below
        DB::table('menus')->truncate();
        // Insert menus & assign permissions
        foreach ($items as $item) {
            // Create the main parent menu item
            $menu = UserMenu::create($item['model']);

            // CRITICAL FIX: Assign permissions to top-level menus without submenus
            if (isset($item['permissions'])) {
                $this->assignPermissionsToMenu($menu, $item['permissions']);
            }

            // Recursive function to handle nested menus
            if (isset($item['submenus'])) {
                $this->processSubmenus($item['submenus'], $menu->id, $menu);
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function processSubmenus(array $submenus, $parentId, $parentModel)
    {
        $parentPermissions = [];

        foreach ($submenus as $submenu) {
            $submenuModel = [
                'name' => $submenu['name'],
                'icon' => $submenu['icon'],
                'url'  => $submenu['url'],
                'parent_id' => $parentId
            ];

            // Create the submenu item
            $submenuEntry = UserMenu::create($submenuModel);

            // Add submenu permissions to the parent's list
            $submenuPermissions = $submenu['permissions'] ?? [];
            $parentPermissions = array_merge($parentPermissions, $submenuPermissions);

            // Assign permissions to the current submenu
            $this->assignPermissionsToMenu($submenuEntry, $submenuPermissions);

            // Check for a deeper level of submenus
            if (!empty($submenu['submenus'])) {
                // Recursively call this function for nested submenus
                $nestedPermissions = $this->processSubmenus($submenu['submenus'], $submenuEntry->id, $submenuEntry);
                $parentPermissions = array_merge($parentPermissions, $nestedPermissions);
            }
        }

        // After processing all children, sync permissions to the parent
        $this->assignPermissionsToMenu($parentModel, array_unique($parentPermissions));

        return $parentPermissions;
    }

    /**
     * Helper method to assign permissions to a menu
     */
    private function assignPermissionsToMenu(UserMenu $menu, array $permissions)
    {
        foreach ($permissions as $permissionName) {
            // Find or create the permission
            $permission = Permission::firstOrCreate(['name' => $permissionName]);

            // Attach permission to menu (using many-to-many relationship)
            $menu->permissions()->syncWithoutDetaching([$permission->id]);
        }
    }
}
