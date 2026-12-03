<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBusinessManagerRecord extends Model
{
    protected $table = 'b0920_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'location_name', 'handler_name', 'balance_due'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
