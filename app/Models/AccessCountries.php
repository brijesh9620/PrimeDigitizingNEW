<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccessCountries extends Model {

    protected $table = 'site_access_countries';

    public function countries() {
        return $this->belongsTo(Countries::class, 'country_id', 'country_id');
    }

}

?>