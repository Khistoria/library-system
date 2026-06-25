<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BorrowController;

Route::get('/', [AuthController::class, 'landing'])->name('landing');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerSubmit'])->name('register.submit');

Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'forgotSubmit'])->name('forgot.submit');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['prefix' => 'admin'], function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');

    Route::get('/books', [BookController::class, 'index'])->name('admin.books');
    Route::post('/books', [BookController::class, 'store'])->name('admin.books.store');
    Route::post('/books/{id}/update', [BookController::class, 'update'])->name('admin.books.update');
    Route::delete('/books/{id}', [BookController::class, 'delete'])->name('admin.books.delete');

    Route::post('/categories', [BookController::class, 'storeCategory'])->name('admin.categories.store');

    Route::get('/members', [MemberController::class, 'index'])->name('admin.members');
    Route::post('/members', [MemberController::class, 'store'])->name('admin.members.store');
    Route::post('/members/{id}/update', [MemberController::class, 'update'])->name('admin.members.update');
    Route::post('/members/{id}/deactivate', [MemberController::class, 'deactivate'])->name('admin.members.deactivate');
    Route::post('/members/{id}/reactivate', [MemberController::class, 'reactivate'])->name('admin.members.reactivate');
    Route::delete('/members/{id}', [MemberController::class, 'delete'])->name('admin.members.delete');

    Route::get('/reservations', [BorrowController::class, 'index'])->name('admin.reservations');

    Route::get('/borrow-return', function () {
        return redirect()->route('admin.reservations');
    })->name('admin.borrow.return');

    Route::post('/borrow/{id}/approve', [BorrowController::class, 'approveBorrow'])->name('admin.borrow.approve');
    Route::post('/borrow/{id}/reject', [BorrowController::class, 'rejectBorrow'])->name('admin.borrow.reject');
    Route::post('/return/{id}/confirm', [BorrowController::class, 'confirmReturn'])->name('admin.return.confirm');
    Route::post('/return/{id}/flag', [BorrowController::class, 'flagIssue'])->name('admin.return.flag');

    Route::post('/reservations/{id}/reject', [ReservationController::class, 'reject'])->name('admin.reservations.reject');
    Route::post('/reservations/{id}/skip', [ReservationController::class, 'skipQueue'])->name('admin.reservations.skip');
    Route::post('/reservations/{id}/claimed', [ReservationController::class, 'markClaimed'])->name('admin.reservations.claimed');

    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
    Route::post('/reports/penalty/{id}/paid', [ReportController::class, 'markPaid'])->name('admin.penalty.paid');
});

Route::group(['prefix' => 'user'], function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/catalog', [UserController::class, 'catalog'])->name('user.catalog');

    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');

    Route::post('/profile/update', [UserController::class, 'updateProfile'])
    ->name('user.profile.update');

    Route::post('/borrow/{book_id}', [UserController::class, 'borrowRequest'])->name('user.borrow.request');
    Route::post('/reserve/{book_id}', [UserController::class, 'reserveBook'])->name('user.reserve.book');
    Route::post('/return/{borrow_id}', [UserController::class, 'returnRequest'])->name('user.return.request');

    Route::get('/my-borrowed', [UserController::class, 'borrowed'])->name('user.borrowed');
    Route::get('/my-reservations', [UserController::class, 'reservations'])->name('user.reservations');
    Route::post('/my-reservations/{id}/cancel', [UserController::class, 'cancelReservation'])->name('user.reservations.cancel');

    Route::get('/my-penalties', [UserController::class, 'penalties'])->name('user.penalties');
});

Route::fallback(function () {
    return redirect()->route('login');
});