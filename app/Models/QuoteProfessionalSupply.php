<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteProfessionalSupply extends Model
{
    protected $table = 'b0632_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'lead_days', 'contact_name', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
