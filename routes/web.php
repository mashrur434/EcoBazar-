<?php



use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VegetablesController;
use App\Http\Controllers\carsController;
use App\Http\Controllers\HotProductsController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ItemsController;

Route::get('/', function () {
    $hot = \App\Models\HotProducts::get();
    return view('welcome', ['hotProducts' => $hot]);
        
});
Route::get('/', function () {
    $cars = \App\Models\cars::get();
    return view('welcome', ['cars' => $cars]);
        
});

Route::get('/', [ItemsController::class,'index']);
Route::post('/cart/add/{type}/{id}',[CartController::class,'addToCart'])
     ->name('cart.add');

Route::get('/clear-session', function () {
    session()->flush();
    return "Session cleared";
});     

Route::post('/cart/clear', [CartController::class,'clearCart'])->name('cart.clear');     

Route::get('/cart', [CartController::class,'cart'])->name('cart');

Route::post('/cart/update/{id}', [CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class,'removeCart'])->name('cart.remove');;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    
Route::get('/vegetables', [VegetablesController::class, 'index']);
Route::get('/Userlogin', [UserAuthController::class, 'showUserLogin'])->name('Userlogin');

Route::get('/Userregister', [UserAuthController::class, 'showUserRegister'])->name('UserRegister');



Route::get('/Adminlogin', [AdminAuthController::class, 'showAdminLogin'])->name('Adminlogin');
Route::get('/Adminregister', [AdminAuthController::class, 'showAdminRegister'])->name('AdminRegister');

Route::post('/Userlogin', [UserAuthController::class, 'login'])->name('UserLoginSubmit');
Route::post('/Userregister', [UserAuthController::class, 'register'])->name('UserRegisterSubmit');

Route::post('/Adminlogin', [AdminAuthController::class, 'login'])->name('AdminLoginSubmit');
Route::post('/Adminregister', [AdminAuthController::class, 'register'])->name('AdminRegisterSubmit');
Route::get('/profile', function () {
    return view('profile');
})->middleware('auth');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('admin');


Route::post('/logout', [UserAuthController::class, 'logout']);
