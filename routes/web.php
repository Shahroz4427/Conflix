<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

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




Route::get('/exotic-cars', function () {
    return view('exotic-cars');
});

Route::get('/new', function () {
    return view('new');
});

Route::get('/exotic-cars/detail', function () {
    return view('exotic-cars-detail');
});




Route::get('/', function () {
    $user = auth()->user();
    if ($user) {
        return $user->user_type === 'admin'
            ? redirect()->route('admin.home')
            : redirect()->route('company.home');
    }
    return redirect()->route('admin.home');
})->middleware(['auth', 'verified']);


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/change-password', [ProfileController::class, 'edit'])->name('change.password');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/company.php';
