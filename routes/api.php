<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/task')
       ->controller(TaskController::class)
       ->group(function(){
           Route::get('/', 'index');
           Route::get('/{task}', 'show');
           Route::post('/store', 'store');
           Route::put('/{task}', 'update');
            Route::put('/{task}/updateStatus', 'updateTaskStatus');
           Route::delete('/{task}', 'delete');
       });
