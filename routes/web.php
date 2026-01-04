<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Controllers\WebController;
use Carbon\Traits\Week;

Route::view('/', 'welcome');
Route::get('/about/{name}', function ($name) {
    return view('about', ['name' => $name]);
})->name('about');
Route::get('lang/{lang}', [WebController::class, 'lang'])->name('lang');
Route::prefix('contact')->controller(WebController::class)->group(function () {
    Route::get('/', 'contact');
    Route::get('/api', 'api');
    Route::post('/submit', 'contactSubmit')->name('contact.submit');
});
Route::get('/check-lang', function () {
    dd(session('lang'));
});
