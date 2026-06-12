<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AddService extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    
    protected $hidden = [
        'deleted_at'
    ];
    
    protected $casts  =[
       'id' => 'string',
       'user_id' => 'string',
       'service_id' => 'string',
       'price' => 'string'
    ];
    
    public function services(){
        return $this->belongsTo(Service::class, 'service_id', 'id')->select('id','name');
    }
}
