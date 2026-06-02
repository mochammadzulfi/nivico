<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),
    'disks' => [
        // PRIVAT: bukti transfer disimpan di sini (tidak bisa diakses publik).
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
        ],
        // PUBLIK: gambar produk.
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],
    ],
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],
];
