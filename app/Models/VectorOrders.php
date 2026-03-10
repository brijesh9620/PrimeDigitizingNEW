<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VectorOrders extends Model {

    use SoftDeletes;

    protected $table = 'vector_orders';
    protected $fillable = ['updated_at'];
    public $timestamps = true;

    public function customer() {
        return $this->belongsTo(Customers::class, 'i_customer_id');
    }

    public function designer() {
        return $this->belongsTo(Admin::class, 'i_designer_id');
    }

    public function order_detail() {
        return $this->hasOne(VectorOrderDetail::class, 'i_order_id');
    }

    public function order_status() {
        return $this->belongsTo(OrderStatus::class, 'i_order_status_id', 'id');
    }

    public function order_comments() {
        return $this->hasMany(OrderComments::class, 'i_order_id')->whereIn('e_page', ['VectorOrder', 'VectorQuote']);
    }

    public function payment_transaction() {
        return $this->hasMany(OrderTransactions::class, 'i_order_id')->where('e_order_type', 'Vector');
    }

    public function design_files() {
        return $this->hasOne(OrderDesignFiles::class, 'i_rel_id')->where('e_rel_type', 'Vector')->orderBy('created_at', 'desc');
    }

    public function past_design_files() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id')->where('e_rel_type', 'Vector')->orderBy('created_at', 'desc');
    }

    public function additional_cost_approved_by() {
        return $this->belongsTo(Admin::class, 'i_additional_cost_approved_by');
    }

    public function order_logs() {
        return $this->hasMany(OrderLogs::class, 'i_order_id')->where('e_rel_type', 'Vector Order')->orderBy('created_at', 'desc');
    }

    public function getPaidAmount() {
        $transactions = $this->payment_transaction->where('v_transaction_status', 'Approved');
        $paidAmout = 0;
        foreach ($transactions as $key => $value) {
            $paidAmout += $value->v_transaction_amount;
        }

        return $paidAmout;
    }

    protected static function boot() {
        parent::boot();

        static::deleting(function($record) {
            $record->order_detail->delete();

            $page = 'VectorOrder';
            if ($record->e_request_type == 'Get A Quote') {
                $page = 'VectorQuote';
            }
            \App\Models\OrderComments::where('i_order_id', $record->id)->where('e_page', $page);
            \App\Models\Notifications::where('i_order_id', $record->id)->where('e_rel_type', 'Vector Order');
        });
    }

}
