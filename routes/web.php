
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;

#hotel routes
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/hotels', [HotelController::class, 'index'])
    ->name('hotels.index');
Route::get('/hotels/{id}', [HotelController::class, 'show'])
    ->name('hotels.show');

#auth routes
// Routes guests
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
    });

// Routes  utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
        Route::get('/reservations/create', [ReservationController::class, 'create'])
        ->name('reservations.create');

    Route::post('/reservations', [ReservationController::class, 'store'])
        ->name('reservations.store');

    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');
        Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
    ->name('reservations.cancel');

        Route::get('/payments/{reservation}', [PaymentController::class, 'create'])
    ->name('payments.create');
    Route::post('/payments/{reservation}', [PaymentController::class, 'store'])
        ->name('payments.store');

        Route::get('/reservations/{reservation}/review', [ReviewController::class, 'create'])
    ->name('reviews.create');
    Route::post('/reservations/{reservation}/review', [ReviewController::class, 'store'])
        ->name('reviews.store');
        
});
//admin routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::resource('hotels', AdminHotelController::class)
            ->except(['show']);
        Route::resource('room-types', RoomTypeController::class)
            ->except(['show']);
        Route::resource('rooms', RoomController::class)
            ->except(['show']);
        Route::get('/reservations', [AdminReservationController::class, 'index'])
            ->name('reservations.index');
        Route::patch('/reservations/{reservation}', [AdminReservationController::class, 'update'])
            ->name('reservations.update');
            Route::get('/reviews', [AdminReviewController::class, 'index'])
    ->name('reviews.index');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])
        ->name('reviews.destroy');
    Route::get('/users', [AdminUserController::class, 'index'])
        ->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])
        ->name('users.show');
    });
