<?php

use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\IsStaff;
use Illuminate\Support\Facades\Route;

// HOME
Route::get('/', [MovieController::class, 'home'])->name('home');
Route::get('/movies/all', [MovieController::class, 'homeAllMovie'])->name('home.movies.all');

Route::get('schedules/{movie_id}', [MovieController::class, 'movieSchedules'])->name('schedules.detail');

// daftar bioskop
Route::get('/cinema/list', [CinemaController::class, 'listCinema'])->name('cinemas.list');
Route::get('cinemas/{cinema_id}/schedules', [CinemaController::class, 'CinemaSchedules'])->name('cinemas.schedules');

// USER LOGIN REQUIRED
Route::middleware('isUser')->group(function () {

    // halaman pilih kursi
    Route::get('/schedules/{scheduleId}/hour/{hourId}/show-seats', 
        [TicketController::class, 'showSeats'])->name('schedules.show_seats');

    Route::prefix('/tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticketId}/order', [TicketController::class, 'ticketOrder'])->name('order');
        Route::post('/{ticketId}/barcode', [TicketController::class, 'createBarcode'])->name('barcode');
        Route::get('/{ticketId}/payment', [TicketController::class, 'paymentPage'])->name('payment');
        Route::get('/{ticketId}/show', [TicketController::class, 'show'])->name('show');
        Route::get('/{ticketId}/pdf', [TicketController::class,'exportPdf'])->name('pdf');
        Route::patch('/{ticketId}/payment/proof', [TicketController::class, 'proofpayment'])->name('payment.proof');
    });
}); // <— ini sebelumnya tidak ditutup

// AUTH GUEST ROUTES
Route::get('/signup', fn() => view('signup'))->name('signup')->middleware('isGuest');
Route::get('/login', fn() => view('login'))->name('login')->middleware('isGuest');

Route::post('/signup', [UserController::class, 'store'])->name('signup.store')->middleware('isGuest');
Route::post('/login', [UserController::class, 'login'])->name('login.auth')->middleware('isGuest');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// ADMIN ROUTE
Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/chart', [TicketController::class,'chartData'])->name('chart');
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    // cinemas
    Route::prefix('/cinemas')->name('cinemas.')->group(function () {
        Route::get('/', [CinemaController::class, 'index'])->name('index');
        Route::get('/create', [CinemaController::class, 'create'])->name('create');
        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');

        Route::get('/export', [CinemaController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [CinemaController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [CinemaController::class, 'dataForDatatables'])->name('datatables');
    });

    // users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'storeAdmin'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');

        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [UserController::class, 'dataForDatatables'])->name('datatables');
    });

    // movies
    Route::prefix('/movies')->name('movies.')->group(function () {
        Route::get ('/chart', [Moviecontroller::class,'datachart'])->name('chart');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('destroy');

        Route::patch('/nonaktif/{id}', [MovieController::class, 'nonAktif'])->name('nonaktif');
        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [MovieController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [MovieController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [MovieController::class, 'dataForDatatables'])->name('datatables');
    });
});

// STAFF ACCESS
Route::middleware([IsStaff::class])->prefix('staff')->name('staff.')->group(function () {

    Route::get('/dashboard', fn() => view('staff.dashboard'))->name('dashboard');

    // promos
    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/{promo}/edit', [PromoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PromoController::class, 'update'])->name('update');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/{promo}', [PromoController::class, 'destroy'])->name('delete');
        Route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [PromoController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [PromoController::class, 'DataForDataTables'])->name('datatables');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
    });

    // schedules
    Route::prefix('/schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');

        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [ScheduleController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [ScheduleController::class, 'DataForDataTables'])->name('datatables');
    });
});
