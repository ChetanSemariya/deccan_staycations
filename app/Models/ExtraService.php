<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ExtraService extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title', 'description','price'];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id' => 'string'];
    
    public function getDescriptionAttribute($val)
    {
        return $val ? strip_tags($val) : null;
    }
}
