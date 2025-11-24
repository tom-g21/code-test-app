<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignParts extends Model
{
    protected $fillable = [
        'user_id',
        'system_wide_part_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function systemWidePart(): BelongsTo
    {
        return $this->belongsTo(SystemWideParts::class);
    }
}
