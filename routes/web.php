<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProductController;

// Login Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// POS Routes (Protected)
Route::middleware('auth')->group(function () {

    // POS Flow Routes
    
    Route::get('/home', [POSController::class, 'selectPlace'])->name('places');

    Route::get('/places/select/{id}', [PlaceController::class, 'select'])->name('places.select');
    Route::get('/places/create', [PlaceController::class, 'create'])->name('places.create');
    Route::post('/places', [PlaceController::class, 'store'])->name('places.store');
    Route::get('/places', [PlaceController::class, 'index'])->name('places.index');

    Route::get('/customers/{place_id}', [POSController::class, 'selectCustomer'])->name('customers');
    Route::get('/products/{customer_id}', [POSController::class, 'selectProduct'])->name('products');
    Route::post('/sales', [POSController::class, 'storeSale'])->name('sales.store');

    // Customer Management
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::post('/customers/select/{id}', [CustomerController::class, 'select'])->name('customers.select');
    Route::get('/customers/autocomplete', [CustomerController::class, 'autocomplete'])->name('customers.autocomplete');
Route::post('/customers/select/{id}', [CustomerController::class, 'select'])->name('customers.select');
    
    // Reports
    Route::get('/reports/items', [ReportController::class, 'itemReport'])->name('reports.items');
  
    Route::get('/reports/items/pdf', [ReportController::class, 'itemReportPdf'])->name('reports.items.pdf');
  Route::get('/reports/party-product-customer/pdf', [ReportController::class, 'partyProductCustomerReportPdf'])->name('reports.party-product-customer.pdf');
    Route::get('/reports/customers', [ReportController::class, 'customerReport'])->name('reports.customers');
Route::get('/reports/customers/pdf', [ReportController::class, 'customerReportPDF'])->name('reports.customers.pdf');
Route::get('/reports/party-product-customer', [ReportController::class, 'partyProductCustomerReport'])
    ->name('reports.party-product-customer');


    // Product Routes

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

});
