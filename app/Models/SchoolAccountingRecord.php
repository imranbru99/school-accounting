<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAccountingRecord extends Model
{
    protected $table = 'b0351_record';

    protected $fillable = ['student_code', 'course_name', 'fee_balance', 'handler_name', 'tax_amount', 'condition_note'];

    protected $casts = ['fee_balance' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
