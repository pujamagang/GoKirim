<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\WithdrawalController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE — publik, tidak perlu login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        if ($role === 'admin')                             return redirect()->route('admin.dashboard');
        if ($role === 'driver' || $role === 'mitra')       return redirect()->route('driver.dashboard');
        return redirect()->route('home');
    }
    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| REDIRECT SETELAH LOGIN — berdasarkan role
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin')                             return redirect()->route('admin.dashboard');
    if ($user->role === 'driver' || $user->role === 'mitra') return redirect()->route('driver.dashboard');
    return redirect()->route('home');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE ROUTES (semua role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password',   [ProfileController::class, 'updatePassword'] ?? [ProfileController::class, 'update'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {

    Route::get('/beranda',      [CustomerController::class, 'home'])->name('home');
    Route::get('/kirim-barang', [CustomerController::class, 'kirimBarang'])->name('kirim-barang');
    Route::post('/kirim-barang',[CustomerController::class, 'kirimBarangStore'])->name('kirim-barang.store');
    Route::get('/antar-orang',  [CustomerController::class, 'antarOrang'])->name('antar-orang');
    Route::post('/antar-orang', [CustomerController::class, 'antarOrangStore'])->name('antar-orang.store');
    Route::get('/pesanan',      [CustomerController::class, 'pesanan'])->name('pesanan');
    Route::get('/pesanan/{id}', [CustomerController::class, 'detail'])->name('pesanan.detail');
    Route::get('/customer/orders/{order}/status', [CustomerController::class, 'getOrderStatus']);
    Route::post('/pesanan/{id}/batalkan',         [CustomerController::class, 'batalkan'])->name('pesanan.batalkan');
    Route::post('/pesanan/{id}/konfirmasi-bayar', [CustomerController::class, 'konfirmasiBayar'])->name('pesanan.konfirmasi-bayar');

    // ── Bukti Pembayaran ──
    Route::post('/pesanan/{order}/upload-bukti',  [PaymentProofController::class, 'upload'])->name('pesanan.upload-bukti');
    Route::delete('/pesanan/{order}/hapus-bukti', [PaymentProofController::class, 'destroy'])->name('pesanan.hapus-bukti');

    Route::get('/riwayat',      [CustomerController::class, 'pesananHistory'])->name('riwayat');
    Route::get('/tracking',     [CustomerController::class, 'tracking'])->name('tracking');
    Route::get('/tracking/{id}',[CustomerController::class, 'trackingShow'])->name('tracking.show');
    Route::get('/notifikasi',   [CustomerController::class, 'notifikasi'])->name('notifikasi');
    Route::get('/bantuan',      [CustomerController::class, 'bantuan'])->name('bantuan');

    // Rating Driver
    Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');

    // Chat
    Route::get('/customer/chat',                      [CustomerController::class, 'chat'])->name('chat');
    Route::get('/customer/orders/{orderId}/messages', [CustomerController::class, 'getMessages'])->name('customer.messages.get');
    Route::post('/customer/orders/message',           [CustomerController::class, 'sendMessage'])->name('customer.messages.send');

});


