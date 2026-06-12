<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostInquiryReimbursement extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['user_id', 'post_inquiry_id','reimbursement_id'];
    
    protected $hidden = ['deleted_at'];
    
    protected $casts = ['id' => 'string'];
    
    public function reimbursement(){
        return $this->belongsTo(Reimbursement::class)->select('id','title','description');
    }
}
