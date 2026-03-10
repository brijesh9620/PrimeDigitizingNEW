<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderRefund extends Model {

    protected $table = 'order_refund';
    public $timestamps = false;

}
?>