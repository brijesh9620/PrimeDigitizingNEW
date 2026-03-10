<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MonthlyPaymentInvoice extends Model {

    protected $table = 'monthly_payment_invoice';
    public $timestamps = false;
}
