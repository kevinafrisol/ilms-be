<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasPermissions;

class UserMenu extends Model
{
    use HasFactory, HasPermissions;
    protected $table    = 'menus';
    protected $guarded  = ['id'];
    protected $guard_name = 'web';
}
