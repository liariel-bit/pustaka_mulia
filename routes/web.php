<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLoanController;
use App\Http\Controllers\AdminLoanRequestController;
use App\Http\Controllers\AdminMemberController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminReturnController;
use App\Http\Controllers\AdminUpcomingTitleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookQueueController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UpcomingTitleController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/upcoming-titles', [UpcomingTitleController::class, 'index'])->name('upcoming.index');

// Semua user yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/request-buku', [BookRequestController::class, 'index'])->name('requests.index');
    Route::post('/request-buku', [BookRequestController::class, 'store'])->name('requests.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/katalog/{book}/pinjam', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/katalog/{book}/pinjam', [LoanController::class, 'store'])->middleware('throttle:20,1')->name('loans.store');
    Route::post('/katalog/{book}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::patch('/pinjaman/{loan}/kembali', [LoanController::class, 'kembalikan'])->name('loans.return');
    Route::patch('/pinjaman/{loan}/batal', [LoanController::class, 'batalkan'])->name('loans.cancel');
    Route::patch('/pinjaman/{loan}/perpanjang', [LoanController::class, 'perpanjang'])->name('loans.extend');
    Route::post('/katalog/{book}/antrean', [BookQueueController::class, 'store'])->name('queues.store');
    Route::delete('/katalog/{book}/antrean', [BookQueueController::class, 'destroy'])->name('queues.destroy');
    Route::post('/upcoming-titles/{upcoming}/ingatkan', [UpcomingTitleController::class, 'remind'])->name('upcoming.remind');
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifikasi/{id}', [NotificationController::class, 'open'])->name('notifications.open');
});

// Khusus admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('requests', [BookRequestController::class, 'adminIndex'])->name('requests.index');
    Route::patch('requests/{bookRequest}', [BookRequestController::class, 'update'])->name('requests.update');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('books', BookController::class)->except('show');
    Route::resource('upcoming', AdminUpcomingTitleController::class)->except('show');
    Route::post('upcoming/{upcoming}/datang', [AdminUpcomingTitleController::class, 'publish'])->name('upcoming.publish');
    Route::get('members', [AdminMemberController::class, 'index'])->name('members.index');
    Route::get('members/{member}', [AdminMemberController::class, 'show'])->name('members.show');
    Route::get('members/{member}/edit', [AdminMemberController::class, 'edit'])->name('members.edit');
    Route::put('members/{member}', [AdminMemberController::class, 'update'])->name('members.update');
    Route::patch('members/{member}/status', [AdminMemberController::class, 'toggle'])->name('members.toggle');
    Route::patch('members/{member}/reset-password', [AdminMemberController::class, 'resetPassword'])->name('members.reset-password');
    Route::get('laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('laporan/excel', [AdminReportController::class, 'excel'])->name('reports.excel');
    Route::get('loans', [AdminLoanController::class, 'index'])->name('loans.index');
    Route::get('loans/{loan}/ktm', [AdminLoanController::class, 'ktm'])->name('loans.ktm');
    Route::patch('loans/{loan}/setujui-pinjam', [AdminLoanRequestController::class, 'approve'])->name('loans.approve-loan');
    Route::patch('loans/{loan}/tolak-pinjam', [AdminLoanRequestController::class, 'reject'])->name('loans.reject-loan');
    Route::patch('loans/{loan}/diambil', [AdminLoanRequestController::class, 'pickup'])->name('loans.pickup');
    Route::patch('loans/{loan}/hilang-rusak', [AdminReturnController::class, 'damage'])->name('loans.damage');
    Route::patch('loans/{loan}/setujui', [AdminReturnController::class, 'approve'])->name('loans.approve-return');
    Route::patch('loans/{loan}/lunas', [AdminReturnController::class, 'payFine'])->name('loans.pay-fine');
});

require __DIR__.'/auth.php';
