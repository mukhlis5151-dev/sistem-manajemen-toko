<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseDetailController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleDetailController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/categories', function () {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    });

    Route::get('/categories/create', function () {
        return view('categories.create');
    });

    Route::post('/categories', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'name' => 'required|unique:categories,name',
            'description' => 'nullable',
        ]);
        Category::create($validated);

        return redirect('/categories');
    });

    Route::get('/products', function () {
        $products = Product::with('category')->get();

        return view('products.index', compact('products'));
    });

    Route::get('/products/create', function () {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    });

    Route::get('/products/{id}', function ($id) {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    });

    Route::post('/products', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable',
        ]);

        Product::create($validated);

        return redirect('/products');
    });

    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/create', [CustomerController::class, 'create']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit']);
    Route::put('/customers/{id}', [CustomerController::class, 'update']);
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);
    Route::get('/customers/{id}', [CustomerController::class, 'show']);

    Route::get('/suppliers', [SupplierController::class, 'index']);
    Route::get('/suppliers/create', [SupplierController::class, 'create']);
    Route::post('/suppliers', [SupplierController::class, 'store']);
    Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit']);
    Route::put('/suppliers/{id}', [SupplierController::class, 'update']);
    Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy']);
    Route::get('/suppliers/{id}', [SupplierController::class, 'show']);

    Route::get('/purchases', [PurchaseController::class, 'index']);
    Route::get('/purchases/create', [PurchaseController::class, 'create']);
    Route::post('/purchases', [PurchaseController::class, 'store']);
    Route::get('/purchases/{id}/details', [PurchaseDetailController::class, 'index']);

    Route::get('/sales', [SaleController::class, 'index']);
    Route::get('/sales/create', [SaleController::class, 'create']);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::get('/sales/{id}/details', [SaleDetailController::class, 'index']);
});