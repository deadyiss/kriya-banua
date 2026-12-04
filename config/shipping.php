<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Tarif Ongkos Kirim Simulasi & Model Bisnis Marketplace
    |--------------------------------------------------------------------------
    | Sesuai Subbab 3.3.1 & 3.3.2 Laporan Project Besar:
    | Ongkir = T0 + BiayaJarakBerjenjang(d) + (ceil(W / 1000) * Tkg)
    */
    'earth_radius_km' => 6371.0,
    'base_rate' => (int) env('SHIPPING_BASE_RATE', 8000),
    'first_tier_km' => (int) env('SHIPPING_FIRST_TIER_KM', 100),
    'first_tier_rate_per_km' => (int) env('SHIPPING_FIRST_TIER_RATE', 500),
    'next_tier_rate_per_km' => (int) env('SHIPPING_NEXT_TIER_RATE', 150),
    'max_distance_cost' => (int) env('SHIPPING_MAX_DISTANCE_COST', 120000),
    'rate_per_kg' => (int) env('SHIPPING_RATE_PER_KG', 4000),

    // Simulasi komisi platform (5% dari subtotal produk) & batas waktu bayar (24 jam)
    'platform_fee_rate' => (float) env('MARKETPLACE_FEE_RATE', 0.05),
    'payment_expiry_hours' => (int) env('CHECKOUT_EXPIRY_HOURS', 24),
];
