<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\Role as RoleEnum;
class Role extends Model
{
    protected $fillable = ['name'];

    protected $casts = [
        'name' => RoleEnum::class
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
