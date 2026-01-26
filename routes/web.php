<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// user
Route::get('/edit/profile', [UserController::class, 'edit_profile'])->middleware(['auth', 'verified'])->name('edit.profile');
Route::post('/update/profile', [UserController::class, 'update_profile'])->middleware(['auth', 'verified'])->name('update.profile');
Route::post('/update/password', [UserController::class, 'update_password'])->middleware(['auth', 'verified'])->name('update.password');

//Category
Route::get('add/category', [CategoryController::class, 'add_category'])->name('add.category');
Route::post('store/category', [CategoryController::class, 'store_category'])->name('store.category');
Route::get('category/delete/{id}', [CategoryController::class, 'category_delete'])->name('category.delete');
Route::get('add/subcategory', [CategoryController::class, 'add_subcategory'])->name('add.subcategory');
Route::post('store/subcategory', [CategoryController::class, 'store_subcategory'])->name('store.subcategory');
Route::get('del/subcategory/{id}', [CategoryController::class, 'del_subcategory'])->name('del.subcategory');

//Tag
Route::get('add/tag', [TagController::class, 'add_tag'])->name('add.tag');
Route::post('store/tag', [TagController::class, 'store_tag'])->name('store.tag');
Route::get('delete/tag/{id}', [TagController::class, 'delete_tag'])->name('delete.tag');

//Product
Route::get('add/product', [ProductController::class, 'add_product'])->name('add.product');
Route::post('store/product', [ProductController::class, 'store_product'])->name('store.product');
Route::get('/product/list',[ProductController::class, 'product_list'])->name('product.list');
Route::get('/add/variant',[ProductController::class, 'add_variant'])->name('add.variant');
Route::post('/add/color',[ProductController::class,'add_color'])->name('add.color');
Route::post('/store/size',[ProductController::class,'add_size'])->name('store.size');







// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
