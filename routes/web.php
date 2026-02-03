<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodosController;
use App\Http\Controllers\NotesController;

Route::get('/', function () {
    // return view('welcome');
    return 'Hello World';
 
});

Route::get('/todo-list',[TodosController::class, 'viewTodo']);
Route::post('/store-todo',[TodosController::class, 'storeTodo']);
Route::get('/edit-todo/{id}',[TodosController::class, 'editTodo']);
Route::post('/update-todo/{id}',[TodosController::class, 'updateTodo']);
Route::get('/delete-todo/{id}',[TodosController::class, 'deleteTodo']);

//Notes routes
Route::get('/note-list',[NotesController::class, 'viewNoteList']);
Route::post('/store-note',[NotesController::class, 'storeNote']);
Route::get('/edit-note/{id}',[NotesController::class, 'editNote']);
Route::post('/update-note/{id}',[NotesController::class, 'updateNote']);
Route::get('/delete-note/{id}',[NotesController::class, 'deleteNote']);

//Authentication routes
Route::get('/login',[AuthController::class, 'login']);
Route::post('/login',[AuthController::class, 'loginPost']);
Route::get('/register',[AuthController::class, 'register']);
Route::post('/register',[AuthController::class, 'registerPost']);