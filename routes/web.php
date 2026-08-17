<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Contract\AuthContract;

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/', function () {
        return redirect()->route('login');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/customers', \App\Livewire\Customers\Index::class)->name('customers.index');
    Route::get('/customers/{id}', \App\Livewire\Customers\Show::class)->name('customers.show');
    Route::get('/memberships', \App\Livewire\Memberships\Index::class)->name('memberships.index');
    Route::get('/services', \App\Livewire\Services\Index::class)->name('services.index');
    Route::get('/products', \App\Livewire\Products\Index::class)->name('products.index');
    Route::get('/employees', \App\Livewire\Employees\Index::class)->name('employees.index');
    Route::get('/bookings', \App\Livewire\Bookings\Index::class)->name('bookings.index');
    Route::get('/pos', \App\Livewire\POS\Index::class)->name('pos.index');
    Route::get('/sales/{id}/receipt', [\App\Http\Controllers\ReceiptController::class, 'print'])->name('sales.receipt');
    Route::get('/reports', \App\Livewire\Reports\Index::class)->name('reports.index');
    Route::get('/reports/print', [\App\Http\Controllers\PrintReportController::class, 'print'])->name('reports.print');

    Route::post('/logout', function (AuthContract $authService) {
        $authService->logout();
        return redirect()->route('login');
    })->name('logout');
});
