<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\DiaryController;


=======
>>>>>>> c86e6a63480e67ac9f92f927abeef470fd48f73a

Route::get('/', function () {
    return view('welcome');
});

Route::get('/why', function () {
    return view('why');
});

<<<<<<< HEAD
Route::get('/Diary', function () {
    return view('diary');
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






=======

Route::get('/boss', function () {
    return view('boss');
});
>>>>>>> c86e6a63480e67ac9f92f927abeef470fd48f73a
