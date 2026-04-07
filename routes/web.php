<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterCustomerController;
use App\Http\Controllers\PurchaseOrderHeaderController;
use App\Http\Controllers\PurchaseOrderDetailController;

Route::get('/', function () {
    return redirect()->route('orders.index');
});

Route::resource('customers', MasterCustomerController::class)->parameters([
    'customers' => 'customer:cust_id',
]);

Route::resource('orders', PurchaseOrderHeaderController::class)->parameters([
    'orders' => 'order:doc_id',
]);

Route::resource('orders.details', PurchaseOrderDetailController::class)->parameters([
    'orders' => 'order:doc_id',
    'details' => 'detail:trans_id',
]);
