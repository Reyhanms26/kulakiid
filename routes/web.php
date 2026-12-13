<?php
use App\Http\Controllers\{AdminController, AuthController, KitchenController, MidtransController, OrderController, ReportController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('home'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/midtrans/notification', [MidtransController::class, 'notification']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', [AuthController::class, 'home'])->name('home');

    Route::middleware(['role:kasir', 'shift'])->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('pesanan', [OrderController::class, 'index'])->name('order');
        Route::post('pesanan', [OrderController::class, 'store'])->name('store');
        Route::get('riwayat', [OrderController::class, 'history'])->name('history');
        Route::get('pesanan/{order}', [OrderController::class, 'show'])->name('show');
        Route::post('pesanan/{order}/cek-qris', [OrderController::class, 'checkQris'])->name('qris');
        Route::post('pesanan/{order}/verifikasi-transfer', [OrderController::class, 'verifyTransfer'])->name('transfer');
        Route::post('pesanan/{order}/serahkan', [OrderController::class, 'handover'])->name('handover');
    });

    Route::middleware(['role:koki', 'shift'])->prefix('koki')->name('koki.')->group(function () {
        Route::get('antrean', [KitchenController::class, 'queue'])->name('queue');
        Route::get('riwayat', [KitchenController::class, 'myHistory'])->name('history');
        Route::post('job/{job}/mulai', [KitchenController::class, 'start'])->name('start');
        Route::post('job/{job}/selesai', [KitchenController::class, 'finish'])->name('finish');
    });

    Route::middleware('role:manager,superadmin')->group(function () {
        Route::get('dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
        Route::get('laporan', [ReportController::class, 'report'])->name('report');
        Route::get('laporan/csv', [ReportController::class, 'csv'])->name('report.csv');
        Route::get('laporan/pdf', [ReportController::class, 'pdf'])->name('report.pdf');
        Route::get('monitoring/kasir', [OrderController::class, 'monitor'])->name('monitor.kasir');
        Route::get('monitoring/kasir/{order}', [OrderController::class, 'monitorShow'])->name('monitor.order');
        Route::get('monitoring/dapur', [KitchenController::class, 'monitor'])->name('monitor.dapur');
    });

    Route::middleware('role:superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('karyawan', [AdminController::class, 'users'])->name('users');
        Route::post('karyawan', [AdminController::class, 'userStore'])->name('users.store');
        Route::get('karyawan/{user}/edit', [AdminController::class, 'userEdit'])->name('users.edit');
        Route::put('karyawan/{user}', [AdminController::class, 'userUpdate'])->name('users.update');
        Route::post('karyawan/{user}/toggle', [AdminController::class, 'userToggle'])->name('users.toggle');
        Route::get('shift', [AdminController::class, 'shifts'])->name('shifts');
        Route::post('shift', [AdminController::class, 'shiftStore'])->name('shifts.store');
        Route::delete('shift/{shift}', [AdminController::class, 'shiftDestroy'])->name('shifts.destroy');
        Route::get('menu', [AdminController::class, 'menu'])->name('menu');
        Route::post('menu', [AdminController::class, 'menuStore'])->name('menu.store');
        Route::get('menu/{product}/edit', [AdminController::class, 'menuEdit'])->name('menu.edit');
        Route::put('menu/{product}', [AdminController::class, 'menuSave'])->name('menu.save');
        Route::patch('menu/{product}', [AdminController::class, 'menuUpdate'])->name('menu.update');
        Route::delete('menu/{product}', [AdminController::class, 'menuDestroy'])->name('menu.destroy');
        Route::get('log', [AdminController::class, 'logs'])->name('logs');
    });
});