/*
|--------------------------------------------------------------------------
| DRIVER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('driver')->name('driver.')->group(function () {

    // ── HALAMAN ──
    Route::get('/dashboard',   [DriverController::class, 'dashboard'])   ->name('dashboard');
    Route::get('/orders',      [DriverController::class, 'orderMasuk'])  ->name('orders');
    Route::get('/history',     [DriverController::class, 'riwayatOrder'])->name('history');
    Route::get('/penghasilan', [DriverController::class, 'penghasilan']) ->name('penghasilan');
    Route::get('/rating',      [DriverController::class, 'rating'])      ->name('rating');
    Route::get('/notifikasi',  [DriverController::class, 'notifikasi'])  ->name('notifikasi');
    Route::get('/navigasi',    [DriverController::class, 'navigasi'])    ->name('navigasi');
    Route::get('/chat',        [DriverController::class, 'chat'])        ->name('chat');
    Route::get('/statistik',   [DriverController::class, 'statistik'])   ->name('statistik');
    Route::get('/pengaturan',  [DriverController::class, 'pengaturan'])  ->name('pengaturan');
    Route::get('/orders/{id}', [DriverController::class, 'detail'])      ->name('detail');

    // ── AKSI ORDER ──
    Route::post('/orders/{id}/accept',   [DriverController::class, 'accept'])         ->name('accept');
    Route::post('/orders/{id}/reject',   [DriverController::class, 'reject'])         ->name('reject');
    Route::post('/orders/{id}/complete', [DriverController::class, 'complete'])       ->name('complete');
    Route::post('/orders/{id}/bayar',    [DriverController::class, 'konfirmasiBayar'])->name('konfirmasi-bayar');
    Route::patch('/kapasitas', [DriverController::class, 'updateKapasitas'])->name('kapasitas.update');

    // ── PENARIKAN SALDO ──
    Route::post('/withdrawal', [WithdrawalController::class, 'store'])->name('withdrawal.store');

    // ── PROFIL & PASSWORD ──
    Route::patch('/profil',  [DriverController::class, 'updateProfil'])  ->name('profil.update');
    Route::put('/password',  [DriverController::class, 'updatePassword'])->name('password.update');
    Route::post('/photo',    [DriverController::class, 'updatePhoto'])   ->name('photo.update');

    // ── LOKASI GPS ──
    Route::post('/update-location', [DriverController::class, 'updateLocation'])->name('location');

    // ── REALTIME ──
    Route::get('/realtime-orders', [DriverController::class, 'realtimeOrders'])->name('realtime-orders');

    // ── CHAT API ──
    Route::get('/orders/{orderId}/messages', [DriverController::class, 'getMessages'])       ->name('messages.get');
    Route::post('/orders/message',           [DriverController::class, 'sendMessage'])       ->name('messages.send');
    Route::get('/messages/unread-count',     [DriverController::class, 'unreadMessageCount'])->name('messages.unread');

});

// Profil publik driver (bisa diakses customer)
Route::middleware(['auth'])
     ->get('/driver/{id}/profil', [DriverController::class, 'profilPublik'])
     ->name('driver.profil.publik');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth', 'role:admin'])
     ->group(function () {

    Route::get('/',  fn() => redirect()->route('admin.dashboard'));

    // ── DASHBOARD ──
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ── ORDER ──
    Route::get('orders',           [AdminController::class, 'orders'])->name('orders');
    Route::get('orders/{id}',      [AdminController::class, 'orderShow'])->name('orders.show');
    Route::get('orders/{id}/edit', [AdminController::class, 'orderEdit'])->name('orders.edit');
    Route::put('orders/{id}',      [AdminController::class, 'orderUpdate'])->name('orders.update');
    Route::delete('orders/{id}',   [AdminController::class, 'orderDestroy'])->name('orders.destroy');

    // ── DRIVER ──
    Route::get('drivers',          [AdminController::class, 'drivers'])->name('drivers');
    Route::post('drivers',         [AdminController::class, 'storeDriver'])->name('drivers.store');
    Route::put('drivers/{id}',     [AdminController::class, 'updateDriver'])->name('drivers.update');
    Route::delete('drivers/{id}',  [AdminController::class, 'destroyDriver'])->name('drivers.destroy');

    // ── CUSTOMER ──
    Route::get('customers', [AdminController::class, 'customers'])->name('customers');

    // ── RIWAYAT ──
    Route::get('history', [AdminController::class, 'history'])->name('history');

    // ── PEMBAYARAN ──
    Route::get('payments',                   [AdminController::class, 'payments'])->name('payments');
    Route::patch('payments/{id}/verify',     [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::patch('payments/{id}/refund',     [AdminController::class, 'refund'])->name('payments.refund');

    // ── Verifikasi Bukti Pembayaran ──
    Route::patch('payments/{payment}/verifikasi', [PaymentProofController::class, 'verifikasi'])->name('payments.verifikasi');

    // ── PENARIKAN SALDO DRIVER ──
    Route::get('withdrawals',                    [WithdrawalController::class, 'adminIndex'])  ->name('withdrawals');
    Route::patch('withdrawals/{withdrawal}',     [WithdrawalController::class, 'adminUpdate']) ->name('withdrawals.update');

    // ── ULASAN ──
    Route::get('reviews',         [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('reviews/{id}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');

    // ── NOTIFIKASI ──
    Route::get('notifications',                  [AdminController::class, 'notifications'])->name('notifications');
    Route::patch('notifications/{id}/read',      [AdminController::class, 'readNotification'])->name('notifications.read');
    Route::post('notifications/read-all',        [AdminController::class, 'readAllNotifications'])->name('notifications.readAll');
    Route::post('notifications/broadcast',       [AdminController::class, 'broadcastNotification'])->name('notifications.broadcast');

    // ── VOUCHER ──
    Route::get('vouchers',         [AdminController::class, 'vouchers'])->name('vouchers');
    Route::post('vouchers',        [AdminController::class, 'storeVoucher'])->name('vouchers.store');
    Route::put('vouchers/{id}',    [AdminController::class, 'updateVoucher'])->name('vouchers.update');
    Route::delete('vouchers/{id}', [AdminController::class, 'destroyVoucher'])->name('vouchers.destroy');

    // ── SETTINGS ──
    Route::get('settings', [AdminController::class, 'settings'])->name('settings');

});


/*
|--------------------------------------------------------------------------
| FALLBACK — redirect sesuai status login & role
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    if (!auth()->check()) return redirect()->route('landing');
    $role = auth()->user()->role;
    if ($role === 'admin')                         return redirect()->route('admin.dashboard');
    if ($role === 'driver' || $role === 'mitra')   return redirect()->route('driver.dashboard');
    return redirect()->route('home');
});