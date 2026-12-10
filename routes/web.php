<?php

use App\Http\Controllers\DiaryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ToDoController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/why', function () {
        return view('why');
    });

    Route::get('/boss', function () {
        return view('boss');
    });

    Route::get('/todos', [ToDoController::class, 'index']);
    Route::get('/todos/create', [ToDoController::class, 'create']);
    Route::get('/todos/{todo}', [ToDoController::class, 'show']);
    Route::post('/todos', [ToDoController::class, 'store']);
    Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit']);
    Route::put('/todos/{todo}', [ToDoController::class, 'update']);

    Route::get('/diaries', [DiaryController::class, 'index']);
    Route::get('/diaries/create', [DiaryController::class, 'create']);
    Route::get('/diaries/{diary}', [DiaryController::class, 'show']);
    Route::post('/diaries', [DiaryController::class, 'store']);
    Route::get('/diaries/{diary}/edit', [DiaryController::class, 'edit']);
    Route::put('/diaries/{diary}', [DiaryController::class, 'update']);
});