<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DropLocation extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['user_id', 'post_inquiry_id','location','lat','lng','description'];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id' => 'string'];
}
