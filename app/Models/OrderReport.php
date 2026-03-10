<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderReport extends Model {

    protected $table = 'order_report';
    protected $dates = ['start_date','end_date'];


}
?>