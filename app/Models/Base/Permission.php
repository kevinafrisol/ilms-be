<?php

namespace App\Models\Base;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    public function menus(): \Illuminate\Database\Eloquent\Relations\MorphToMany
    {
        return $this->morphedByMany(
            UserMenu::class,
            'model',
            config('permission.table_names.model_has_permissions'),'permission_id',
            config('permission.column_names.model_morph_key'),
        );
    }
}
