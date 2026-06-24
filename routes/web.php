<?php

use App\Http\Controllers\FakultasController;
use App\Http\Controllers\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

// Language Translation
Route::get('index/{locale}', [App\Http\Controllers\HomeController::class, 'lang']);

Route::get('/', [App\Http\Controllers\HomeController::class, 'root'])->name('root');

// Update User Details
Route::post('/update-profile/{id}', [App\Http\Controllers\HomeController::class, 'updateProfile'])->name('updateProfile');
Route::post('/update-password/{id}', [App\Http\Controllers\HomeController::class, 'updatePassword'])->name('updatePassword');

// Roles
Route::resource('/roles', RoleController::class);

// User
Route::get('/user', [\App\Http\Controllers\UserController::class, 'index']);

Route::middleware(['auth'])->group(function () {
    // Profile
    Route::controller(App\Http\Controllers\ProfileController::class)->group(function () {
        Route::get('/profile/{slug}', 'index')->name('profile');
        Route::put('/profile/{slug}/{role}', 'updateProfile')->name('profile.update');
    });

    // Change Password
    Route::controller(App\Http\Controllers\ChangePasswordController::class)->group(function () {
        Route::get('/change-password', 'index')->name('password.change');
        Route::post('/change-password', 'update')->name('password.update');
    });
});

/** ==================================== */



/** ==================================== */

Route::get('{any}', [App\Http\Controllers\HomeController::class, 'index'])->name('index');
