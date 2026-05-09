<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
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

Route::get('/blog', function () {
    return view('pages.blog');
})->name('blog');

Route::get('/detail', function () {
    return view('pages.detail');
})->name('detail');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/price', function () {
    return view('pages.price');
})->name('price');

Route::get('/feature', function () {
    return view('pages.feature');
})->name('feature');

Route::get('/team', function () {
    return view('pages.team');
})->name('team');

Route::get('/testimonial', function () {
    return view('pages.testimonial');
})->name('testimonial');

Route::get('/museum', function () {
    return view('pages.museum');
})->name('museum');


Route::get('/quote', function () {
    return view('pages.quote');
})->name('quote');

Route::get('/buildings/{building}', function (string $building) {
    return view('pages.building-detail', ['building' => $building]);
})->name('buildings.detail');

Route::post('/send-message', [ContactController::class, 'sendMessage'])->name('send.message');
Route::get('/messages', [ContactController::class, 'getMessages'])->name('messages.list');

Route::get('/buildings/{id}', [BuildingController::class, 'show'])->name('building.show');
