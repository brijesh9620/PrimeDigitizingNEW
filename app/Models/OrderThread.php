<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderThread extends Model {

    protected $table = 'order_thread';
    const UPDATED_AT = null;
}
