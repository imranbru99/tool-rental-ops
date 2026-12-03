<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRentalOpsRecord extends Model
{
    protected $table = 'b0881_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'desk_note', 'window_end', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime'];
}
