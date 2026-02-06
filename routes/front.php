<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Front\Login;
use App\Livewire\Front\Dashboard;

// login
Route::get('login', Login::class)->name('login');
// goole auth
Route::get('auth/google', [Login::class, 'auth'])->name('auth.google');
// google callback
Route::get('auth/google/callback', [Login::class, 'callback']);

// authenticated
Route::middleware(['auth:admin'])->group(function()
{
    // ダッシュボード
    Route::get('/', Dashboard::class)->name('top');

    // ログアウト
    Route::post('/logout', [Login::class, 'logout'])->name('logout');
});
