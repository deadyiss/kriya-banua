<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Region;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed 13 Kabupaten & Kota Kalimantan Selatan (sesuai Tabel 2.3 Laporan)
        $regionsData = [
            ['Kota Banjarmasin', 'kota', 'Sentra kain sasirangan tradisional di kawasan Kampung Melayu yang tercatat sebagai Kekayaan Intelektual Komunal Kalimantan Selatan.'],
            ['Kota Banjarbaru', 'kota', 'Sentra inovasi kain sasirangan bordir dan kriya kreatif binaan Dekranasda Kota Banjarbaru.'],
            ['Kabupaten Banjar', 'kabupaten', 'Pusat kerajinan perhiasan intan, perak, batu permata, dan berlian Banjar di kawasan Martapura.'],
            ['Kabupaten Barito Kuala', 'kabupaten', 'Sentra anyaman purun tikus rawa gambut yang diolah menjadi tas tangan, topi, dan wadah ramah lingkungan.'],
            ['Kabupaten Tapin', 'kabupaten', 'Sentra kerajinan tikar purun lipat dan bakul anyaman tradisional masyarakat Rantau dan Margasari.'],
            ['Kabupaten Hulu Sungai Selatan', 'kabupaten', 'Penghasil anyaman purun rawa dan kain sasirangan bermotif lokal khas Kandangan.'],
            ['Kabupaten Hulu Sungai Tengah', 'kabupaten', 'Sentra kerajinan tas anyaman bambu halus dan sasirangan khas Barabai di kaki Pegunungan Meratus.'],
            ['Kabupaten Hulu Sungai Utara', 'kabupaten', 'Sentra besar kerajinan anyaman purun, rotan, dan eceng gondok Amuntai yang menembus pasar nasional dan ekspor.'],
            ['Kabupaten Balangan', 'kabupaten', 'Penghasil aneka anyaman serat alam, dompet, topi kriya, ikat pinggang, dan kain sasirangan Paringin.'],
            ['Kabupaten Tabalong', 'kabupaten', 'Sentra batik Tabalong bermotif Dayak Deah/Maanyan, kain sasirangan, dan anyaman purun Tanjung.'],
            ['Kabupaten Tanah Laut', 'kabupaten', 'Penghasil kriya cobek kayu ulin asli Desa Kandangan Lama dan kerajinan daun nipah Pelaihari.'],
            ['Kabupaten Tanah Bumbu', 'kabupaten', 'Sentra kain Tenun Pagatan bermotif ikat pakan pesisir yang bernilai sejarah dan budaya tinggi.'],
            ['Kabupaten Kotabaru', 'kabupaten', 'Penghasil batik sasirangan pesisir Kotabaru dengan ragam motif bahari Pulau Laut.'],
        ];

        $regions = [];
        foreach ($regionsData as [$name, $type, $desc]) {
            $slug = Str::slug($name);
            $regions[$slug] = Region::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'type' => $type, 'description' => $desc]
            );
        }

        // 2. Seed 6 Kategori Kerajinan
        $categoriesData = [
            'Kain dan Sasirangan',
            'Anyaman Purun dan Rotan',
            'Perhiasan dan Batu Permata',
            'Tenun Tradisional',
            'Kerajinan Kayu dan Bambu',
            'Tas dan Aksesori Kriya',
        ];
        $categories = [];
        foreach ($categoriesData as $cName) {
            $slug = Str::slug($cName);
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $cName]
            );
        }

        $defaultPassword = Hash::make('password123');

        // 3. Seed Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@kriyabanua.test'],
            [
                'name' => 'Admin Kriya Banua',
                'password' => $defaultPassword,
                'role' => 'admin',
                'phone' => '08115000100',
                'is_active' => true,
            ]
        );

        // 4. Seed Akun Pembeli + Buku Alamat Bertitik Peta (3 skenario uji Tabel 3.4!)
        $buyer = User::updateOrCreate(
            ['email' => 'pembeli@kriyabanua.test'],
            [
                'name' => 'Dhea Arimbi',
                'password' => $defaultPassword,
                'role' => 'buyer',
                'phone' => '081251002200',
                'is_active' => true,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $buyer->id, 'recipient_name' => 'Dhea Arimbi (Rumah Banjarmasin)'],
            [
                'phone' => '081251002200',
                'full_address' => 'Jl. Brigjen H. Hasan Basry, Kayu Tangi, Banjarmasin Utara, Kota Banjarmasin',
                'latitude' => -3.2951000,
                'longitude' => 114.5889000,
                'is_default' => true,
            ]
        );
        Address::updateOrCreate(
            ['user_id' => $buyer->id, 'recipient_name' => 'Dhea Arimbi (Asrama Banjarbaru)'],
            [
                'phone' => '081251002200',
                'full_address' => 'Jl. A. Yani Km 35, Loktabat Utara, Kota Banjarbaru',
                'latitude' => -3.4404000,
                'longitude' => 114.8308000,
                'is_default' => false,
            ]
        );
        Address::updateOrCreate(
            ['user_id' => $buyer->id, 'recipient_name' => 'Kerabat Surabaya (Uji Luar Pulau)'],
            [
                'phone' => '081330004400',
                'full_address' => 'Jl. Dharmawangsa No. 21, Gubeng, Kota Surabaya, Jawa Timur',
                'latitude' => -7.2575000,
                'longitude' => 112.7521000,
                'is_default' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembeli2@kriyabanua.test'],
            [
                'name' => 'Budi Santoso',
                'password' => $defaultPassword,
                'role' => 'buyer',
                'phone' => '081348009900',
                'is_active' => true,
            ]
        );

        // 5. Seed 6 Toko Verified + 1 Toko Pending + 1 Toko Rejected (untuk uji FR-04)
        $verifiedStoresSpec = [
            [
                'email' => 'sasirangan@kriyabanua.test',
                'owner' => 'H. Ahmad Syukri',
                'store' => 'Sasirangan Kampung Melayu',
                'region' => 'kota-banjarmasin',
                'address' => 'Jl. Seberang Masjid No. 14, Kampung Melayu, Banjarmasin Tengah',
                'lat' => -3.3167000,
                'lng' => 114.6006000,
                'desc' => 'Perajin kain sasirangan tulis dan celup pewarna alam generasi ketiga di Kampung Melayu.',
            ],
            [
                'email' => 'purunhsu@kriyabanua.test',
                'owner' => 'Hj. Norhalimah',
                'store' => 'Anyaman Rawa Amuntai',
                'region' => 'kabupaten-hulu-sungai-utara',
                'address' => 'Jl. Polder Alabio No. 8, Sungai Malang, Amuntai Tengah, HSU',
                'lat' => -2.4177000,
                'lng' => 115.2494000,
                'desc' => 'Kelompok perajin anyaman purun, rotan, dan eceng gondok binaan daerah rawa HSU.',
            ],
            [
                'email' => 'martapura@kriyabanua.test',
                'owner' => 'M. Zaini Permata',
                'store' => 'Galeri Permata Cahaya Martapura',
                'region' => 'kabupaten-banjar',
                'address' => 'Pertokoan Cahaya Bumi Selamat Blok B-12, Martapura, Kab. Banjar',
                'lat' => -3.4106000,
                'lng' => 114.8458000,
                'desc' => 'Pengrajin perhiasan perak, kecubung Kalimantan, dan batu permata asli Martapura.',
            ],
            [
                'email' => 'pagatan@kriyabanua.test',
                'owner' => 'Siti Aminah Pagatan',
                'store' => 'Tenun Pagatan Pesisir',
                'region' => 'kabupaten-tanah-bumbu',
                'address' => 'Jl. Hasanuddin No. 32, Kelurahan Kota Pagatan, Kusan Hilir, Tanah Bumbu',
                'lat' => -3.6125000,
                'lng' => 115.9364000,
                'desc' => 'Rumah tenun tradisional kain sarung dan selendang Tenun Pagatan asli Tanah Bumbu.',
            ],
            [
                'email' => 'batola@kriyabanua.test',
                'owner' => 'Rahmawati Marabahan',
                'store' => 'Galeri Purun Barito Kuala',
                'region' => 'kabupaten-barito-kuala',
                'address' => 'Jl. Veteran No. 19, Marabahan, Kabupaten Barito Kuala',
                'lat' => -2.9822000,
                'lng' => 114.7647000,
                'desc' => 'Pengrajin tas tangan dan keranjang purun tikus ramah lingkungan khas lahan gambut Batola.',
            ],
            [
                'email' => 'ulin@kriyabanua.test',
                'owner' => 'Ardiansyah Ulin',
                'store' => 'Kriya Kayu & Bambu Banua',
                'region' => 'kabupaten-tanah-laut',
                'address' => 'Desa Kandangan Lama RT 04, Panyipatan, Kabupaten Tanah Laut',
                'lat' => -3.9182000,
                'lng' => 114.6295000,
                'desc' => 'Perajin peralatan dapur kayu ulin, anyaman bambu, dan cendera mata khas Banua.',
            ],
        ];

        $stores = [];
        foreach ($verifiedStoresSpec as $sp) {
            $u = User::updateOrCreate(
                ['email' => $sp['email']],
                [
                    'name' => $sp['owner'],
                    'password' => $defaultPassword,
                    'role' => 'seller',
                    'phone' => '081250001122',
                    'is_active' => true,
                ]
            );
            $stores[] = Store::updateOrCreate(
                ['user_id' => $u->id],
                [
                    'region_id' => $regions[$sp['region']]->id,
                    'name' => $sp['store'],
                    'description' => $sp['desc'],
                    'address' => $sp['address'],
                    'latitude' => $sp['lat'],
                    'longitude' => $sp['lng'],
                    'status' => 'verified',
                    'rejection_reason' => null,
                    'verified_at' => now(),
                ]
            );
        }

        // Toko Pending (menunggu verifikasi admin)
        $uPending = User::updateOrCreate(
            ['email' => 'pending@kriyabanua.test'],
            ['name' => 'Rusdi Perajin Baru', 'password' => $defaultPassword, 'role' => 'seller', 'phone' => '081250007788', 'is_active' => true]
        );
        Store::updateOrCreate(
            ['user_id' => $uPending->id],
            [
                'region_id' => $regions['kabupaten-tapin']->id,
                'name' => 'Purun Lestari Tapin',
                'description' => 'Kelompok pengrajin tikar purun dan bakul Rantau yang baru mendaftar.',
                'address' => 'Jl. Brigjen H. Hasan Basry Km 3, Rantau, Kabupaten Tapin',
                'latitude' => -2.9425000,
                'longitude' => 115.1461000,
                'status' => 'pending',
            ]
        );

        // Toko Rejected (untuk demo alasan penolakan & ajukan ulang FR-04)
        $uRejected = User::updateOrCreate(
            ['email' => 'ditolak@kriyabanua.test'],
            ['name' => 'Fauzi Kriya', 'password' => $defaultPassword, 'role' => 'seller', 'phone' => '081250008899', 'is_active' => true]
        );
        Store::updateOrCreate(
            ['user_id' => $uRejected->id],
            [
                'region_id' => $regions['kota-banjarbaru']->id,
                'name' => 'Sanggar Bordir Uji Coba',
                'description' => 'Pengajuan awal belum mencantumkan alamat bengkel lengkap.',
                'address' => 'Banjarbaru Selatan',
                'latitude' => -3.4521000,
                'longitude' => 114.8210000,
                'status' => 'rejected',
                'rejection_reason' => 'Alamat bengkel kerajinan masih terlalu umum dan titik peta belum tepat pada lokasi usaha.',
            ]
        );

        // 6. Buat sampul SVG berwarna di storage/app/public/seed/ agar setiap kartu punya gambar nyata
        $palette = [
            ['#12355B', '#FF7A59', 'SASIRANGAN'],
            ['#9A3412', '#FDE68A', 'ANYAMAN PURUN'],
            ['#1D5B94', '#BFDBFE', 'PERMATA BANJAR'],
            ['#065F46', '#A7F3D0', 'TENUN PAGATAN'],
            ['#78350F', '#FED7AA', 'KRIYA ULIN & BAMBU'],
            ['#4C1D95', '#DDD6FE', 'TAS & AKSESORI'],
        ];
        Storage::disk('public')->makeDirectory('seed');
        $seedPaths = [];
        foreach ($palette as $idx => [$bgHex, $accHex, $tag]) {
            $relPath = "seed/kriya-cover-{$idx}.svg";
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 420">
  <rect width="420" height="420" fill="{$bgHex}"/>
  <circle cx="80" cy="80" r="130" fill="{$accHex}" fill-opacity="0.22"/>
  <circle cx="350" cy="340" r="150" fill="{$accHex}" fill-opacity="0.26"/>
  <polygon points="210,55 345,210 210,365 75,210" fill="none" stroke="{$accHex}" stroke-width="5" stroke-opacity="0.55"/>
  <rect x="45" y="168" width="330" height="84" rx="14" fill="#FFFFFF" fill-opacity="0.95"/>
  <text x="210" y="205" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="20" fill="{$bgHex}">{$tag}</text>
  <text x="210" y="231" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-weight="600" font-size="13" fill="#566174">Kriya Asli Kalimantan Selatan</text>
</svg>
SVG;
            Storage::disk('public')->put($relPath, $svg);
            $seedPaths[] = $relPath;
        }

        // 7. Seed >= 114 Produk Kerajinan Terdistribusi di Seluruh 13 Kabupaten/Kota (NFR-01 >= 100 produk!)
        if (Product::count() >= 105) {
            return;
        }

        $regionKeys = array_keys($regions);
        $catKeys = array_keys($categories);

        $templates = [
            ['Kain Sasirangan Motif Gigi Haruan', 'kain-dan-sasirangan', 'kota-banjarmasin', 185000, 450, 0],
            ['Kemeja Sasirangan Bordir Eksklusif', 'kain-dan-sasirangan', 'kota-banjarbaru', 265000, 400, 0],
            ['Selendang Sasirangan Pewarna Alam Gambir', 'kain-dan-sasirangan', 'kabupaten-hulu-sungai-selatan', 145000, 280, 0],
            ['Batik Motif Dayak & Sasirangan Tanjung', 'kain-dan-sasirangan', 'kabupaten-tabalong', 210000, 420, 0],
            ['Kain Batik Sasirangan Bahari Pulau Laut', 'kain-dan-sasirangan', 'kabupaten-kotabaru', 195000, 430, 0],
            ['Tas Tangan Anyaman Purun Tikus Alami', 'anyaman-purun-dan-rotan', 'kabupaten-barito-kuala', 95000, 350, 1],
            ['Tikar Purun Lipat Motif Tradisional 120x180', 'anyaman-purun-dan-rotan', 'kabupaten-tapin', 110000, 900, 1],
            ['Keranjang Rotan & Eceng Gondok Amuntai', 'anyaman-purun-dan-rotan', 'kabupaten-hulu-sungai-utara', 145000, 675, 1],
            ['Topi Pantai Anyaman Serat Purun Paringin', 'tas-dan-aksesori-kriya', 'kabupaten-balangan', 65000, 220, 5],
            ['Tas Selempang Anyaman Bambu Meratus', 'kerajinan-kayu-dan-bambu', 'kabupaten-hulu-sungai-tengah', 135000, 380, 4],
            ['Cincin Perak Batu Kecubung Ungu Martapura', 'perhiasan-dan-batu-permata', 'kabupaten-banjar', 450000, 120, 2],
            ['Gelang Manik & Batu Akik Kalimantan', 'perhiasan-dan-batu-permata', 'kabupaten-banjar', 175000, 150, 2],
            ['Sarung Tenun Pagatan Motif Bugis Pesisir', 'tenun-tradisional', 'kabupaten-tanah-bumbu', 320000, 550, 3],
            ['Syal Tenun Ikat Pagatan Benang Katun', 'tenun-tradisional', 'kabupaten-tanah-bumbu', 165000, 240, 3],
            ['Cobek & Ulekan Kayu Ulin Asli Diameter 22cm', 'kerajinan-kayu-dan-bambu', 'kabupaten-tanah-laut', 85000, 1400, 4],
            ['Dompet Etnik Kombinasi Purun & Sasirangan', 'tas-dan-aksesori-kriya', 'kota-banjarmasin', 78000, 190, 5],
        ];

        $editions = ['Seri Klasik', 'Edisi Pameran', 'Motif Pilihan', 'Karya Perajin Utama', 'Seri Pewarna Alam', 'Koleksi Banua', 'Seri Unggulan'];

        $counter = 0;
        foreach ($editions as $eIdx => $edition) {
            foreach ($templates as $tIdx => [$baseName, $catSlug, $regSlug, $basePrice, $weight, $imgIdx]) {
                $counter++;
                $store = $stores[($counter - 1) % count($stores)];
                // Variasi harga & stok; buat 3 produk berstok 0 untuk menguji FR-09
                $price = $basePrice + ($eIdx * 5000);
                $stock = ($counter % 37 === 0) ? 0 : (($counter % 15) + 3);

                $product = Product::create([
                    'store_id' => $store->id,
                    'category_id' => $categories[$catSlug]->id,
                    'region_id' => $regions[$regSlug]->id,
                    'name' => "{$baseName} — {$edition} #{$counter}",
                    'description' => "{$baseName} ({$edition}) merupakan produk kerajinan tangan asli dari {$regions[$regSlug]->name}. Dikerjakan langsung oleh perajin lokal dengan pengawasan mutu bahan baku, cocok untuk pemakaian harian, koleksi kriya nusantara, maupun cendera mata khas Kalimantan Selatan.",
                    'price' => $price,
                    'stock' => $stock,
                    'weight_gram' => $weight,
                    'is_active' => true,
                ]);

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $seedPaths[$imgIdx],
                    'is_primary' => true,
                ]);

                if ($counter <= 12) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $seedPaths[($imgIdx + 1) % count($seedPaths)],
                        'is_primary' => false,
                    ]);
                }
            }
        }
    }
}
