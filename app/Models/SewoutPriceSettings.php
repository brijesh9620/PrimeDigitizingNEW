<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SewoutPriceSettings extends Model {

    use SoftDeletes;
    protected $table = 'sewout_price_settings';

}
