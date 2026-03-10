<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customers extends Authenticatable {

    use SoftDeletes;

    protected $table = 'customers';
    protected $dates = ['deleted_at'];
    protected $hidden = [
        'password'
    ];

    public function orders() {
        return $this->hasMany(Orders::class, 'i_customer_id');
    }

    public function logs() {
        return $this->hasMany(CustomerLoginLogs::class, 'i_customer_id');
    }

    public function vector_orders() {
        return $this->hasMany(VectorOrders::class, 'i_customer_id');
    }

    public function saved_card() {
        return $this->hasMany(SavedCard::class, 'i_customer_id');
    }

    public function saved_default_card() {
        return $this->belongsTo(SavedCard::class, 'monthly_payment_card_id', 'id');
    }

}
