<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Accounting\ReceiptsController;
use App\Http\Controllers\Admin\Accounting\PaymentsController;
use App\Http\Controllers\Admin\Accounting\LoansController;

Route::group(['middleware' => ['web', 'admin']], function () {

    Route::get('accounting', function () {
        return 'Accounting Dashboard';
    })->name('admin.accounting.dashboard');

    Route::get('accounting/receipts', [ReceiptsController::class, 'index'])
        ->name('admin.accounting.receipts.index');

    Route::get('accounting/payments', [PaymentsController::class, 'index'])
        ->name('admin.accounting.payments.index');

    Route::get('accounting/loans', [LoansController::class, 'index'])
        ->name('admin.accounting.loans.index');

});