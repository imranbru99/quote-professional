<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteProfessionalCrew extends Model
{
    protected $table = 'b0632_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'hours_week', 'station_name', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
