<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2. regions (13 Kabupaten/Kota Kalsel)
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->enum('type', ['kabupaten', 'kota']);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 3. categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        // 4. stores (1:0..1 dari users)
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->foreignId('region_id')->constrained('regions')->restrictOnDelete();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->text('address');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        // 5. products (soft delete + indeks komposit)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('region_id')->constrained('regions')->restrictOnDelete();
            $table->string('name', 150);
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('weight_gram');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['store_id', 'is_active']);
        });

        // 6. product_images
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('path', 255);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        // 7. addresses (buku alamat pembeli bertitik peta)
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('recipient_name', 100);
            $table->string('phone', 20);
            $table->text('full_address');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // 8. cart_items (keranjang multi-penjual)
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->unique(['user_id', 'product_id']);
        });

        // 9. checkouts (kelompok pembayaran gabungan + snapshot tujuan)
        Schema::create('checkouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('address_id')->nullable()->constrained('addresses')->nullOnDelete();
            $table->string('code', 30)->unique();
            $table->string('recipient_name', 100);
            $table->string('recipient_phone', 20);
            $table->text('shipping_address');
            $table->decimal('shipping_latitude', 10, 7);
            $table->decimal('shipping_longitude', 10, 7);
            $table->decimal('grand_total', 12, 2);
            $table->enum('status', ['unpaid', 'paid', 'expired'])->default('unpaid');
            $table->dateTime('expires_at');
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
        });

        // 10. orders (pesanan per toko + snapshot titik asal toko + komisi 5% + kurir/resi)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checkout_id')->constrained('checkouts')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->string('order_number', 30)->unique();
            $table->decimal('origin_latitude', 10, 7);
            $table->decimal('origin_longitude', 10, 7);
            $table->decimal('distance_km', 8, 2);
            $table->unsignedInteger('total_weight_gram');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_cost', 12, 2);
            $table->decimal('total', 12, 2);
            $table->decimal('platform_fee', 12, 2)->default(0);
            $table->decimal('seller_net_amount', 12, 2);
            $table->string('courier_name', 60)->nullable();
            $table->string('tracking_number', 80)->nullable();
            $table->enum('status', [
                'pending_payment',
                'paid',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending_payment');
            $table->dateTime('processed_at')->nullable();
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(['checkout_id', 'store_id']);
            $table->index(['store_id', 'status']);
        });

        // 11. order_items (snapshot produk saat checkout)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('product_name', 150);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('weight_gram');
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        // CHECK constraints MySQL 9.7 sesuai Tabel 3.14 Aturan Integritas Data
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE stores ADD CONSTRAINT chk_stores_coords CHECK (latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180)');
            DB::statement('ALTER TABLE addresses ADD CONSTRAINT chk_addresses_coords CHECK (latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180)');
            DB::statement('ALTER TABLE products ADD CONSTRAINT chk_products_positive CHECK (price > 0 AND weight_gram > 0)');
            DB::statement('ALTER TABLE cart_items ADD CONSTRAINT chk_cart_qty CHECK (quantity > 0)');
            DB::statement('ALTER TABLE order_items ADD CONSTRAINT chk_order_items_qty CHECK (price > 0 AND weight_gram > 0 AND quantity > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('checkouts');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('stores');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('regions');
    }
};
