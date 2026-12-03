<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRentalOpsSupply extends Model
{
    protected $table = 'b0881_supply';

    protected $fillable = ['warehouse_name', 'tax_number', 'last_cost', 'preferred', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
