<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Buyer\AddressController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use Illuminate\Support\Facades\Route;

// ============================================================================
// 1. RUTE PUBLIK (Pengunjung & semua peran — FR-11 s.d. FR-14)
// ============================================================================
Route::get('/', [PublicCatalogController::class, 'home'])->name('home');
Route::get('/katalog', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/jelajahi-daerah', [PublicCatalogController::class, 'regions'])->name('regions.index');
Route::get('/jelajahi-daerah/{slug}', [PublicCatalogController::class, 'showRegion'])->name('regions.show');
Route::get('/produk/{product}', [PublicCatalogController::class, 'showProduct'])->name('products.show');
Route::get('/toko/{store}', [PublicCatalogController::class, 'showStore'])->name('stores.show');

// ============================================================================
// 2. AUTENTIKASI (FR-01, FR-02, FR-03)
// ============================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar/pembeli', [AuthController::class, 'showRegisterBuyer'])->name('register.buyer');
    Route::post('/daftar/pembeli', [AuthController::class, 'registerBuyer']);
    Route::get('/daftar/penjual', [AuthController::class, 'showRegisterSeller'])->name('register.seller');
    Route::post('/daftar/penjual', [AuthController::class, 'registerSeller']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ============================================================================
// 3. RUTE PEMBELI (role:buyer — FR-15 s.d. FR-19, FR-22, FR-23)
// ============================================================================
Route::middleware(['auth', 'role:buyer'])->prefix('pembeli')->name('buyer.')->group(function () {
    // Buku Alamat & Peta Penerima
    Route::get('/alamat', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/alamat', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/alamat/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::post('/alamat/{address}/utama', [AddressController::class, 'setDefault'])->name('addresses.default');
    Route::delete('/alamat/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    // Keranjang Multi-Penjual
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout, Ongkir Haversine, & Pembayaran Simulasi
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{checkout}/pembayaran', [CheckoutController::class, 'payment'])->name('checkouts.payment');
    Route::post('/checkout/{checkout}/bayar', [CheckoutController::class, 'pay'])->name('checkouts.pay');

    // Riwayat Pesanan & Konfirmasi Diterima
    Route::get('/pesanan', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/terima', [BuyerOrderController::class, 'confirmReceived'])->name('orders.confirm');
});

// ============================================================================
// 4. RUTE PENJUAL (role:seller — FR-04 resubmit, FR-08 s.d. FR-10, FR-21, FR-24, FR-25)
// ============================================================================
Route::middleware(['auth', 'role:seller'])->prefix('penjual')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil-toko', [SellerDashboardController::class, 'editStore'])->name('store.edit');
    Route::put('/profil-toko', [SellerDashboardController::class, 'updateStore'])->name('store.update');

    Route::get('/produk', [SellerProductController::class, 'index'])->name('products.index');
    Route::get('/produk/tambah', [SellerProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [SellerProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [SellerProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [SellerProductController::class, 'update'])->name('products.update');
    Route::patch('/produk/{product}/stok', [SellerProductController::class, 'updateStock'])->name('products.stock');
    Route::delete('/produk/{product}', [SellerProductController::class, 'destroy'])->name('products.destroy');
    Route::delete('/produk/{product}/foto/{image}', [SellerProductController::class, 'destroyImage'])->name('products.images.destroy');

    Route::get('/pesanan', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/proses', [SellerOrderController::class, 'markProcessing'])->name('orders.process');
    Route::post('/pesanan/{order}/kirim', [SellerOrderController::class, 'markShipped'])->name('orders.ship');
});

// ============================================================================
// 5. RUTE ADMIN (role:admin — FR-04 s.d. FR-07)
// ============================================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.stores.index'))->name('dashboard');
    Route::get('/verifikasi-penjual', [AdminController::class, 'stores'])->name('stores.index');
    Route::post('/verifikasi-penjual/{store}/setujui', [AdminController::class, 'verifyStore'])->name('stores.verify');
    Route::post('/verifikasi-penjual/{store}/tolak', [AdminController::class, 'rejectStore'])->name('stores.reject');

    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/daerah', [AdminController::class, 'regions'])->name('regions.index');
    Route::put('/daerah/{region}', [AdminController::class, 'updateRegion'])->name('regions.update');

    Route::get('/pengguna', [AdminController::class, 'users'])->name('users.index');
    Route::post('/pengguna/{user}/toggle-aktif', [AdminController::class, 'toggleUserActive'])->name('users.toggle');
});
