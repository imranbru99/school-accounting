<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAccountingParty extends Model
{
    protected $table = 'b0351_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'open_balance', 'credit_ok'];

    protected $casts = ['enrolled_on' => 'date', 'open_balance' => 'decimal:2', 'credit_ok' => 'boolean'];
}
