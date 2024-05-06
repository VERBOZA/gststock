<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Routing\RouteGroup;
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

Route::get('', [DashboardController::class , 'index'])->name('dashboard');

Route::group(['prefix'=>'idea/','as'=>'idea.'],function()
{

    Route::post('', [IdeaController::class , 'store'])->name('create');

    Route::get('/{idea}', [IdeaController::class , 'show'])->name('show');

    Route::group(['middleware'=>['auth']],function()
    {
        Route::delete('/{id}', [IdeaController::class , 'destroy'])->name('destroy');

        Route::get('/{idea}/edit', [IdeaController::class , 'edit'])->name('edit');

        Route::put('/{idea}', [IdeaController::class , 'update'])->name('update');

        Route::post('/{idea}/comments', [CommentController::class , 'store'])->name('comments.store');
    });
});
Route::get('profile',[UserController::class,'profile'])->middleware('auth')->name('profile');
Route::resource('users', UserController::class)->only('show','edit','update')->middleware('auth');
Route::get('/terms', function(){
    return view('terms');
});
Route::get('/admin', [AdminDashboardController::class , 'index'])->name('admin.dashboard')->middleware(['auth','can:admin']);
//require __DIR__.'/auth.php';

