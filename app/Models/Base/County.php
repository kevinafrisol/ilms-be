<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class County extends Model
{
    use HasFactory;
    protected $table = 'base_counties';

    public function constituency(): HasMany
    {
        return $this->hasMany(Constituency::class, 'county_id');
    }
    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class, 'county_id');
    }
}
