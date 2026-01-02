<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\DashboardController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('role:admin')->group(function () { 
    Route::get('/admin', [AdminController::class, 'index']); 
}); 
  
Route::middleware('role:user')->group(function () { 
    Route::get('/dashboard', [UserController::class, 'index']); 
});




Route::get('/', function () { return view('welcome'); }); 
Route::middleware(['auth'])->group(function () { 
Route::get('/dashboard', [DashboardController::class,'index']) ->name('dashboard'); 
Route::post('/switch-role', [DashboardController::class,'switchRole']) ->name('switch.role'); 
Route::middleware('role:admin')->get('/admin', function () { 
return view('admin.dashboard'); 
}); 
Route::middleware('role:user')->get('/user', function () { 
return view('user.dashboard'); 
}); 
}); 

