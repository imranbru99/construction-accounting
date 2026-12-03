<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAccountingCrew extends Model
{
    protected $table = 'b0231_crew';

    protected $fillable = ['role_title', 'phone_no', 'hired_on', 'skill_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
