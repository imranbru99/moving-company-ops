<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovingCompanyOpsParty extends Model
{
    protected $table = 'b0874_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'credit_ok', 'account_note'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean'];
}
