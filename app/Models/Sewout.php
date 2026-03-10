<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sewout extends Model
{
    use SoftDeletes;
    protected $table = 'sewout_options';
}
