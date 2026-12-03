<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBusinessManagerDiary extends Model
{
    protected $table = 'b0920_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'witness_name', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
