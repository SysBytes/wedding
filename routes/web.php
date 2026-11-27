<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Example Routes
Route::view('/landing', 'landing');
// Route::match(['get', 'post'], '/dashboard', function(){
//     return view('dashboard');
// });
// Route::view('/pages/slick', 'pages.slick');
// Route::view('/pages/datatables', 'pages.datatables');
// Route::view('/pages/blank', 'pages.blank');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/', 'HomeController@index')->name('home');
Route::get('/invitacion', 'HomeController@login')->name('invitacion');
Route::post('/validar', 'HomeController@validar')->name('validar');
Route::get('/cerrar', 'HomeController@logout')->name('cerrar');

Route::get('/confirmed/{invited}', 'HomeController@confirmed')->name('confirmed');

Route::get('/backoffice', 'BackofficeController@index')->name('backoffice.dashboard');
Route::get('/backoffice/invitar', 'BackofficeController@invitar')->name('backoffice.invitar');
Route::post('/backoffice/create', 'BackofficeController@create')->name('backoffice.create');

Route::resource('/backoffice/invitado', 'InvitedController');