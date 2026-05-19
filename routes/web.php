<?php

use App\Http\Controllers\Auth\KaryawanLoginController;
use App\Http\Controllers\Auth\TamuLoginController;
use App\Http\Controllers\Auth\TamuRegisterController;
use App\Http\Controllers\Karyawan\ActivityLogController;
use App\Http\Controllers\Karyawan\ComplaintController as KaryawanComplaintController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\Karyawan\EmployeeController;
use App\Http\Controllers\Karyawan\GuestController;
use App\Http\Controllers\Karyawan\HousekeepingController;
use App\Http\Controllers\Karyawan\NotificationController;
use App\Http\Controllers\Karyawan\ProfileController as KaryawanProfileController;
use App\Http\Controllers\Karyawan\PromotionController;
use App\Http\Controllers\Karyawan\ReportController;
use App\Http\Controllers\Karyawan\ReservationController as KaryawanReservationController;
use App\Http\Controllers\Karyawan\RoomController;
use App\Http\Controllers\Tamu\AlbumController;
use App\Http\Controllers\Tamu\AttractionController;
use App\Http\Controllers\Tamu\BookingController;
use App\Http\Controllers\Tamu\ComplaintController as TamuComplaintController;
use App\Http\Controllers\Tamu\DashboardController as TamuDashboardController;
use App\Http\Controllers\Tamu\LoyaltyController;
use App\Http\Controllers\Tamu\LuckySpinController;
use App\Http\Controllers\Tamu\ProfileController as TamuProfileController;
use App\Http\Controllers\Tamu\PromoController;
use App\Http\Controllers\Tamu\ReservationController as TamuReservationController;
use App\Http\Controllers\Tamu\ReviewController;
use App\Http\Controllers\Tamu\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tamu.login');
});

// Auth routes for karyawan
Route::prefix('karyawan/login')->group(function () {
    Route::get('/', [KaryawanLoginController::class, 'showLoginForm'])->name('karyawan.login');
    Route::post('/', [KaryawanLoginController::class, 'login']);
});

// Auth routes for tamu
Route::prefix('tamu')->group(function () {
    Route::get('login', [TamuLoginController::class, 'showLoginForm'])->name('tamu.login');
    Route::post('login', [TamuLoginController::class, 'login']);
    Route::get('register', [TamuRegisterController::class, 'showRegistrationForm'])->name('tamu.register');
    Route::post('register', [TamuRegisterController::class, 'register']);
});

