<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Animal extends Model
{
    public function donations(): BelongsToMany
    {
        return $this->belongsToMany(Donation::class);
    }
}
