<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SampleArtOrders extends Model {
 	protected $table = 'sample_art_orders';
    public $timestamps = false;

    public function customer(){
        return $this->belongsTo(Customers::class, 'i_customer_id');
    }

    public function sample_art(){
        return $this->belongsTo(ArtSamples::class, 'i_sample_art_id');
    }
}
