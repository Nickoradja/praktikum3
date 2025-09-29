<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;

Route::get('/about', function () {
    return view('about', ['name' => 'Nicko Radja Athallah']);
});

Route::get('/home', function () {
    return 'Halo, ini tentang tubes kelompok saya yang bertentang dengan web umkm.';
})->name('home.page');