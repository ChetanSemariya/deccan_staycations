<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Vehicle;

class PostInquiry extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = [
        'id' => 'string',
        'schedule_time' => 'datetime:H:i'
    ];
    
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    
    public function dropLocation(){
        return $this->hasMany(DropLocation::class);
    }
    
    public function postInquiryExtraServices(){
        return $this->hasMany(PostInquiryExtraService::class)->with('extraService');
    }
    
    public function postInquiryReimbursement(){
        return $this->hasMany(PostInquiryReimbursement::class)->with('reimbursement');
    }
    
    public function bids(){
        return $this->hasMany(Bid::class)->with('driver');
    }
    
    public function acceptedDrivers()
    {
        return $this->hasManyThrough(User::class, Bid::class, 'post_inquiry_id', 'id', 'id', 'driver_id')
                    ->where('bids.status', 1)->with('vehicleDetails');
    }
}
