<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubBill extends Model
{
    protected $table = 'sub_bills';

    protected $fillable = ['subscriber', 'plan', 'next_on', 'amount'];

    protected $casts = ['next_on' => 'date', 'amount' => 'decimal:2'];
}
