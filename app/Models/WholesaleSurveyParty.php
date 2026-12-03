<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleSurveyParty extends Model
{
    protected $table = 'b0807_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'window_start', 'window_end', 'condition_note'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
