<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovingCompanyOpsCrew extends Model
{
    protected $table = 'b0874_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'skill_name', 'review_on', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
