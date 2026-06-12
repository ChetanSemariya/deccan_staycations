<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title','vehicle_type', 'image', 'size_limit'];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id' =>'string'];
}
