<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin-demo');
});

Route::get('/admin-demo', function () {
    return view('admin-demo');
})->name('admin.demo');
