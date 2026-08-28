<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VenueFacilityController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\FieldFacilityController;
use App\Http\Controllers\FieldTypeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerController; // ✅ TAMBAHKAN INI

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => 'prevent'], function(){
    Route::get('/', [HomeController::class, 'index'])->name('landing');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/detail/field/{id}', [FieldTypeController::class, 'detailField'])->name('detail.field');
    Auth::routes();

    Route::group(['middleware' => 'auth'], function(){
        // ============================================
        // CUSTOMER ROUTES
        // ============================================
        Route::get('/transactions', [TransactionController::class, 'index'])->name('customer.transactions');
        Route::get('/booking/success/{id}', [TransactionController::class, 'success'])->name('customer.booking.success');
        Route::get('/transaction/cancel/{id}', [TransactionController::class, 'transactionCancel'])->name('customer.cancel.transaction');
        
        // Route Upload Form (Halaman Upload)
        Route::get('/customer/upload/{id}', [TransactionController::class, 'uploadForm'])->name('customer.upload.form');
        
        // Route Upload Bukti (Proses Upload)
        Route::post('/transaction/pay/{id}', [TransactionController::class, 'transactionPay'])->name('customer.pay.transaction');
        
        Route::post('/book', [TransactionController::class, 'store'])->name('customer.book.now');
        Route::get('/pay', [PaymentController::class, 'index'])->name('customer.pay');
        Route::post('/invoice', [PaymentController::class, 'invoice'])->name('customer.invoice');
        Route::post('/payment/proof/upload', [PaymentController::class, 'uploadProof'])->name('upload.proof');
        Route::get('/transaction/proof/{id}', [TransactionController::class, 'transactionProof'])->name('transaction.proof');
        Route::get('/transaction/proof/print/{id}', [PaymentController::class, 'transactionProofPrint'])->name('transaction.proof.print');

        // ============================================
        // ADMIN ROUTES
        // ============================================
        Route::group(['middleware' => 'admin'], function(){
            // Dashboard & Logs
            Route::get('/admin', [HomeController::class, 'admin'])->name('admin.home');
            Route::get('/admin/logs', [TransactionController::class, 'logs'])->name('admin.logs');

            // ============================================
            // ADMIN - MANAJEMEN TRANSAKSI
            // ============================================
            Route::get('/admin/transactions', [TransactionController::class, 'adminTransactions'])->name('admin.transactions');
            Route::get('/admin/transactions/{id}', [TransactionController::class, 'adminTransactionDetail'])->name('admin.transactions.detail');
            Route::put('/admin/transactions/{id}/status', [TransactionController::class, 'adminUpdateStatus'])->name('admin.transactions.status');
            Route::put('/admin/transactions/confirm/{id}', [TransactionController::class, 'confirmBooking'])->name('admin.transactions.confirm');
            Route::put('/admin/transactions/checkout/{id}', [TransactionController::class, 'adminCheckout'])->name('admin.transactions.checkout');
            Route::delete('/admin/transactions/{id}', [TransactionController::class, 'adminDeleteTransaction'])->name('admin.transactions.delete');
            
            // Export Excel
            Route::get('/admin/transactions/export', [TransactionController::class, 'exportExcel'])->name('admin.transactions.export');

            // ============================================
            // ADMIN - LAPORAN PDF
            // ============================================
            Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
            Route::get('/admin/reports/pdf', [ReportController::class, 'generatePDF'])->name('admin.reports.pdf');
            Route::get('/admin/reports/single/{id}', [ReportController::class, 'singleTransactionPDF'])->name('admin.reports.single.pdf');

            // ============================================
            // ADMIN - CRUD LAPANGAN
            // ============================================
            Route::resource('field', FieldController::class)->except('destroy');
            Route::get('/field/delete/{id}', [FieldController::class, 'destroy'])->name('field.delete');

            // ============================================
            // ADMIN - CRUD TIPE LAPANGAN
            // ============================================
            Route::resource('fieldtype', FieldTypeController::class)->except('destroy');
            Route::get('/fieldtype/delete/{id}', [FieldTypeController::class, 'destroy'])->name('fieldtype.delete');

            // ============================================
            // ADMIN - CRUD FASILITAS LAPANGAN
            // ============================================
            Route::resource('fieldfacility', FieldFacilityController::class)->except('destroy');
            Route::get('/fieldfacility/delete/{id}', [FieldFacilityController::class, 'destroy'])->name('fieldfacility.delete');

            // ============================================
            // ADMIN - CRUD FASILITAS VENUE
            // ============================================
            Route::resource('venuefacility', VenueFacilityController::class)->except('destroy');
            Route::get('/venuefacility/delete/{id}', [VenueFacilityController::class, 'destroy'])->name('venuefacility.delete');

            // ============================================
            // ADMIN - DATA PELANGGAN
            // ============================================
            Route::get('/admin/customers', [CustomerController::class, 'index'])->name('admin.customers.index');
            Route::get('/admin/customers/{id}', [CustomerController::class, 'show'])->name('admin.customers.show');
            Route::get('/admin/customers/{id}/edit', [CustomerController::class, 'edit'])->name('admin.customers.edit');
            Route::put('/admin/customers/{id}', [CustomerController::class, 'update'])->name('admin.customers.update');
            Route::delete('/admin/customers/{id}', [CustomerController::class, 'destroy'])->name('admin.customers.delete');
            Route::get('/admin/customers/{id}/transactions', [CustomerController::class, 'transactions'])->name('admin.customers.transactions');
        });
    });
});