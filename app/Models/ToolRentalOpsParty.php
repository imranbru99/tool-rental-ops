<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRentalOpsParty extends Model
{
    protected $table = 'b0881_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'priority_band', 'balance_due'];

    protected $casts = ['open_balance' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
