<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemWideParts extends Model
{
    public function teamPricing()
    {
        return $this->hasOne(TeamPricing::class, 'system_wide_part_id');
    }

    public function getPricingForTeam($teamId)
    {
        return $this->teamPricing()->where('team_id', $teamId)->first();
    }

    public function team()
    {
        return $this->belongsToMany(Team::class, 'team_pricings', 'system_wide_part_id', 'team_id')
            ->withPivot('multiplier', 'static_price', 'team_price')
            ->withTimestamps();
    }
}
