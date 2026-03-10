<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Orders extends Model {

    use SoftDeletes;

    protected $table = 'orders';
    protected $fillable = ['updated_at'];
    public $timestamps = true;

    public function customer() {
        return $this->belongsTo(Customers::class, 'i_customer_id');
    }

    public function designer() {
        return $this->belongsTo(Admin::class, 'i_designer_id');
    }

    public function sampling_user() {
        return $this->belongsTo(Admin::class, 'sampling_user_id', 'id');
    }

    public function quality_control() {
        return $this->belongsTo(Admin::class, 'qc_id', 'id');
    }

    public function order_detail() {
        return $this->hasOne(OrderDetail::class, 'i_order_id');
    }

    public function order_status() {
        return $this->belongsTo(OrderStatus::class, 'i_order_status_id', 'id');
    }

    public function order_status_history() {
        return $this->hasMany(OrderStatusHistory::class, 'i_order_id', 'id')->orderBy('created_at', 'desc');
    }

    public function admin_user_time_tracking() {
        return $this->hasOne(AdminUserTimeTracking::class, 'order_id', 'id');
    }

    public function admin_users_time_tracking() {
        return $this->hasMany(AdminUserTimeTracking::class, 'order_id', 'id');
    }

    public function order_comments() {
        return $this->hasMany(OrderComments::class, 'i_order_id')->whereIn('e_page', ['Order', 'Quote']);
    }

    public function order_comments_record() {
        return $this->hasMany(OrderComments::class, 'i_order_id')->whereNotNull('i_adminuser_id')->where('e_read', '0');
    }

    public function payment_transaction() {
        return $this->hasMany(OrderTransactions::class, 'i_order_id')->where('e_order_type', 'Embroidery')->orderBy('created_at', 'desc');
    }

    public function design_files() {
        return $this->hasOne(OrderDesignFiles::class, 'i_rel_id')->orderBy('created_at', 'desc');
    }

    public function past_design_files() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id')->orderBy('created_at', 'desc');
    }

    public function designer_files() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id')->orderBy('created_at', 'desc');
    }

    public function additional_cost_approved_by() {
        return $this->belongsTo(Admin::class, 'i_additional_cost_approved_by');
    }

    public function order_logs() {
        return $this->hasMany(OrderLogs::class, 'i_order_id')->orderBy('created_at', 'desc');
    }

    public function order_queries() {
        return $this->hasMany(QrderQueries::class, 'i_order_id')->orderBy('created_at', 'desc');
    }

    public function getPaidAmount() {
        $transactions = $this->payment_transaction->where(['v_transaction_status' => 'Approved', 'is_for_sewout' => 0]);
        $paidAmount = 0;
        foreach ($transactions as $key => $value) {
            $paidAmount += $value->v_transaction_amount;
        }
        return $paidAmount;
    }

    public function order_design_file() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id', 'order_id')->where('e_approved', '1')->orderBy('id', 'desc');
    }

    public function order_detail_design_file() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id', 'id')->where('e_approved', '1')->orderBy('id', 'desc');
    }

    public function order_sample_file() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id', 'id')->where('e_approved', '1')->orderBy('id', 'desc');
    }

    public function orders_sample_file() {
        return $this->hasMany(OrderDesignFiles::class, 'i_rel_id', 'order_id')->where('e_approved', '1')->orderBy('id', 'desc');
    }

    public function order_payment_transaction() {
        return $this->hasMany(OrderTransactions::class, 'i_order_id')->where(['v_transaction_status' => 'Approved'])->orderBy('id', 'desc');
    }

    public function order_refund_transaction() {
        return $this->hasMany(OrderRefund::class, 'i_order_id')->where(['v_refund_status' => 'succeeded'])->orderBy('id', 'desc');
    }

    public function order_payment_detail() {
        return $this->hasMany(OrderTransactions::class, 'i_order_id')->where(['v_transaction_status' => 'Approved', 'is_for_sewout' => '0'])->orderBy('id', 'desc');
    }

    public function refund_transaction() {
        return $this->hasMany(OrderRefund::class, 'i_order_id');
    }

    public function design_setting_detail() {
        return $this->hasMany(DesignSettings::class, 'id', 'design_id');
    }

    public function my_order_detail() {
        return $this->hasOne(OrderDetail::class, 'i_order_id', 'order_id');
    }

    protected static function boot() {
        parent::boot();

        static::deleting(function($record) {
            $record->order_detail->delete();

            $page = 'Order';
            if ($record->e_request_type == 'Get A Quote') {
                $page = 'Quote';
            }
            \App\Models\OrderComments::where('i_order_id', $record->id)->where('e_page', $page)->delete();
            \App\Models\Notifications::where('i_order_id', $record->id)->delete();
        });
    }

}
