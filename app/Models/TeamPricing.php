<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamPricing extends Model
{
    protected $fillable = [
        'team_id',
        'system_wide_part_id',
        'multiplier',
        'static_price',
        'team_price',
    ];
}
