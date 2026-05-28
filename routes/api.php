<?php

use App\Http\Controllers\MemberController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/students', [StudentController::class, 'list']);
    Route::post('add', [StudentController::class, 'addStudent']);
    Route::put('update', [StudentController::class, 'updateStudent']);
    Route::delete('delete-student/{id}', [StudentController::class, 'deleteStudent']);
    Route::get('search-student/{name}', [StudentController::class, 'searchStudent']);
    Route::resource('member', MemberController::class);
});

Route::post('signup', [UserAuthController::class, 'signUp']);
Route::post('login', [UserAuthController::class, 'login']);
