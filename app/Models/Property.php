<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Watchmen;

class Property extends Model
{
    protected $fillable = ['name'];

    public function watchmen() {
        return $this->hasOne(Watchmen::class);
    }
}
