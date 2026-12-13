<?php
// Target KPI. Nilai awal adalah contoh; sesuaikan dengan master KPI yang disepakati.
return [
    'target' => [
        'prod_minutes' => env('KPI_PROD_MIN', 12),      // KPI1: turun (<=)
        'util_percent' => env('KPI_UTIL_PCT', 50),      // KPI2 & KPI3: naik (>=)
        'jobs_per_cook' => env('KPI_JOBS_PER_COOK', 3), // KPI4: naik (>=)
        'total_minutes' => env('KPI_TOTAL_MIN', 20),    // KPI5: turun (<=)
    ],
    'shift_minutes' => 360, // 6 jam per shift; kapasitas per dapur per hari = 2 shift
    'categories' => ['Mie Aceh' => 1, 'Nasi Goreng Aceh' => 1, 'Mie Bangladesh' => 1, 'Tambahan' => null, 'Minuman' => 2, 'Roti Cane & Kue' => 2],
];
