<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class VectorOrderDetail extends Model {
	use SoftDeletes;
 	protected $table = 'vector_order_detail';
    protected $fillable = ['updated_at'];
    public $timestamps = true;
}