<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBusinessManagerParty extends Model
{
    protected $table = 'b0920_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'account_note', 'location_name', 'source_name'];

    protected $casts = [];
}
