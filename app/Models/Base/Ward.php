<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ward extends Model
{
    use HasFactory;
    protected $table = 'base_county_constituency_wards';

    public function constituency(): BelongsTo
    {
        return $this->belongsTo(Constituency::class, 'constituency_id');
    }
    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class, 'county_id');
    }
}
