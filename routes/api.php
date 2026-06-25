<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterItemController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\External\ERPSyncController;

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');


Route::middleware('auth:api')->prefix('/item')->name('item.')->group(function () {
    Route::get('/get', [MasterItemController::class, 'getItem'])->name('get'); 
    Route::get('/get-detail/{item_code}', [MasterItemController::class, 'getDetailItem'])->name('get.detail'); 
    Route::get('/search', [MasterItemController::class, 'searchItem'])->name('search'); 
    Route::post('/create', [MasterItemController::class, 'createItem'])->name('create'); 
    Route::put('/update/{item_code}', [MasterItemController::class, 'updateItem'])->name('update'); 
});

Route::middleware('auth:api')->prefix('/stock')->name('stock.')->group(function () {
    Route::post('/goods-receipt', [StockController::class, 'goodsReceipt'])->name('goods.receipt');
    Route::post('/goods-issue', [StockController::class, 'goodsIssue'])->name('goods.issue');
    Route::post('/transfer-warehouse', [StockController::class, 'transferWarehouse'])->name('transfer.warehouse');
});

Route::middleware('auth:api')->get('/sync-process', [ERPSyncController::class, 'syncProcess'])->name('sync.process');
