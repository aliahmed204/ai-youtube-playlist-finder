<?php

use App\Http\Controllers\PlaylistController;
use Illuminate\Support\Facades\Route;

Route::group([
    'controller' => PlaylistController::class,
    'as' => 'playlists.',
], function () {
    Route::get('/', 'index')->name('index');
    Route::post('/playlists/fetch', 'fetch')->name('fetch');
});