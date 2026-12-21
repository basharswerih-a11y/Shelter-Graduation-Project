<?php

namespace App\Support;

use App\Models\Facility;
use App\Models\Family;

class FacilityCapacity
{
    public static function occupied(Facility $facility, ?int $excludeFamilyId = null): int
    {
        $families = Family::query()
            ->where('facility_id', $facility->id)
            ->whereHas('latestArrival', function ($query) {
                $query->where('type', 'وصول');
            })
            ->withCount('individuals');

        if ($excludeFamilyId !== null) {
            $families->where('id', '!=', $excludeFamilyId);
        }

        return (int) $families->get()->sum('individuals_count');
    }

    public static function familyIsInside(Family $family): bool
    {
        $latest = $family->latestArrival()->first();
        return $latest !== null && $latest->type === 'وصول';
    }

    public static function canFit(Facility $facility, int $additionalPeople, ?int $excludeFamilyId = null): bool
    {
        if ($facility->capacity === null || (int) $facility->capacity <= 0) {
            return true;
        }

        return self::occupied($facility, $excludeFamilyId) + $additionalPeople <= (int) $facility->capacity;
    }

    public static function displayStatus(Facility $facility, int $occupied): string
    {
        if ($facility->status === 'تحت الصيانة') {
            return 'تحت الصيانة';
        }

        return $facility->capacity !== null && (int) $facility->capacity > 0 && $occupied >= (int) $facility->capacity
            ? 'ممتلئ'
            : 'نشط';
    }
}
