<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovingCompanyOpsCash extends Model
{
    protected $table = 'b0874_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'net_amount', 'tax_amount', 'paid_amount', 'method_name'];

    protected $casts = ['approved_flag' => 'boolean', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
