<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Constituency extends Model
{
    use HasFactory;
    protected $table = 'base_county_constituencies';
    protected $fillable = [
        'county_id',
        'name',
    ];
    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class, 'county_id');
    }
    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class, 'constituency_id');
    }
}
