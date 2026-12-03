<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAccountingDiary extends Model
{
    protected $table = 'b0351_diary';

    protected $fillable = ['owner_name', 'location_name', 'witness_name', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
