<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GaleriController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::view('/', 'landing')->name('home');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/
Route::view('/login', 'auth.login')->name('login');

Route::post('/login', function () {
    $email = request('email');
    $password = request('password');

    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        session(['admin' => true]);
        return redirect('/galeri');
    }

    return back()->with('error', 'Email atau password salah!');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::get('/logout', function () {
    session()->forget('admin');
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Galeri – bisa dilihat siapa saja
|--------------------------------------------------------------------------
*/
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');

/*
|--------------------------------------------------------------------------
| CRUD untuk Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->group(function () {

    Route::get('/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri/store', [GaleriController::class, 'store'])->name('galeri.store');

    Route::get('/galeri/edit/{id}', [GaleriController::class, 'edit'])->name('galeri.edit');

    // UPDATE HARUS PUT — FIX
    Route::put('/galeri/update/{id}', [GaleriController::class, 'update'])->name('galeri.update');

    Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
});
