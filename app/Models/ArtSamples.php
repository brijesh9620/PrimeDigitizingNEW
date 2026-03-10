<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArtSamples extends Model {
	
	use SoftDeletes;

	protected $table = 'art_samples';    
	protected $dates = ['deleted_at'];
}