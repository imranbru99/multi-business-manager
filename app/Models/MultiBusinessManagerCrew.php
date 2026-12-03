<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBusinessManagerCrew extends Model
{
    protected $table = 'b0920_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'hourly_rate', 'phone_no', 'hired_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
