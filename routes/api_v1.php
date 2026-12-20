<?php

use App\Http\Controllers\Api\V1\MainController;
use App\Services\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::get('/status', [MainController::class, 'status']);

Route::get('/categories', [MainController::class, 'listCategories']);
Route::get('/products', [MainController::class, 'listproducts']);
Route::get('/movements', [MainController::class, 'listMovements']);

Route::get('/categories/{id}',[MainController::class,'getCategory']);
Route::get('/products/{id}',[MainController::class,'getProducts']);

Route::get('/categories/{id}/products',[MainController::class,'getProductsByCategory']);

Route::post('/categories/create',[MainController::class, 'CreateCategory']);
Route::post('/products/create',[MainController::class, 'CreateProduct']);
Route::post('/movements/create',[MainController::class, 'CreateMovements']);

Route::put('/categories/{id}/update',[MainController::class, 'updateCategory']);
Route::put('/products/{id}/update',[MainController::class, 'updateProduct']);
Route::put('/movements/{id}/update',[MainController::class, 'updateMovements']);


Route::delete('/movement/{id}/delete',[MainController::class, 'deleteMovement']);
Route::delete('/product/{id}/delete',[MainController::class, 'deleteProduct']);
Route::delete('/category/{id}/delete',[MainController::class, 'deleteCategory']);

