<?php
use Illuminate\Support\Facades\Schedule;

// Cek keterlambatan pemasangan tiap jam (jalankan: php artisan schedule:work)
Schedule::command('orders:check-late')->hourly();
