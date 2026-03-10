<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderTurnaround extends Model {

    protected $table = 'order_turnaround';
    const UPDATED_AT = null;
}
