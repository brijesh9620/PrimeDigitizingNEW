<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class CustomerDashboard extends Authenticatable {

    use SoftDeletes;

    protected $table = 'customer_dashboard';
    protected $dates = ['deleted_at'];
}
