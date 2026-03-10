<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class CustomerLockDetail extends Authenticatable {

    use SoftDeletes;

    protected $table = 'customer_lock_detail';
    protected $dates = ['deleted_at'];
}
