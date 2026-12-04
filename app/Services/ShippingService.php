<?php

namespace App\Services;

class ShippingService
{
    /**
     * Rumus Haversine sesuai Subbab 2.2.5 & 3.3.2 (dibulatkan 2 desimal dalam km).
     */
    public function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $radius = (float) config('shipping.earth_radius_km', 6371.0);
        $p1 = deg2rad($lat1);
        $p2 = deg2rad($lat2);
        $dp = deg2rad($lat2 - $lat1);
        $dl = deg2rad($lon2 - $lon1);

        $a = sin($dp / 2) ** 2 + cos($p1) * cos($p2) * sin($dl / 2) ** 2;
        $c = 2 * asin(min(1.0, sqrt($a)));

        return round($radius * $c, 2);
    }

    /**
     * Menghitung ongkos kirim berjenjang berbatas atas + berat sesuai Tabel 3.4 & FR-18.
     *
     * @return array{distance_km: float, billable_kg: int, base_cost: int, distance_cost: int, weight_cost: int, shipping_cost: int}
     */
    public function calculate(float $originLat, float $originLon, float $destLat, float $destLon, int $totalWeightGram): array
    {
        $distanceKm = $this->haversineKm($originLat, $originLon, $destLat, $destLon);
        return $this->costFromDistance($distanceKm, $totalWeightGram);
    }

    /**
     * @return array{distance_km: float, billable_kg: int, base_cost: int, distance_cost: int, weight_cost: int, shipping_cost: int}
     */
    public function costFromDistance(float $distanceKm, int $totalWeightGram): array
    {
        $baseRate = (int) config('shipping.base_rate', 8000);
        $firstTierKm = (int) config('shipping.first_tier_km', 100);
        $firstTierRate = (int) config('shipping.first_tier_rate_per_km', 500);
        $nextTierRate = (int) config('shipping.next_tier_rate_per_km', 150);
        $maxDistanceCost = (int) config('shipping.max_distance_cost', 120000);
        $ratePerKg = (int) config('shipping.rate_per_kg', 4000);

        $billableKg = max(1, (int) ceil($totalWeightGram / 1000));

        if ($distanceKm <= $firstTierKm) {
            $distanceCost = (int) round($distanceKm * $firstTierRate);
        } else {
            $rawDistanceCost = (int) round(($firstTierKm * $firstTierRate) + (($distanceKm - $firstTierKm) * $nextTierRate));
            $distanceCost = min($maxDistanceCost, $rawDistanceCost);
        }

        $weightCost = $billableKg * $ratePerKg;
        $totalShipping = $baseRate + $distanceCost + $weightCost;

        return [
            'distance_km' => round($distanceKm, 2),
            'billable_kg' => $billableKg,
            'base_cost' => $baseRate,
            'distance_cost' => $distanceCost,
            'weight_cost' => $weightCost,
            'shipping_cost' => $totalShipping,
        ];
    }
}
