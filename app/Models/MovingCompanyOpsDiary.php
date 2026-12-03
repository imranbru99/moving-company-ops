<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovingCompanyOpsDiary extends Model
{
    protected $table = 'b0874_diary';

    protected $fillable = ['location_name', 'entry_body', 'minutes_spent', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['public_flag' => 'boolean'];
}
