<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController; 
use App\Http\Controllers\LessonController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('courses', CourseController::class);
Route::resource('lessons', LessonController::class);


Route::get('courses/{id}/add-lesson', [CourseController::class, 'addLesson'])->name('courses.addLesson');