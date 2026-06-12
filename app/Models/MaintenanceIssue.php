<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Property;
use App\Models\Watchmen;

class MaintenanceIssue extends Model
{
    protected $guarded = [];

    protected $casts = [
        'images' => 'array',
        'reported_at' => 'date',
        'maintenance_fix_date' => 'date',
        'is_maintenance_fixed' => 'boolean',
    ];

    public function property() {
        return $this->belongsTo(Property::class)->select('id','name');
    }

    public function watchmen() {
        return $this->belongsTo(Watchmen::class)->select('id', 'property_id', 'name');
    }
}
