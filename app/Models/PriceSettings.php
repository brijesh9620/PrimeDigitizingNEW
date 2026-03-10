<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PriceSettings extends Model {
    use SoftDeletes;

 	protected $table = 'price_settings';
    // public $timestamps = false;
    
}
