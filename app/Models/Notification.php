<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];
    
    protected $casts  =[
        'id' => 'string',
        'user_id' => 'string',
        'doctor_id' => 'string',
        'status' => 'string'
    ];
    
    protected $hidden  = ['deleted_at'];
}
