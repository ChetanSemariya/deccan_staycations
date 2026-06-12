<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Property;

class Guest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'is_checked_in' => 'boolean',
        'has_review' => 'boolean',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class)->select('id', 'name');
    }
}
