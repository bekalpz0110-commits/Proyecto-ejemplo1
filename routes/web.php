<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::view('/','index')->name ('index');
route::view('/about','about')->name ('about');
route::view('/services','services')->name ('services');
route::view('/contact','contact')->name ('contact');


