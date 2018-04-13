<?php
/* Route::get('/', function () {
    return view('welcome');
}); */

//Auth::routes();

Route::get('{slug}', function() {
    return view('home');
})->where('slug', '(?!api)([A-z\d-\/_.]+)?');

Route::get('/dashboard', 'Pages\MainController@index')->name('dashboard');
Route::get('/user/getdata', 'Pages\UserController@getData')->name('user.data');
Route::resource('user','Pages\UserController');