<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderComments extends Model {

    use SoftDeletes;

    protected $table = 'order_comments';

    public function support() {
        return $this->belongsTo(Admin::class, 'i_adminuser_id');
    }

}
