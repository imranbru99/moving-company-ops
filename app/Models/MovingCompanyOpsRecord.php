<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovingCompanyOpsRecord extends Model
{
    protected $table = 'b0874_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'desk_note', 'owner_name', 'channel_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2'];
}
