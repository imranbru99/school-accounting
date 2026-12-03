<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAccountingCash extends Model
{
    protected $table = 'b0351_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'approved_flag', 'issued_on', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'approved_flag' => 'boolean', 'issued_on' => 'date'];
}
