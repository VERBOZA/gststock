<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProfileController;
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

Route::get('/', [DashboardController::class , 'index'])->name('dashboard');

Route::post('/idea', [IdeaController::class , 'store'])->name('idea.create');

Route::get('/idea/{idea}', [IdeaController::class , 'show'])->name('idea.show');

Route::delete('/idea/{id}', [IdeaController::class , 'destroy'])->name('idea.destroy')->middleware('auth');

Route::get('/idea/{idea}/edit', [IdeaController::class , 'edit'])->name('idea.edit')->middleware('auth');

Route::put('/idea/{idea}', [IdeaController::class , 'update'])->name('idea.update')->middleware('auth');

Route::post('/idea/{idea}/comments', [CommentController::class , 'store'])->name('idea.comments.store')->middleware('auth');

Route::get('/terms', function(){
    return view('terms');
});

Route::get('/register', [AuthController::class , 'register'])->name('register');

Route::post('/register', [AuthController::class , 'store']);

Route::get('/login', [AuthController::class ,'login'])->name('login');

Route::post('/login', [AuthController::class ,'authenticate']);

Route::post('/logout', [AuthController::class ,'logout'])->name('logout');

//require __DIR__.'/auth.php';

