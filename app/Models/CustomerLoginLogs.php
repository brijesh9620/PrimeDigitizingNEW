<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CustomerLoginLogs extends Model {
    protected $table = 'customer_login_logs';
    public $timestamps = false;

    public function customer(){
        return $this->belongsTo(Customers::class, 'i_customer_id');
    }
}
