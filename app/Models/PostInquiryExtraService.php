<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostInquiryExtraService extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['user_id', 'post_inquiry_id','extra_service_id'];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id' => 'string'];
    
    public function extraService()
    {
        return $this->belongsTo(ExtraService::class)->select('id','title','description');
    }
}
