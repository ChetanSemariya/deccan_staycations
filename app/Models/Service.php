<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'name',
        'price',
    ];
    
    protected $hidden = [
        'deleted_at'
    ];
    
    protected $casts = [
         'id' => 'string',
         'user_id' => 'string',
         'price' => 'string'
    ];
}
