<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;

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



Route::get('/', [HomeController::class, 'index']);
Route::get('/admin', [AdminController::class, 'index']);


Route::get('/checkout', [HomeController::class, 'checkout']);

Route::get('/register', [HomeController::class, 'register_form']);
Route::post('/register', [HomeController::class, 'register_save'])->name('customer_register');

Route::get('/login', [HomeController::class, 'login_form']);
Route::post('/login', [HomeController::class, 'login_save'])->name('customer_login');




Route::get('/logout', function () {
    session()->forget(['customer_id', 'customer_name']);
    return redirect('/')->with('message', 'Logged out successfully');
})->name('customer_logout');




Route::get('product/{id}', [HomeController::class, 'product_info'])
    ->name('product_info');




Route::get('/category/{slug}', [HomeController::class, 'main_menu_category'])
    ->name('category_products');

Route::get('/category/{parent}/{child}', [HomeController::class, 'sub_menu_category'])
    ->name('subcategory_products');
    
Route::get('/shop', [HomeController::class, 'shop'])
    ->name('shop');


Route::post('/save_order', [HomeController::class, 'save_order'])->name('save_order');


Route::post('/add-to-cart', [HomeController::class, 'add'])->name('cart.add');
Route::get('/cart', [HomeController::class, 'cart'])->name('cart.index');
Route::post('/cart/update', [HomeController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [HomeController::class, 'remove'])->name('cart.remove');








Route::get('/admin/product', [AdminController::class, 'product']);
Route::get('/admin/add_product', [AdminController::class, 'add_product_form']);
Route::post('/admin/add_product', [AdminController::class, 'add_product_save']);
Route::get('/admin/product/{id}', [AdminController::class, 'product_edit_form'])
    ->name('products_update_form');
Route::put('/admin/product/{id}', [AdminController::class, 'product_update'])
    ->name('products_update_save');

Route::prefix('admin')->group(function () {

    
    Route::get('customer', [AdminController::class, 'customer'])
        ->name('customer');
    
    // ADD
    Route::get('add_customer', [AdminController::class, 'addCustomer'])
        ->name('add_customer_form');

    Route::post('add_customer', [AdminController::class, 'storeCustomer'])
        ->name('add_customer');

    // EDIT
    Route::get('edit_customer/{id}', [AdminController::class, 'editCustomer'])
        ->name('edit_customer_form');

    Route::post('edit_customer/{id}', [AdminController::class, 'updateCustomer'])
        ->name('update_customer');
});


Route::post('/add_to_cart', [HomeController::class, 'add_to_cart'])->name('add_to_cart');
Route::get('/logout', [HomeController::class, 'logout'])->name('logout');
    


Route::get('/admin/category', [AdminController::class, 'category']);
Route::get('/admin/category_add', [AdminController::class, 'category_form']);
Route::post('/admin/category_save', [AdminController::class, 'category_save']);
Route::get('/admin/category_edit/{id}', [AdminController::class, 'category_edit'])->name('admin.category_edit');
Route::post('/admin/category_update/{id}', [AdminController::class, 'category_update_save']);
Route::delete('/admin/category_delete/{id}', [AdminController::class, 'category_delete'])->name('admin.category_delete');
Route::get('/admin/orders', [AdminController::class, 'orders']);








