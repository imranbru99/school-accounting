<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAccountingSupply extends Model
{
    protected $table = 'b0351_supply';

    protected $fillable = ['currency_code', 'pack_qty', 'last_cost', 'next_delivery', 'min_order', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
