<?php

use Illuminate\Support\Facades\Route;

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
