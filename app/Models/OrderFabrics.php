<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderFabrics extends Model {

    protected $table = 'order_fabric';
    const UPDATED_AT = null;
}
