<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Property;

class Watchmen extends Authenticatable
{
    protected $guarded = [];

    public function property() {
        return $this->belongsTo(Property::class)->select('id','name');
    }
}
