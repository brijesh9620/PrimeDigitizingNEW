<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DesignSettings extends Model {
    use SoftDeletes;

 	protected $table = 'design_settings';
    protected $fillable = ['updated_at'];
    // public $timestamps = false;
    
}
