<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBusinessManagerSupply extends Model
{
    protected $table = 'b0920_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'lead_days', 'preferred', 'min_order'];

    protected $casts = ['preferred' => 'boolean'];
}
