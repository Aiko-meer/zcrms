<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TribeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LandingpageController;

Route::get('/', [LandingpageController::class, 'index'])->name('index');
Route::get('/aboutus', [LandingpageController::class, 'about'])->name('about');
Route::get('/recipe/{id}', [LandingpageController::class, 'recipe'])->name('recipe.view');
Route::post('/recipe/comment', [LandingpageController::class, 'comment'])->name('recipe.comment');
Route::get('/recipes/search', [LandingpageController::class, 'recipesearch'])->name('recipes.search');




//admin
Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.index')->middleware('auth');

Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/login', [AdminController::class, 'validate'])->name('admin.validate');
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
Route::post('/comments/read/{id}', [AdminController::class, 'markRead']);

//About page
Route::get('/about', function () {
    return view('aboutus');
})->name('aboutus');


//Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');



//recipe post
Route::get('/recipe', [RecipeController::class, 'index'])->name('recipe.index')->middleware('auth');
Route::get('/recipe/details/{id}', [RecipeController::class, 'show'])->name('recipe.show')->middleware('auth');
Route::put('/recipe/details/{id}', [RecipeController::class, 'update'])->name('recipe.update')->middleware('auth');
Route::post('/recipe/store', [RecipeController::class, 'store'])->name('recipe.store')->middleware('auth');
Route::delete('/recipe/{id}', [RecipeController::class, 'destroy'])->name('recipe.destroy')->middleware('auth');
Route::delete('/comments/delete/{id}', [RecipeController::class, 'delete'])->name('comments.delete');




//tribe category
Route::get('/tribe', [TribeController::class, 'index'])->name('tribe.index')->middleware('auth');
Route::post('/tribe/store', [TribeController::class, 'store'])->name('tribe.store')->middleware('auth');
Route::put('/tribe/{id}', [TribeController::class, 'update'])->name('tribe.update')->middleware('auth');


//user list
Route::get('/users/table', [UserController::class, 'index'])->name('users.index')->middleware('auth');
Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('auth');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('auth');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


//landing page 
//recipe
Route::get('/recipepost', function () {
    return view('recipe');
})->name('recipepost');