// Karyawan routes
Route::prefix('karyawan')->middleware(['auth:karyawan', 'role:karyawan'])->group(function () {
    Route::post('logout', [KaryawanLoginController::class, 'logout'])->name('karyawan.logout');

    Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])->name('karyawan.dashboard');

    Route::resource('rooms', RoomController::class)->except(['show', 'edit', 'create'])->names([
        'index' => 'karyawan.rooms.index',
        'store' => 'karyawan.rooms.store',
        'update' => 'karyawan.rooms.update',
        'destroy' => 'karyawan.rooms.destroy',
    ]);

    Route::prefix('guests')->group(function () {
        Route::get('/', [GuestController::class, 'index'])->name('karyawan.guests.index');
        Route::post('/', [GuestController::class, 'store'])->name('karyawan.guests.store');
        Route::put('/{user}', [GuestController::class, 'update'])->name('karyawan.guests.update');
        Route::delete('/{user}', [GuestController::class, 'destroy'])->name('karyawan.guests.destroy');
        Route::post('/{user}/toggle-status', [GuestController::class, 'toggleStatus'])->name('karyawan.guests.toggle-status');
        Route::post('/{user}/update-password', [GuestController::class, 'updatePassword'])->name('karyawan.guests.update-password');
    });

    Route::prefix('employees')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('karyawan.employees.index');
        Route::post('/', [EmployeeController::class, 'store'])->name('karyawan.employees.store');
        Route::put('/{user}', [EmployeeController::class, 'update'])->name('karyawan.employees.update');
        Route::delete('/{user}', [EmployeeController::class, 'destroy'])->name('karyawan.employees.destroy');
        Route::post('/{user}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('karyawan.employees.toggle-status');
        Route::post('/{user}/update-password', [EmployeeController::class, 'updatePassword'])->name('karyawan.employees.update-password');
    });

    Route::prefix('reservations')->group(function () {
        Route::get('/', [KaryawanReservationController::class, 'index'])->name('karyawan.reservations.index');
        Route::post('/{reservation}/confirm', [KaryawanReservationController::class, 'confirm'])->name('karyawan.reservations.confirm');
        Route::post('/{reservation}/reject', [KaryawanReservationController::class, 'reject'])->name('karyawan.reservations.reject');
        Route::post('/{reservation}/complete', [KaryawanReservationController::class, 'complete'])->name('karyawan.reservations.complete');
        Route::post('/{reservation}/message', [KaryawanReservationController::class, 'sendMessage'])->name('karyawan.reservations.message');
        Route::delete('/{reservation}', [KaryawanReservationController::class, 'destroy'])->name('karyawan.reservations.destroy');
    });

    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('karyawan.reports.index');
        Route::get('/export-pdf', [ReportController::class, 'exportPdf'])->name('karyawan.reports.export-pdf');
        Route::get('/export-csv', [ReportController::class, 'exportCsv'])->name('karyawan.reports.export-csv');
    });

    Route::prefix('profile')->group(function () {
        Route::get('/', [KaryawanProfileController::class, 'show'])->name('karyawan.profile');
        Route::put('/', [KaryawanProfileController::class, 'update'])->name('karyawan.profile.update');
        Route::put('/password', [KaryawanProfileController::class, 'updatePassword'])->name('karyawan.profile.update-password');
    });

    // New Features
    Route::prefix('activity-logs')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('karyawan.activity-logs.index');
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('karyawan.notifications.index');
        Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('karyawan.notifications.read');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('karyawan.notifications.read-all');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('karyawan.notifications.destroy');
    });

    Route::prefix('promotions')->group(function () {
        Route::get('/', [PromotionController::class, 'index'])->name('karyawan.promotions.index');
        Route::post('/', [PromotionController::class, 'store'])->name('karyawan.promotions.store');
        Route::put('/{promotion}', [PromotionController::class, 'update'])->name('karyawan.promotions.update');
        Route::post('/{promotion}/toggle', [PromotionController::class, 'toggleStatus'])->name('karyawan.promotions.toggle');
        Route::delete('/{promotion}', [PromotionController::class, 'destroy'])->name('karyawan.promotions.destroy');
    });

    Route::prefix('housekeeping')->group(function () {
        Route::get('/', [HousekeepingController::class, 'index'])->name('karyawan.housekeeping.index');
        Route::post('/', [HousekeepingController::class, 'store'])->name('karyawan.housekeeping.store');
        Route::delete('/{housekeeping}', [HousekeepingController::class, 'destroy'])->name('karyawan.housekeeping.destroy');
    });

    Route::prefix('complaints')->group(function () {
        Route::get('/', [KaryawanComplaintController::class, 'index'])->name('karyawan.complaints.index');
        Route::get('/{complaint}', [KaryawanComplaintController::class, 'show'])->name('karyawan.complaints.show');
        Route::post('/{complaint}/reply', [KaryawanComplaintController::class, 'reply'])->name('karyawan.complaints.reply');
        Route::post('/{complaint}/close', [KaryawanComplaintController::class, 'close'])->name('karyawan.complaints.close');
        Route::delete('/{complaint}', [KaryawanComplaintController::class, 'destroy'])->name('karyawan.complaints.destroy');
    });
});

