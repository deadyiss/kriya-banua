<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_regions_and_combined_catalog_filters_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Beranda publik (FR-11, FR-13)
        $this->get('/')->assertOk()->assertSee('Kriya')->assertSee('Jelajahi 13 Daerah');

        // Halaman 13 Kabupaten/Kota (FR-13)
        $this->get('/jelajahi-daerah')
            ->assertOk()
            ->assertSee('Kota Banjarmasin')
            ->assertSee('Kabupaten Tanah Bumbu')
            ->assertSee('Kabupaten Hulu Sungai Utara');

        // Filter gabungan kategori + daerah + kata kunci (FR-12)
        $this->get('/katalog?q=Sasirangan&category=kain-dan-sasirangan&region=kota-banjarmasin')
            ->assertOk()
            ->assertSee('Kain Sasirangan Motif Gigi Haruan');

        // Detail wilayah Jelajahi Daerah
        $this->get('/jelajahi-daerah/kabupaten-tanah-bumbu')
            ->assertOk()
            ->assertSee('Tenun Pagatan');
    }
}
