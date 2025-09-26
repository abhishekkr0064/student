<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// For Student Creation
Route::get('/Students/create',[StudentController::class,'create'])->name('Students.create');
Route::post('/Students',[StudentController::class,'store'])->name('Students.store');

// For Student List
Route::get('/',[StudentController::class,'index'])->name('Students.index');

// For Student Edit
Route::get('/Students/{student}/edit',[StudentController::class,'edit'])->name('Students.edit');
Route::put('Students/{student}',[StudentController::class,'update'])->name('Students.update');

// For Student Delete
Route::delete('/Students/{student}',[StudentController::class,'destroy'])->name('Students.destroy');

//For Student Search
Route::get('/Students',[StudentController::class,'search'])->name('Students.search');
