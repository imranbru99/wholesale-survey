<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleSurveyCash extends Model
{
    protected $table = 'b0807_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'tax_amount', 'method_name', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
