<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBusinessManagerCash extends Model
{
    protected $table = 'b0920_cash';

    protected $fillable = ['reference_code', 'chase_on', 'approved_flag', 'money_note', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'paid_amount' => 'decimal:2'];
}
