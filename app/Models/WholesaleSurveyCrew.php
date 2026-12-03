<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleSurveyCrew extends Model
{
    protected $table = 'b0807_crew';

    protected $fillable = ['badge_code', 'emergency_name', 'shift_name', 'hours_week', 'active_crew', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
