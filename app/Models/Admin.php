<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable {

    use SoftDeletes;

    protected $table = 'administrator';
    protected $dates = ['deleted_at'];
    protected $hidden = [
        'password', 'remember_token',
    ];

}
