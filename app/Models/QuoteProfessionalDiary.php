<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteProfessionalDiary extends Model
{
    protected $table = 'b0632_diary';

    protected $fillable = ['location_name', 'attachment_ref', 'cost_impact', 'diary_note', 'happened_on', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
