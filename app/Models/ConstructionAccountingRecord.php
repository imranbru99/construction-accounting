<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAccountingRecord extends Model
{
    protected $table = 'b0231_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'channel_name', 'handler_name', 'external_ref'];

    protected $casts = [];
}
