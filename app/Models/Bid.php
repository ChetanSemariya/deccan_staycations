<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bid extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id'=>'string'];
    
    public function driver(){
        return $this->belongsTo(User::class)->with('vehicleDetails')
                 ->select('id','name','country_code','mobile_number','image');
    }
    
    public function postInquiry(){
        return $this->belongsTo(PostInquiry::class);
    }
}
