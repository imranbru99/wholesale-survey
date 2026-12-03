<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleSurveyRecord extends Model
{
    protected $table = 'b0807_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'quantity_count', 'tax_amount', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
