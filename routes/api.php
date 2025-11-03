<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

const ID_PATH = '/{id}';
const EXCEL_PATH = '/export/excel';
const PDF_PATH = '/export/pdf';

Route::middleware('auth:api')->group(function () {

    Route::prefix('profiles')->group(function () {
        Route::get('/', [ProfileController::class, 'index']);
        Route::post('/', [ProfileController::class, 'store']);
        Route::get(ID_PATH, [ProfileController::class, 'show']);
        Route::delete(ID_PATH, [ProfileController::class, 'destroy']);
        Route::patch(ID_PATH, [ProfileController::class, 'patch']);
        Route::put(ID_PATH, [ProfileController::class, 'update']);
        Route::get(EXCEL_PATH, [ProfileController::class, 'exportExcel']);
        Route::get(PDF_PATH, [ProfileController::class, 'exportPDF']);
    });


    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::post('/', [ProductController::class, 'store']);
        Route::get(ID_PATH, [ProductController::class, 'show']);
        Route::patch(ID_PATH, [ProductController::class, 'patch']);
        Route::put(ID_PATH, [ProductController::class, 'update']);
        Route::delete(ID_PATH, [ProductController::class, 'destroy']);

        Route::get(EXCEL_PATH, [ProductController::class, 'exportExcel']);
        Route::get(PDF_PATH, [ProductController::class, 'exportPDF']);
    });

    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get(ID_PATH, [UserController::class, 'show']);
        Route::patch(ID_PATH, [UserController::class, 'patch']);
        Route::put(ID_PATH, [UserController::class, 'update']);
        Route::delete(ID_PATH, [UserController::class, 'destroy']);

        Route::get(EXCEL_PATH, [UserController::class, 'exportExcel']);
        Route::get(PDF_PATH, [UserController::class, 'exportPDF']);
    });
});

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
     Route::get('recover/{email}', [AuthController::class, 'recover']);
});
