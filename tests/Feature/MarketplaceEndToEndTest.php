<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Checkout;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Region;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceEndToEndTest extends TestCase
{
    use RefreshDatabase;

    private Region $banjarmasin;
    private Region $hsu;
    private Category $catSasirangan;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->banjarmasin = Region::create([
            'name' => 'Kota Banjarmasin',
            'type' => 'kota',
            'slug' => 'kota-banjarmasin',
            'description' => 'Sentra kain sasirangan.',
        ]);

        $this->hsu = Region::create([
            'name' => 'Kabupaten Hulu Sungai Utara',
            'type' => 'kabupaten',
            'slug' => 'kabupaten-hulu-sungai-utara',
            'description' => 'Sentra anyaman purun dan rotan.',
        ]);

        $this->catSasirangan = Category::create([
            'name' => 'Kain dan Sasirangan',
            'slug' => 'kain-dan-sasirangan',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin@test.id',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_seller_registration_rejection_resubmission_and_verification_flow(): void
    {
        // FR-02: Registrasi penjual + titik toko di peta
        $res = $this->post('/daftar/penjual', [
            'name' => 'Perajin Uji',
            'email' => 'perajin@test.id',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'store_name' => 'Sanggar Sasirangan Uji',
            'store_description' => 'Kriya sasirangan tulis.',
            'region_id' => $this->banjarmasin->id,
            'address' => 'Kampung Melayu No. 1',
            'latitude' => -3.3167000,
            'longitude' => 114.6006000,
        ]);
        $res->assertRedirect(route('seller.dashboard'));

        $seller = User::where('email', 'perajin@test.id')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $seller->password)); // NFR-02 hashed
        $this->assertNotSame('password123', $seller->getRawOriginal('password'));

        $store = $seller->store;
        $this->assertSame('pending', $store->status);

        // Sebelum verified, penjual ditolak membuat produk (FR-04 -> HTTP 403)
        $this->actingAs($seller)->get(route('seller.products.create'))->assertForbidden();

        // Admin menolak disertai alasan wajib
        $this->actingAs($this->admin)->post(route('admin.stores.reject', $store), [
            'rejection_reason' => 'Titik koordinat peta belum sesuai lokasi bengkel sebenarnya.',
        ])->assertRedirect();

        $store->refresh();
        $this->assertSame('rejected', $store->status);
        $this->assertStringContainsString('Titik koordinat', (string) $store->rejection_reason);

        // Penjual memperbaiki data dan mengajukan ulang (rejected -> pending)
        $this->actingAs($seller)->put(route('seller.store.update'), [
            'name' => 'Sanggar Sasirangan Uji Revisi',
            'description' => 'Deskripsi lengkap.',
            'region_id' => $this->banjarmasin->id,
            'address' => 'Jl. Seberang Masjid No. 14, Kampung Melayu',
            'latitude' => -3.3167000,
            'longitude' => 114.6006000,
            'resubmit' => '1',
        ])->assertRedirect(route('seller.dashboard'));

        $store->refresh();
        $this->assertSame('pending', $store->status);

        // Admin menyetujui (pending -> verified)
        $this->actingAs($this->admin)->post(route('admin.stores.verify', $store))->assertRedirect();
        $store->refresh();
        $this->assertSame('verified', $store->status);
        $this->assertNull($store->rejection_reason);

        // Kini penjual dapat mengunggah produk multi-foto (FR-08, FR-25)
        Storage::fake('public');
        $this->actingAs($seller)->post(route('seller.products.store'), [
            'name' => 'Kain Sasirangan Gigi Haruan',
            'description' => 'Bahan katun halus 2 meter.',
            'category_id' => $this->catSasirangan->id,
            'region_id' => $this->banjarmasin->id,
            'price' => 185000,
            'stock' => 5,
            'weight_gram' => 450,
            'is_active' => '1',
            'images' => [
                UploadedFile::fake()->image('utama.jpg', 600, 600),
                UploadedFile::fake()->image('detail.png', 600, 600),
            ],
        ])->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Kain Sasirangan Gigi Haruan', 'stock' => 5]);
        $this->assertSame(2, ProductImage::count());
    }

    public function test_role_and_ownership_access_control_returns_403_and_inactive_user_blocked(): void
    {
        [$sellerA, $storeA, $prodA] = $this->makeVerifiedSellerWithProduct('sellerA@test.id', $this->banjarmasin, -3.3167, 114.6006, 185000, 450, 5);
        [$sellerB, $storeB, $prodB] = $this->makeVerifiedSellerWithProduct('sellerB@test.id', $this->hsu, -2.4177, 115.2494, 95000, 350, 5);

        $buyer = User::create([
            'name' => 'Pembeli Uji',
            'email' => 'buyer@test.id',
            'password' => 'password123',
            'role' => 'buyer',
            'is_active' => true,
        ]);

        // NFR-03: Pembeli ke halaman Admin/Penjual -> 403
        $this->actingAs($buyer)->get(route('admin.stores.index'))->assertForbidden();
        $this->actingAs($buyer)->get(route('seller.dashboard'))->assertForbidden();

        // NFR-03: Penjual A mencoba mengubah/menghapus produk milik Penjual B -> 403
        $this->actingAs($sellerA)->get(route('seller.products.edit', $prodB))->assertForbidden();
        $this->actingAs($sellerA)->delete(route('seller.products.destroy', $prodB))->assertForbidden();

        // FR-05: Kategori yang dipakai produk tidak dapat dihapus
        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $this->catSasirangan))
            ->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $this->catSasirangan->id]);

        // FR-07 & FR-11: Nonaktifkan akun penjual A -> produknya hilang dari katalog & tidak bisa login
        $this->actingAs($this->admin)->post(route('admin.users.toggle', $sellerA))->assertRedirect();
        $this->assertFalse($sellerA->fresh()->is_active);
        $this->get(route('products.show', $prodA))->assertNotFound();

        auth()->logout();
        $this->post('/login', ['email' => 'sellerA@test.id', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
    }

    public function test_multi_seller_checkout_commission_shipping_tracking_and_buyer_confirmation(): void
    {
        [$seller1, $store1, $prod1] = $this->makeVerifiedSellerWithProduct('s1@test.id', $this->banjarmasin, -3.3167, 114.6006, 185000, 450, 4);
        [$seller2, $store2, $prod2] = $this->makeVerifiedSellerWithProduct('s2@test.id', $this->hsu, -2.4177, 115.2494, 145000, 675, 6);

        $buyer = User::create([
            'name' => 'Pembeli Multi',
            'email' => 'multi@test.id',
            'password' => 'password123',
            'role' => 'buyer',
            'is_active' => true,
        ]);

        $address = Address::create([
            'user_id' => $buyer->id,
            'recipient_name' => 'Dhea Kayu Tangi',
            'phone' => '081251002200',
            'full_address' => 'Kayu Tangi, Banjarmasin Utara',
            'latitude' => -3.2951000,
            'longitude' => 114.5889000,
            'is_default' => true,
        ]);

        // FR-16: Tambah produk dari 2 toko berbeda ke satu keranjang
        $this->actingAs($buyer)->post(route('buyer.cart.store'), ['product_id' => $prod1->id, 'quantity' => 1])->assertRedirect();
        $this->actingAs($buyer)->post(route('buyer.cart.store'), ['product_id' => $prod2->id, 'quantity' => 2])->assertRedirect();

        // FR-17 & FR-18: Checkout memecah menjadi 2 Order dengan ongkir masing-masing toko
        $this->actingAs($buyer)->post(route('buyer.checkout.store'), ['address_id' => $address->id])->assertRedirect();

        $checkout = Checkout::with('orders')->firstOrFail();
        $this->assertSame('unpaid', $checkout->status);
        $this->assertCount(2, $checkout->orders);
        $this->assertSame(3, $prod1->fresh()->stock);
        $this->assertSame(4, $prod2->fresh()->stock);

        $order1 = $checkout->orders->firstWhere('store_id', $store1->id);
        $this->assertEquals(13365.00, (float) $order1->shipping_cost);
        $this->assertEquals(9250.00, (float) $order1->platform_fee); // 5% * 185.000
        $this->assertEquals(189115.00, (float) $order1->seller_net_amount); // (185.000 - 9.250) + 13.365

        // NFR-05 Snapshot: ubah titik toko & harga produk setelah checkout tidak mengubah pesanan lama!
        $prod1->update(['price' => 999000]);
        $store1->update(['latitude' => -1.0000000]);
        $this->assertEquals(185000.00, (float) $order1->items()->first()->price);
        $this->assertEquals(-3.3167, round((float) $order1->fresh()->origin_latitude, 4));

        // FR-19: Pembayaran simulasi
        $this->actingAs($buyer)->post(route('buyer.checkouts.pay', $checkout))->assertRedirect();
        $this->assertSame('paid', $checkout->fresh()->status);
        $this->assertSame('paid', $order1->fresh()->status);

        // FR-21: Lompatan status langsung ke shipped sebelum processing harus ditolak
        $this->actingAs($seller1)->post(route('seller.orders.ship', $order1), [
            'courier_name' => 'JNE',
            'tracking_number' => 'RESI123',
        ])->assertSessionHasErrors('status');

        // Urutan benar: paid -> processing -> shipped (wajib kurir & resi) -> completed (oleh pembeli)
        $this->actingAs($seller1)->post(route('seller.orders.process', $order1))->assertRedirect();
        $this->assertSame('processing', $order1->fresh()->status);

        $this->actingAs($seller1)->post(route('seller.orders.ship', $order1), [
            'courier_name' => 'JNE Reguler',
            'tracking_number' => 'BJM8829104421',
        ])->assertRedirect();
        $this->assertSame('shipped', $order1->fresh()->status);
        $this->assertSame('BJM8829104421', $order1->fresh()->tracking_number);

        // Penjual 2 tidak boleh mengakses pesanan Penjual 1 (HTTP 403)
        $this->actingAs($seller2)->get(route('seller.orders.show', $order1))->assertForbidden();

        // FR-22: Pembeli mengonfirmasi pesanan diterima -> completed
        $this->actingAs($buyer)->post(route('buyer.orders.confirm', $order1))->assertRedirect();
        $this->assertSame('completed', $order1->fresh()->status);
        $this->assertNotNull($order1->fresh()->completed_at);
    }

    public function test_expired_checkout_auto_cancellation_restores_stock_idempotently_once(): void
    {
        [, , $prod] = $this->makeVerifiedSellerWithProduct('exp@test.id', $this->banjarmasin, -3.3167, 114.6006, 100000, 500, 5);

        $buyer = User::create([
            'name' => 'Pembeli Expire',
            'email' => 'expbuyer@test.id',
            'password' => 'password123',
            'role' => 'buyer',
            'is_active' => true,
        ]);
        $address = Address::create([
            'user_id' => $buyer->id,
            'recipient_name' => 'Penerima',
            'phone' => '08120000',
            'full_address' => 'Banjarmasin',
            'latitude' => -3.2951,
            'longitude' => 114.5889,
            'is_default' => true,
        ]);

        $this->actingAs($buyer)->post(route('buyer.cart.store'), ['product_id' => $prod->id, 'quantity' => 3]);
        $this->actingAs($buyer)->post(route('buyer.checkout.store'), ['address_id' => $address->id]);

        $this->assertSame(2, $prod->fresh()->stock);

        $checkout = Checkout::firstOrFail();
        $checkout->update(['expires_at' => now()->subMinutes(5)]);

        // Jalankan command pembatalan otomatis 2 kali berturut-turut (NFR-07 idempoten!)
        Artisan::call('orders:expire-unpaid');
        Artisan::call('orders:expire-unpaid');

        $this->assertSame('expired', $checkout->fresh()->status);
        $this->assertSame('cancelled', Order::firstOrFail()->status);
        $this->assertSame(5, $prod->fresh()->stock); // Kembali tepat ke 5, bukan 8!
    }

    /**
     * @return array{0: User, 1: Store, 2: Product}
     */
    private function makeVerifiedSellerWithProduct(
        string $email,
        Region $region,
        float $lat,
        float $lng,
        float $price,
        int $weight,
        int $stock
    ): array {
        $seller = User::create([
            'name' => 'Seller ' . $email,
            'email' => $email,
            'password' => 'password123',
            'role' => 'seller',
            'is_active' => true,
        ]);

        $store = Store::create([
            'user_id' => $seller->id,
            'region_id' => $region->id,
            'name' => 'Toko ' . $email,
            'address' => 'Alamat Toko',
            'latitude' => $lat,
            'longitude' => $lng,
            'status' => 'verified',
            'verified_at' => now(),
        ]);

        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $this->catSasirangan->id,
            'region_id' => $region->id,
            'name' => 'Produk ' . $email,
            'description' => 'Deskripsi produk kriya.',
            'price' => $price,
            'stock' => $stock,
            'weight_gram' => $weight,
            'is_active' => true,
        ]);

        return [$seller, $store, $product];
    }
}
