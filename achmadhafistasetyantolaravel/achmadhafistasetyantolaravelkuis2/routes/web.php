<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;

// Redirect root ke halaman kursus
Route::get('/', function () {
    return redirect()->route('courses.index');
});

// Resource routes untuk Category (CRUD lengkap)
Route::resource('categories', CategoryController::class);

// Resource routes untuk Course (CRUD lengkap)
Route::resource('courses', CourseController::class);

/*
Route yang dibuat otomatis oleh resource:
  GET    /categories           → categories.index
  GET    /categories/create    → categories.create
  POST   /categories           → categories.store
  GET    /categories/{id}      → categories.show
  GET    /categories/{id}/edit → categories.edit
  PUT    /categories/{id}      → categories.update
  DELETE /categories/{id}      → categories.destroy
  (sama untuk /courses)
*/
