<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\HomeController;
use App\Http\controllers\AdminController;
use App\Http\controllers\BannerController;
use App\Http\controllers\CategoryController;
use App\Http\controllers\ProductController;
use App\Http\controllers\ProductDetailController;
use App\Http\controllers\FeactureProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\controllers\PersonController;
use App\Http\controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; 

Route::get('/', [HomeController::class,'index'])->name ('home');

Route::prefix('admin')->group(function(){
    Route::get('/', [AdminController::class,'index'])->name('home');
});

Route::prefix('banner')->group(function(){
    Route::get('/index',[BannerController::class,'index'])->name('banner.index');
     Route::get('/add',[BannerController::class,'add'])->name('banner.add');
      Route::get('/edit',[BannerController::class,'edit'])->name('banner.edit');
      Route::post('/store',[BannerController::class,'store'])->name('banner.store');
        Route::delete('delete/{id}',[BannerController::class,'destroy'])->name('banner.destroy');
         Route::put('update/{id}',[BannerController::class,'update'])->name('banner.update');
         Route::get('/edit/{id}',[BannerController::class,'edit'])->name('banner.edit');
});

Route::prefix('category')->group(function(){
    Route::get('/index',[CategoryController::class,'index'])->name('category.index');
     Route::get('/add',[CategoryController::class,'add'])->name('category.add');
      Route::get('/edit',[CategoryController::class,'add'])->name('category.edit');
      Route::post('/store',[CategoryController::class,'store'])->name('category.store');
        Route::delete('delete/{id}',[CategoryController::class,'destroy'])->name('category.destroy');
         Route::get('/edit/{id}',[CategoryController::class,'edit'])->name('category.edit');
        
});    

    Route::prefix('product')->group(function(){

    Route::get('/index',[ProductController::class,'index'])->name('product.index');

    Route::get('/add',[ProductController::class,'add'])->name('product.add');
    
    Route::post('/store',[ProductController::class,'store'])->name('product.store');

    Route::get('/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
    
    Route::post('/update/{id}',[ProductController::class,'update'])->name('product.update');
    
    Route::delete('/delete/{id}',[ProductController::class,'destroy'])->name('product.destroy');

});

Route::prefix('features')->group(function () {

    Route::get('/index', [FeactureProductController::class, 'index'])->name('features.index');

    Route::get('/add', [FeactureProductController::class, 'add'])->name('features.add');

    // Only ONE edit route
    Route::get('/edit/{id}', [FeactureProductController::class, 'edit'])->name('features.edit');

    Route::post('/store', [FeactureProductController::class, 'store'])->name('features.store');
  Route::delete('/features/{feature}', [FeactureProductController::class, 'destroy'])
     ->name('features.destroy');
     
    // Update should be PUT
    Route::put('/update/{id}', [FeactureProductController::class, 'update'])->name('features.update');
});


Route::prefix('productdetail')->group(function(){
    Route::get('/index',[ProductDetailController::class,'index'])->name('productdetail.index');
     Route::get('/add',[ProductDetailController::class,'add'])->name('productdetail.add');
      Route::get('/edit',[ProductDetailController::class,'add'])->name('productdetail.edit');
      Route::post('/store',[ProductDetailController::class,'store'])->name('productdetail.store');
        Route::post('update',[ProductDetailController::class,'update'])->name('productdetail.update');
       Route::delete('/productdetail/{productDetail}', [ProductDetailController::class, 'destroy'])
    ->name('productdetail.destroy');
 Route::get('/edit/{id}',[ProductDetailController::class,'edit'])->name('productdetail.edit');
        
}); 

 
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');


Route::prefix('person')->group(function(){
    Route::get('/add',[PersonController::class,'add'])->name('person.add');
     Route::post('/store',[PersonController::class,'store'])->name('person.store');
      Route::get('/index',[PersonController::class,'index'])->name('person.index');
});

Route::prefix('location')->group(function(){
    Route::get('/add',[LocationController::class,'add'])->name('location.add');
     Route::get('/index',[LocationController::class,'index'])->name('location.index');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
 
// Place order
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
 
// Thank you page
Route::get('/checkout/thankyou/{id}', [CheckoutController::class, 'show'])->name('checkout.thankyou');
 
// Admin: Orders CRUD
Route::get('/admin/orders', [CheckoutController::class, 'allOrders'])->name('admin.orders.index');
Route::post('/admin/orders/{id}/status', [CheckoutController::class, 'updateStatus'])->name('admin.orders.status');
Route::delete('/admin/orders/{id}', [CheckoutController::class, 'destroy'])->name('admin.orders.destroy');

//login's code 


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


//login's code 

Route::get('/', function () { return view('welcome'); }); 
Route::middleware(['auth'])->group(function () { 
Route::get('/dashboard', [DashboardController::class,'index']) ->name('dashboard'); 
Route::post('/switch-role', [DashboardController::class,'switchRole']) ->name('switch.role'); 
Route::middleware('role:admin')->get('/admin', function () { 
return view('backend.dashboard.admin'); 
}); 
Route::middleware('role:user')->get('/user', function () { 
return view('backend.dashboard.user'); 
}); 
}); 

