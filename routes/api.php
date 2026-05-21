<?php
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomersController;

Route:: get('/products', [ProductController::class, 'getRawData']);
Route:: get('/products/search', [ProductController::class, 'search']);
Route:: get('/products/filter-stock', [ProductController::class, 'filterStock']);
Route:: get('/products/category/{category}', [ProductController::class, 'category']);
Route:: get('products/min-stock/{stock}', [ProductController::class, 'minStock']);
Route:: get('products/max-price/{price}', [ProductController::class, 'maxPrice']);
Route:: get('/products/{id}', [ProductController::class, 'show']);

Route::get('/customers', [CustomersController::class, 'getRawData']);
Route::get('/customers/city/{city}', [CustomersController::class, 'city']);
Route::get('/customers/search', [CustomersController::class, 'search']);

Route::get('/transactions', [TransactionController::class, 'getRawData']);
Route::get('/transactions/summary', [TransactionController::class, 'summary']);

Route::get('/report/{year}/{month}', [ReportController::class, 'report']);