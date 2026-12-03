<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteProfessionalCash extends Model
{
    protected $table = 'b0632_cash';

    protected $fillable = ['money_title', 'money_state', 'currency_code', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
