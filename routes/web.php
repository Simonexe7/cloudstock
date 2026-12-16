<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CloudStock\{DashboardController,InventoryController,StockTransferController};
use App\Http\Controllers\CloudStock\{BranchController,CategoryController,ProductController,UserController,ReportController};
Route::get('/',fn()=>auth()->check()?redirect()->route('dashboard'):redirect()->route('login'));
Route::middleware(['auth'])->group(function(){
 Route::get('/dashboard',DashboardController::class)->name('dashboard');
 Route::middleware('role:Owner')->group(function(){Route::resource('branches',BranchController::class)->except('show');Route::resource('users',UserController::class)->except('show','destroy');});
 Route::middleware('role:Owner|Admin')->group(function(){Route::resource('categories',CategoryController::class)->except('show');Route::resource('products',ProductController::class)->except('show');Route::get('/reports',[ReportController::class,'index'])->name('reports.index');});
 Route::get('/inventory',[InventoryController::class,'index'])->name('inventory.index');
 Route::post('/inventory/adjust',[InventoryController::class,'adjust'])->middleware('role:Owner|Admin|Staff')->name('inventory.adjust');
 Route::get('/transfers',[StockTransferController::class,'index'])->name('transfers.index');
 Route::post('/transfers',[StockTransferController::class,'store'])->middleware('role:Owner|Admin|Staff')->name('transfers.store');
 Route::post('/transfers/{transfer}/ship',[StockTransferController::class,'ship'])->middleware('role:Owner|Admin|Staff')->name('transfers.ship');
 Route::post('/transfers/{transfer}/receive',[StockTransferController::class,'receive'])->middleware('role:Owner|Admin|Staff')->name('transfers.receive');
});
require __DIR__.'/auth.php';
