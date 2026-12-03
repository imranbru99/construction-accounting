<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAccountingCash extends Model
{
    protected $table = 'b0231_cash';

    protected $fillable = ['payer_name', 'due_on', 'money_state', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
