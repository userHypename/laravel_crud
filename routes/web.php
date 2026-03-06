<?php

use App\Http\Controllers\CreateController;
use App\Http\Controllers\MusicController;
use Illuminate\Support\Facades\Route;

Route::get(uri: '/',action:[MusicController::class, 'index'])->name(name: 'music-gallery'); 
Route::get(uri: '/create',action:[MusicController::class, 'create'])->name(name: 'create-music'); 
Route::post(uri:'/store',action:[MusicController::class,  'store'])->name(name:'store-music');