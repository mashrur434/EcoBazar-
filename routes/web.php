<?php



use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VegetablesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index']);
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
