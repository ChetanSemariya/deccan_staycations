<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];


    protected $casts = [
        'registration_status' => 'string',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'deleted_at'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'mobile_number' => 'string',
            'status' => 'string'
        ];
    }
    
    public function fcmtokens(){
        return $this->hasMany(FcmToken::class);
    }
    
    public function postInquiry(){
        return $this->hasMany(PostInquiry::class)->with(['vehicle','dropLocation','postInquiryExtraServices','postInquiryReimbursement']);
    }
    
    public function personalInformation(){
        return $this->hasOne(DriverProfileInformation::class);
    }
    
    public function businessInformation(){
        return $this->hasOne(DriverBusinessInformation::class);
    }
    
    public function vehicleDetails(){
        return $this->hasOne(DriverVehicleDetail::class);
    }
    
    protected static function booted() : void 
    {
        static::deleted(function($val) {
            $val->fcmtokens()->delete();
        });
    }

}
