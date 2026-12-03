<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    /**
     * @return Collection<int, static>
     */
    public static function earnedForDonationTotal(float $donationTotal): Collection
    {
        $remainingAmountInCents = (int) round($donationTotal * 100);
        $animals = static::query()
            ->where('value', '>', 0)
            ->orderByDesc('value')
            ->orderBy('id')
            ->get();

        foreach ($animals as $animal) {
            $fishValueInCents = (int) $animal->value * 100;
            $animal->quantity = intdiv($remainingAmountInCents, $fishValueInCents);
            $remainingAmountInCents %= $fishValueInCents;
        }

        return $animals;
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
