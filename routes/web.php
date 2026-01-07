<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShipmentController;

Route::get('/', function () {
    if (!session()->has('splash')) {
        session(['splash' => true]);
    }

    return view('home');
})->name('home');

Route::resource('order', OrderController::class)
    ->except(['edit', 'update']);

Route::delete('/order-clear', [OrderController::class, 'clear'])
    ->name('order.clear');

Route::get('/track', [ShipmentController::class, 'index'])
    ->name('track.index');

Route::post('/track', [ShipmentController::class, 'show'])
    ->name('track.show');


Route::get('/track', [ShipmentController::class, 'index'])
    ->name('track.index');

Route::post('/track', [ShipmentController::class, 'show'])
    ->name('track.show');
    