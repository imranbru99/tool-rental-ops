<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRentalOpsDiary extends Model
{
    protected $table = 'b0881_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'cost_impact', 'follow_up_on', 'closed_flag', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
