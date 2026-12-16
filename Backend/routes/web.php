<?php

use App\Http\Controllers\orderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/admin', [ProductController::class, 'index'])->name('admin.index');

Route::get('/', [ProductController::class, 'index'])->name('admin.index');

Route::get('/product', [ProductController::class, 'products'])->name('admin.product');
Route::get('/product/add', [ProductController::class, 'create'])->name('admin.product.add');
Route::post('/product/store', [ProductController::class, 'addProduct'])->name('admin.add.product');
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->whereNumber('id')->name('admin.product.edit');
Route::put('/product/update', [ProductController::class, 'editProduct'])->name('admin.edit.product');
Route::delete('/product/delete', [ProductController::class, 'deleteProduct'])->name('admin.delete.product');

Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('admin.order.details');

Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders');
Route::get('/admin/orders/{order}', [OrderController::class, 'show'])->name('admin.order.details');
