<?php


use App\Livewire\Counter;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;



Route::get('/', [PublicController::class, 'homepage'])->name('homepage');



Route::get('articles/create', [ArticleController::class,'create'])->name('articles.create');


Route::get('articles/index', [ArticleController::class, 'index'])->name('articles.index');


// Rotta per il contatore

Route::get('/counter', Counter::class)->name('counter');



// Rotta parametrica con METODO SHOW collegata ad ArticleController

Route::get('articles/show{article}', [ArticleController::class, 'show'])->name('articles.show');
