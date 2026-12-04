<?php

namespace Tests\Unit;

use App\Services\ShippingService;
use Tests\TestCase;

class ShippingServiceTest extends TestCase
{
    public function test_three_manual_shipping_scenarios_match_report_table_3_4(): void
    {
        $service = app(ShippingService::class);

        // Skenario 1: Dalam Kota Banjarmasin (Kampung Melayu -> Kayu Tangi), W = 450 g
        $s1 = $service->calculate(-3.3167, 114.6006, -3.2951, 114.5889, 450);
        $this->assertSame(2.73, $s1['distance_km']);
        $this->assertSame(1, $s1['billable_kg']);
        $this->assertSame(1365, $s1['distance_cost']);
        $this->assertSame(4000, $s1['weight_cost']);
        $this->assertSame(13365, $s1['shipping_cost']);

        // Skenario 2: Antarkabupaten Kalsel (Amuntai HSU -> Banjarbaru), W = 1350 g
        $s2 = $service->calculate(-2.4177, 115.2494, -3.4404, 114.8308, 1350);
        $this->assertSame(122.85, $s2['distance_km']);
        $this->assertSame(2, $s2['billable_kg']);
        $this->assertSame(53428, $s2['distance_cost']);
        $this->assertSame(8000, $s2['weight_cost']);
        $this->assertSame(69428, $s2['shipping_cost']);

        // Skenario 3: Luar Kalsel / Antarpulau (Martapura -> Surabaya), W = 2200 g
        $s3 = $service->calculate(-3.4106, 114.8458, -7.2575, 112.7521, 2200);
        $this->assertSame(486.5, $s3['distance_km']);
        $this->assertSame(3, $s3['billable_kg']);
        $this->assertSame(107975, $s3['distance_cost']);
        $this->assertSame(12000, $s3['weight_cost']);
        $this->assertSame(127975, $s3['shipping_cost']);
    }
}
