<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRentalOpsCash extends Model
{
    protected $table = 'b0881_cash';

    protected $fillable = ['currency_code', 'late_fee', 'net_amount', 'tax_amount', 'method_name', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
