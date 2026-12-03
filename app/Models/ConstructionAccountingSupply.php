<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAccountingSupply extends Model
{
    protected $table = 'b0231_supply';

    protected $fillable = ['item_name', 'last_cost', 'preferred', 'contact_name', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
