<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuildingController;

Route::get('/', function () {
    return view('pages.index');
});

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/home', function () {
    return view('pages.index');
})->name('home');

Route::get('/service', function () {
    return view('pages.service');
})->name('service');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/price', function () {
    return view('pages.price');
})->name('price');



Route::get('/buildings/{id}', [BuildingController::class, 'show'])->name('building.show');

