<?php

use Illuminate\Support\Facades\Schedule;

// Release stok order pending yang kedaluwarsa setiap 5 menit.
Schedule::command('orders:release-expired')->everyFiveMinutes()->withoutOverlapping();
