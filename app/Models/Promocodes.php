<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promocodes extends Model {
    use SoftDeletes;

 	protected $table = 'promocodes';
    // public $timestamps = false;
    
}
