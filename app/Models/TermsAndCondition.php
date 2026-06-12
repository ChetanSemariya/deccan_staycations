<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TermsAndCondition extends Model
{
    use SoftDeletes;
    
    protected $casts = [
        'id' => 'string'
    ];
    
    protected $hidden = ['deleted_at'];
}
