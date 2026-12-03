<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRentalOpsCrew extends Model
{
    protected $table = 'b0881_crew';

    protected $fillable = ['phone_no', 'hours_week', 'active_crew', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
