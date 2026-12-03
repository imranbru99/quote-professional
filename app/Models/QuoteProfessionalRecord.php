<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteProfessionalRecord extends Model
{
    protected $table = 'b0632_record';

    protected $fillable = ['quote_no', 'prospect_name', 'margin_pct', 'fee_amount', 'reference_code', 'priority_band'];

    protected $casts = ['fee_amount' => 'decimal:2'];
}
