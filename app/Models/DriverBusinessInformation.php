<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DriverBusinessInformation extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id'=>'string'];
}
