<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleSurveySupply extends Model
{
    protected $table = 'b0807_supply';

    protected $fillable = ['sku_code', 'preferred', 'min_order', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
