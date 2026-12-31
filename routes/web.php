<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\http\Controllers\MenuCategoryController;
use App\http\Controllers\MenuItemController;
use App\http\Controllers\RestaurantController;

Route::get('/', function () {
    return Inertia::render('Home');
});


Route::get('/menu/categories',[MenuCategoryController::class,'index'])->name('menu.categories.index');
Route::post('/menu/categories',[MenuCategoryController::class,'store'])->name('menu.categories.store');
Route::put('/menu/categories/{category}',[MenuCategoryController::class,'update'])->name('menu.categories.update');
Route::delete('/menu/categories/{category}',[MenuCategoryController::class,'destroy'])->name('menu.categories.delete');

Route::get('menu/items',[MenuItemController::class,'index'])->name('menu.items.index');
Route::post('menu/items',[MenuItemController::class,'store'])->name('menu.items.store');
Route::put('menu/items/{item}',[MenuItemController::class,'update'])->name('menu.items.update');
Route::delete('menu/items/{item}',[MenuItemController::class,'destroy'])->name('menu.items.delete');

Route::get('/restaurant',[RestaurantController::class,'index'])->name('restaurant.index');
Route::post('/restaurant',[RestaurantController::class,'store'])->name('restaurant.store');
