<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [MovieController::class, 'home'])->name('home');

Route::get('/schedules/detail/{movie_id}', [MovieController::class, 'movieSchedule'])->name('schedules.detail');

Route::middleware('isUser')->group(function () {

    Route::get('/schedules/{scheduleId}/hours/{hourId}', [ScheduleController::class, 'showSeats'])->name('schedules.show_seats');

    route::prefix('/tickets')->name('tickets.')->group(function() {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticketId}/order', [TicketController::class, 'orderPage'])->name('order');
        Route::post('/qrcode', [TicketController::class, 'createQrcode'])->name('qrcode');
        Route::get('/{ticketId}/payment', [TicketController::class, 'paymentPage'])->name('payment');
        Route::patch('/{ticketId}/payment/status', [TicketController::class, 'updateStatusPayment'])->name('payment.status');
        Route::get('/{ticketId}/payment/proof', [TicketController::class, 'proofPayment'])->name('payment.proof');
        Route::get('/{ticketId}/pdf', [TicketController::class, 'exportPdf'])->name('export_pdf');
    });
});


Route::post('/signup' ,
[UserController::class, 'register'
])->name('signup.send_data');

Route::post('/auth' ,
[UserController::class, 'authentication'
])->name('auth');

Route::get('/logout' ,
[UserController::class, 'logout'
])->name('logout');

// menu "bioskop" pada navbar user
Route::get('/cinemas/list', [CinemaController::class, "cinemaList"])->name('cinemas.list');
Route::get('/cinemas/{cinema_id}/schedules', [CinemaController::class, "cinemaSchedules"])->name('cinemas.schedules');



//untuk halaman admin
//membuat grup route dengan middleware, route yang hanya bisa diakses oleh admin
//prefix() : memberikan awalan path (/) awalan, /admin
Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/tickets/chart', [TicketController::class, "chart"])->name('tickets.chart');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');


    //bioskop
    Route::prefix('/cinemas')->name('cinemas.')->group(function () {
        Route::get('/index', [CinemaController::class, "index"])->name('index');
        Route::get('/create', [CinemaController::class, "create"])->name('create');
        Route::post('/store', [CinemaController::class, "store"])->name('store');

        //parameter placeholder -> {id} : mencari data spesifik
        Route::get('/edit/{id}', [CinemaController::class, 'edit' ])->name('edit');
        //put : mengubah
        Route::put('/update/{id}', [CinemaController::class, 'update' ])->name('update');
        //delete : menghapus
        Route::delete('/delete/{id}', [CinemaController::class, 'destroy' ])->name('delete');
        //
        Route::get('/export', [CinemaController::class, 'export'])->name('export');
        //
        Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        //
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        //
        Route::delete('/delete-permanent/{id}', [CinemaController::class, 'deletePermanent'])->name('delete-permanent');
        //
        Route::get('/datatables', [CinemaController::class, 'datatables'])->name('datatables');

    });

    //user
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/index', [UserController::class, "index"])->name('index');
        Route::get('/create', [UserController::class, "create"])->name('create');
        Route::post('/store', [UserController::class, "store"])->name('store');

        //parameter placeholder -> {id} : mencari data spesifik
        Route::get('/edit/{id}', [UserController::class, 'edit' ])->name('edit');
        //put : mengubah
        Route::put('/update/{id}', [UserController::class, 'update' ])->name('update');
        //delete : menghapus
        Route::delete('/delete/{id}', [UserController::class, 'destroy' ])->name('delete');
        //
        Route::get('/export', [UserController::class, 'export'])->name('export');
        //
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        //
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        //
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete-permanent');
        //
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
    });


    //film
    Route::prefix('/movies')->name('movies.')->group(function () {
        Route::get('/', [MovieController::class, "index"])->name('index');
        Route::get('/create', [MovieController::class, "create"])->name('create');
        Route::post('/store', [MovieController::class, "store"])->name('store');

        //parameter placeholder -> {id} : mencari data spesifik
        Route::get('/edit/{id}', [MovieController::class, 'edit' ])->name('edit');
        //put : mengubah
        Route::put('/update/{id}', [MovieController::class, 'update' ])->name('update');
        //delete : menghapus
        Route::delete('/delete/{id}', [MovieController::class, 'destroy' ])->name('delete');
        // : mengubah
        Route::patch('/nonactive/{id}', [MovieController::class, 'nonactive'])->name('nonactive');
        //
        Route::get('/export', [MovieController::class, 'export'])->name('export');
        //
        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        //
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        //
        Route::delete('/delete-permanent/{id}', [MovieController::class, 'deletePermanent'])->name('delete-permanent');
        //
        Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');
        //
        Route::get('/chart', [MovieController::class, "chart"])->name('chart');
    });
});

//untuk halaman yang hanya bisa di akses ketika belum login
//jadi jika sudah login tidak bisa mengakses login dan signup lagi
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/signup', function () {
        return view('auth.signup');
    })->name('signup');

});


//beranda
Route::get('/movies/active', [MovieController::class, 'homeMovies'])->name('home.movies.all');



Route::prefix('/staff')->name('staff.')->group(function () {
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');

    //promo
    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/index', [PromoController::class, "index"])->name('index');
        Route::get('/create', [PromoController::class, "create"])->name('create');
        Route::post('/store', [PromoController::class, "store"])->name('store');

        //parameter placeholder -> {id} : mencari data spesifik
        Route::get('/edit/{id}', [PromoController::class, 'edit' ])->name('edit');
        //put : mengubah
        Route::put('/update/{id}', [PromoController::class, 'update' ])->name('update');
        //delete : menghapus
        Route::delete('/delete/{id}', [PromoController::class, 'destroy' ])->name('delete');
        //
        Route::get('/export', [PromoController::class, 'export'])->name('export');
        //
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        //
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        //
        Route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete-permanent');
        //
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');

    });

    //schedule / jadwal tayang
    Route::prefix('/schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, "index"])->name('index');
        // Route::get('/create', [ScheduleController::class, "create"])->name('create');
        Route::post('/store', [ScheduleController::class, "store"])->name('store');

        //parameter placeholder -> {id} : mencari data spesifik
        Route::get('/edit/{id}', [ScheduleController::class, 'edit' ])->name('edit');
        //put : mengubah , patch : mengubah juga [kalo gk salah put dan patch sama aja]
        Route::patch('/update/{id}', [ScheduleController::class, 'update' ])->name('update');
        //delete : menghapus
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy' ])->name('delete');
        //
        Route::get('/export', [ScheduleController::class, 'export'])->name('export');
        //
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        //
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        //
        Route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete-permanent');
        //
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');

    });

});
