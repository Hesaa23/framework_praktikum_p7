<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UtsController;
use App\Http\Controllers\ProdukController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('welcome');
})->name(name: 'welcome.page');

Route::get('/about', function () {
    return view('about');
})->name(name: 'about.page');

Route::get('/contact', function () {
    return view('contact');
})->name(name: 'contact.page');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/rahasia', function () {
    return "Halaman ini rahasia";
})->middleware(['auth', 'RoleCheck:admin']);

Route::resource('product', ProductController::class);
Route::post('/product', [ProductController::class, 'store'])->name("product-store");
Route::get('/product/create', [ProductController::class, 'create'])->name("product-create");

// Route::get('/product/{number}', [ProductController::class, 'index'])->middleware(['auth', 'RoleCheck:admin,owner']);
// Route::get('/produk', [ProductController::class, 'index']);
Route::get('/route_count/{id}',[ProductController::class, 'show']);

// section uts

// Route Halaman Utama UTS
Route::get('/uts', [UtsController::class, 'index']);
// Route Menu Pemrograman Web
Route::get('/uts/pemweb', [UtsController::class, 'showPemweb']);
// Route Menu Database
Route::get('/uts/database', [UtsController::class, 'showDatabase']);

// Route Prak 5
Route::get('produk/{nilai}', [ProdukController::class, 'show']);

require __DIR__ . '/auth.php';
