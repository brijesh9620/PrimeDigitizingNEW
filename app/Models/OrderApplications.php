<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderApplications extends Model {

    protected $table = 'order_applications';
    const UPDATED_AT = null;
}
