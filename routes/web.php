<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\SocialController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirectToProvider'])
    ->where('provider', 'google|facebook')
    ->name('social.redirect');

Route::get('/auth/{provider}/callback', [SocialController::class, 'handleProviderCallback'])
    ->where('provider', 'google|facebook')
    ->name('social.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [SocialController::class, 'logout'])->name('logout');
});
