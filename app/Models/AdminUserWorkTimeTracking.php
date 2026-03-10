<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUserWorkTimeTracking extends Authenticatable {

    use SoftDeletes;

    protected $table = 'admin_user_work_time_tracking';
    protected $dates = ['start_time, end_time, break_time, deleted_at'];

    public function orders(){
        return $this->hasMany(Orders::class, 'order_id');
    }

    public function customers(){
        return $this->hasMany(Customers::class, 'admin_user_id');
    }

}
