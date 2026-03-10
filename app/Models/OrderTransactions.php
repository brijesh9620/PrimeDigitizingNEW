<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderTransactions extends Model {
 	protected $table = 'order_transactions';
    public $timestamps = false;

    public function customer(){
        return $this->belongsTo(Orders::class, 'i_order_id');
    }
    
}
