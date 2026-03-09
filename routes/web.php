<?php

use App\Http\Controllers\CafeController;
use App\Http\Controllers\MenuController;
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

Route::get('/', [CafeController::class, 'index']);
Route::get('/about', [CafeController::class, 'about']);
Route::get('/contact', [CafeController::class, 'contact']);
Route::resource('menu', MenuController::class)->except(['create', 'show']);

Route::view('/uts', 'uts.home')->name('uts.home');
Route::view('/uts/about', 'uts.about')->name('uts.about');
Route::view('/uts/contact', 'uts.contact')->name('uts.contact');
Route::view('/uts/register', 'uts.register')->name('uts.register');
Route::view('/uts/login', 'uts.login')->name('uts.login');
Route::view('/uts/menu', 'uts.menu-index')->name('uts.menu.index');
Route::view('/uts/menu/create', 'uts.menu-form')->name('uts.menu.create');
Route::get('/uts/menu/{id}/edit', function ($id) {
    return view('uts.menu-form', ['menuId' => (int) $id]);
})->whereNumber('id')->name('uts.menu.edit');
