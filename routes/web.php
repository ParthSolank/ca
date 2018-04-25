<?php
/* Route::get('/', function () {
    return view('welcome');
}); */

//Auth::routes();

Route::get('{slug}', function() {
    return view('home');
})->where('slug', '(?!api|admin)([A-z\d-\/_.]+)?');

Route::group(['prefix' => 'admin'], function () {
	Route::get('/', 'Auth\LoginController@showLoginForm');
	Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login');
	Route::post('/login', 'Auth\LoginController@login')->name('login');
	Route::post('/logout', 'Auth\LoginController@logout')->name('logout');
	Route::get('/dashboard', 'Pages\MainController@index')->name('dashboard');
	Route::get('/user/getdata', 'Pages\UserController@getData')->name('user.data');
	Route::resource('user','Pages\UserController');
	Route::get('/document/getdata', 'Pages\DocumentController@getData')->name('document.data');
	Route::resource('document','Pages\DocumentController');
	Route::post('/chat/{document}', 'Pages\ChatController@store')->name('chat.store');
	Route::get('/chat/{document}', 'Pages\ChatController@getData')->name('chat.data');
});