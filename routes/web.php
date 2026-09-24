<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\http\Controllers\MenuCategoryController;

Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/menu/categories',[MenuCategoryController::class,'index'])->name('menu.categories.index');
Route::post('/menu/categories',[MenuCategoryController::class,'store'])->name('menu.categories.store');
Route::put('/menu/categories/{category}',[MenuCategoryController::class,'update'])->name('menu.categories.update');
Route::delete('/menu/categories/{category}',[MenuCategoryController::class,'destroy'])->name('menu.categories.delete');
