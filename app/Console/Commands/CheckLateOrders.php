<?php
namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CheckLateOrders extends Command
{
    protected $signature = 'orders:check-late';
    protected $description = 'Kirim notifikasi untuk pesanan yang pemasangannya melewati estimasi';

    public function handle(): int
    {
        Order::notifyLate();
        $this->info('Pemeriksaan keterlambatan selesai.');
        return self::SUCCESS;
    }
}
