<?php

namespace App\Console\Commands;

use App\Services\CheckoutService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireUnpaidCheckoutsCommand extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Membatalkan otomatis checkout yang belum dibayar melewati batas waktu dan mengembalikan stok tepat satu kali (FR-20).';

    public function handle(CheckoutService $checkoutService): int
    {
        $count = $checkoutService->expireUnpaid();

        if ($count > 0) {
            Log::info("Penjadwal membatalkan {$count} checkout kedaluwarsa dan mengembalikan stok.");
        }

        $this->info("Checkout kedaluwarsa yang dibatalkan: {$count}");

        return self::SUCCESS;
    }
}
