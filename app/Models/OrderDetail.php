<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetail extends Model {

    use SoftDeletes;

    protected $table = 'order_detail';
    protected $fillable = ['updated_at'];
    public $timestamps = true;

    public function order_application() {
        return $this->belongsTo(OrderApplications::class, 'v_application', 'id');
    }

    public function order_fabric() {
        return $this->belongsTo(OrderFabrics::class, 'v_fabric', 'id');
    }

    public function order_stitch() {
        return $this->belongsTo(OrderStitch::class, 'v_stitch', 'id');
    }

    public function order_thread() {
        return $this->belongsTo(OrderThread::class, 'v_thread', 'id');
    }

    public function order_turnaround() {
        return $this->belongsTo(OrderTurnaround::class, 'v_turnaround', 'id');
    }
    public function order_format() {
        return $this->belongsTo(OrderFormat::class, 'v_format', 'id');
    }

    public function order_no_of_design_colors() {
        return $this->belongsTo(OrderNoOfDesignColors::class, 'v_no_of_design_colors', 'text');
    }

}
