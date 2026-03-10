<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArtVectors extends Model {

	use SoftDeletes;

	protected $table = 'art_vectors';
	protected $dates = ['deleted_at'];
}