// Tamu routes
Route::prefix('tamu')->middleware(['auth:tamu', 'role:tamu'])->group(function () {
    Route::post('logout', [TamuLoginController::class, 'logout'])->name('tamu.logout');

    Route::get('/dashboard', [TamuDashboardController::class, 'index'])->name('tamu.dashboard');

    Route::get('/rooms', [BookingController::class, 'index'])->name('tamu.rooms.index');

    Route::get('/promo/check', [PromoController::class, 'check'])->name('tamu.promo.check');

    Route::prefix('reservations')->group(function () {
        Route::get('/create/{room}', [TamuReservationController::class, 'create'])->name('tamu.reservations.create');
        Route::post('/create/{room}', [TamuReservationController::class, 'store'])->name('tamu.reservations.store');
        Route::get('/history', [TamuReservationController::class, 'history'])->name('tamu.reservations.history');
        Route::get('/{reservation}', [TamuReservationController::class, 'show'])->name('tamu.reservations.show');
        Route::delete('/{reservation}', [TamuReservationController::class, 'destroy'])->name('tamu.reservations.destroy');
        Route::get('/{reservation}/bill', [TamuReservationController::class, 'printBill'])->name('tamu.reservations.bill');
    });

    Route::prefix('profile')->group(function () {
        Route::get('/', [TamuProfileController::class, 'show'])->name('tamu.profile');
        Route::put('/', [TamuProfileController::class, 'update'])->name('tamu.profile.update');
        Route::put('/password', [TamuProfileController::class, 'updatePassword'])->name('tamu.profile.update-password');
    });

    // New Features
    Route::prefix('wishlist')->group(function () {
        Route::get('/', [WishlistController::class, 'index'])->name('tamu.wishlist.index');
        Route::post('/toggle/{room}', [WishlistController::class, 'toggle'])->name('tamu.wishlist.toggle');
    });

    Route::prefix('loyalty')->group(function () {
        Route::get('/', [LoyaltyController::class, 'index'])->name('tamu.loyalty.index');
    });

    Route::prefix('lucky-spin')->group(function () {
        Route::get('/', [LuckySpinController::class, 'index'])->name('tamu.lucky-spin.index');
        Route::post('/spin', [LuckySpinController::class, 'spin'])->name('tamu.lucky-spin.spin');
    });

    Route::prefix('reviews')->group(function () {
        Route::post('/', [ReviewController::class, 'store'])->name('tamu.reviews.store');
    });

    Route::prefix('albums')->group(function () {
        Route::get('/', [AlbumController::class, 'index'])->name('tamu.albums.index');
        Route::get('/create', [AlbumController::class, 'create'])->name('tamu.albums.create');
        Route::post('/', [AlbumController::class, 'store'])->name('tamu.albums.store');
        Route::get('/{album}', [AlbumController::class, 'show'])->name('tamu.albums.show');
        Route::get('/{album}/edit', [AlbumController::class, 'edit'])->name('tamu.albums.edit');
        Route::put('/{album}', [AlbumController::class, 'update'])->name('tamu.albums.update');
        Route::delete('/{album}', [AlbumController::class, 'destroy'])->name('tamu.albums.destroy');
    });

    Route::prefix('complaints')->group(function () {
        Route::get('/', [TamuComplaintController::class, 'index'])->name('tamu.complaints.index');
        Route::get('/create', [TamuComplaintController::class, 'create'])->name('tamu.complaints.create');
        Route::post('/', [TamuComplaintController::class, 'store'])->name('tamu.complaints.store');
        Route::get('/{complaint}', [TamuComplaintController::class, 'show'])->name('tamu.complaints.show');
        Route::post('/{complaint}/close', [TamuComplaintController::class, 'close'])->name('tamu.complaints.close');
        Route::delete('/{complaint}', [TamuComplaintController::class, 'destroy'])->name('tamu.complaints.destroy');
    });

    Route::get('/attractions', [AttractionController::class, 'index'])->name('tamu.attractions.index');
});
