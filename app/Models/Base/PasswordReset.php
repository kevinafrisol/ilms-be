<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PasswordReset extends Model
{
    use SoftDeletes;
    protected $table    = 'password_resets';
    protected $guarded  = ['id'];
    protected $hidden   = ['reset_password'];
    protected $dates    = ['expires_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
