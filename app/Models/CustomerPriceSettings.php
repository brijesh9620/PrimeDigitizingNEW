<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerPriceSettings extends Model {

    use SoftDeletes;

    protected $table = 'customer_price_settings';

    // public $timestamps = false;
    public function customer_level() {
        return $this->hasOne(Customers::class, 'customer_level_id', 'id');
    }

}
