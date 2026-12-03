<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippingZone extends Model
{
    use HasFactory, HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'name_ne',
        'name_en',
        'slug',
        'districts',
        'base_rate',
        'free_shipping_threshold',
        'estimated_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'districts' => 'array',
            'base_rate' => 'float',
            'free_shipping_threshold' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public static function resolveForDistrict(string $district): ?self
    {
        $normalized = mb_strtolower(trim($district));

        $zones = self::where('is_active', true)->get();

        foreach ($zones as $zone) {
            $districts = array_map(fn ($d) => mb_strtolower(trim((string) $d)), $zone->districts ?? []);
            if (in_array($normalized, $districts, true)) {
                return $zone;
            }
        }

        return $zones->firstWhere('slug', 'outside-valley') ?? $zones->first();
    }

    public function calculateShipping(float $subtotal): float
    {
        $threshold = $this->free_shipping_threshold ?? (float) config('pustaksansar.free_shipping_threshold', 1500);
        if ($threshold > 0 && $subtotal >= $threshold) {
            return 0.0;
        }

        return (float) $this->base_rate;
    }
}
