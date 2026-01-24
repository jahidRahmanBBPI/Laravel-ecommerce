<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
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
Route::post('/update/password',[UserController::class, 'update_password'])->middleware(['auth', 'verified'])->name('update.password');


// Category
Route::get('/add/category',[CategoryController::class, 'add_category'])->name('add.category');
Route::post('/store/category', [CategoryController::class, 'store_category'])->name('store.category');
Route::get('/category/delete/{id}', [CategoryController::class, 'category_delete'])->name('category.delete');
Route::get('/add/subcategory', [CategoryController::class, 'add_subcategory'])->name('add.subcategory');
Route::post('store/subcategory', [CategoryController::class, 'store_subcategory'])->name('store.subcategory');

// Tag
Route::get('/add/tag',[TagController::class, 'add_tag'])->name('add.tag');
Route::post('/store/tag', [TagController::class, 'store_tag'])->name('store.tag');
Route::get('/delete/tag/{id}', [TagController::class, 'delete_tag'])->name('delete.tag');

// Product
Route::get('/add/product',[ProductController::class, 'add_product'])->name('add.product');
Route::post('/store/product',[ProductController::class, 'store_product'])->name('store.product');











// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
