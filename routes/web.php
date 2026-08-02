<?php
use App\Http\Controllers\PostController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TagController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::Resource('post', PostController::class);
Route::Resource('video', VideoController::class);
Route::Resource('tag', TagController::class);

