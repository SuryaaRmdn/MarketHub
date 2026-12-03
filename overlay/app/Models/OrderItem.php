<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function subOrder() { return $this->belongsTo(SubOrder::class); }
}
