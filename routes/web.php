<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ExpenseController;

Route::get('/', [ExpenseController::class,'index']);
Route::post('/expense', [ExpenseController::class,'store']);
Route::get('/calculate', [ExpenseController::class,'calculate']);
Route::get('/reset', [ExpenseController::class,'reset']);

Route::get('/expense/delete/{index}', [ExpenseController::class,'deleteExpense']);