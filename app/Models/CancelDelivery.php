<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CancelDelivery extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['user_id', 'post_inquiry_id','cancellation_reason','other'];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = [
        'id' => 'string',
        'cancellation_reason' => 'array'
    ];
}
