<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAccountingDiary extends Model
{
    protected $table = 'b0231_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'happened_on', 'follow_up_on', 'closed_flag', 'severity'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
