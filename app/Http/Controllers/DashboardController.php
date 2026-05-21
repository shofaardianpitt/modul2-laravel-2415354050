<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\CustomersController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;

class DashboardController extends Controller
{
    public function index()
    {
        $products = ProductController::getRawData();
        $customers = CustomersController::getRawData();
        $transactions = TransactionController::getRawData();
        return view('dashboard', compact('products', 'customers', 'transactions'));
    }
}