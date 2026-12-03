<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteProfessionalParty extends Model
{
    protected $table = 'b0632_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'money_amount', 'handler_name', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
