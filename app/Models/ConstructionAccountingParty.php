<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAccountingParty extends Model
{
    protected $table = 'b0231_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'quantity_count', 'money_amount', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
