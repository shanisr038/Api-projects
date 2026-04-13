<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('students',[StudentController::class,'index']);

Route::post('add-students',[StudentController::class,'addStudent']);
Route::put('update-students',[StudentController::class,'updateStudent']);
Route::delete('delete-students/{id}',[StudentController::class,'deleteStudent']);
Route::get('search-students/{name}',[StudentController::class,'searchStudent']);