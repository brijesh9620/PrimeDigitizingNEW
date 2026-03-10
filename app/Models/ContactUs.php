<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactUs extends Model {

    use SoftDeletes;

    protected $table = 'contact_us';
    protected $dates = ['deleted_at'];


}
