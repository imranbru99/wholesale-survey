<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleSurveyDiary extends Model
{
    protected $table = 'b0807_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'entry_body', 'minutes_spent', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
