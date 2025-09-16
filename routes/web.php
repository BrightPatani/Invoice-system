<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;



// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return Inertia::render('Auth/Login');
    })->name('login');
    
    Route::post('/login', [AuthController::class, 'login']);


    Route::get('/register', function () {
        return Inertia::render('Auth/Register');
    })->name('register');
    
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Invoice Management Routes (Authenticated users only)
Route::middleware('auth')->group(function () {
    // Dashboard - redirect to invoices
    Route::get('/dashboard', function () {
        return redirect()->route('invoices.index');
    })->name('dashboard');

    // Invoice routes
    Route::get('/invoices', function () {
        $invoices = app(InvoiceController::class)->index();
        return Inertia::render('Invoices/Index', [
            'invoices' => $invoices
        ]);
    })->name('invoices.index');

    Route::get('/invoices/create', function () {
        $data = app(InvoiceController::class)->create();
        return Inertia::render('Invoices/Create', $data);
    })->name('invoices.create');

    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');

    Route::get('/invoices/{invoice}', function ($invoice) {
        $invoiceData = app(InvoiceController::class)->show($invoice);
        return Inertia::render('Invoices/Show', [
            'invoice' => $invoiceData
        ]);
    })->name('invoices.show');

    Route::get('/invoices/{invoice}/edit', function ($invoice) {
        $invoiceData = app(InvoiceController::class)->edit($invoice);
        return Inertia::render('Invoices/Edit', [
            'invoice' => $invoiceData
        ]);
    })->name('invoices.edit');

    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::patch('/invoices/{invoice}', [InvoiceController::class, 'update']);
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
});


Route::get('/{any}', function () {
    return Inertia::render('NotFound');
})->where('any', '.*');