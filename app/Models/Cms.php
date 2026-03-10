<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Cms extends Model
{
	use SoftDeletes;
 	protected $table = 'cms';
    protected $fillable = ['updated_at'];
    public $timestamps = true;
}