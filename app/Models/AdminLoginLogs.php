<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdminLoginLogs extends Model {
    protected $table = 'admin_login_logs';
    public $timestamps = false;

    public function admin(){
        return $this->belongsTo(Admin::class, 'i_user_id');
    }
}
