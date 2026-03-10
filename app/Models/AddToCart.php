<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AddToCart extends Model {

    use SoftDeletes;

    protected $table = 'add_to_cart';
    protected $fillable = ['updated_at'];
    protected $dates = ['deleted_at'];
    //public $timestamps = true;
}
