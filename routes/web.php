<?php


use App\Livewire\Counter;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
// use App\Livewire\CreateArticle;
// use App\Livewire\TableArticle;
//use App\Livewire\EditArticle;

// Rotta homepage
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');


// Metodo diretto e no Controller:

// Route::get('/articles/create', CreateArticle::class)->name('articles.create');

Route::get('articles/create', [ArticleController::class,'create'])->name('articles.create');


// Altrettando Metodo Corretto per visione articoli, tramite import e rimozione del routing controller:
// Route::get('/articles', TableArticle::class)->name('articles.index');

Route::get('articles/index', [ArticleController::class, 'index'])->name('articles.index');


// Rotta per il contatore

Route::get('/counter', Counter::class)->name('counter');



// Rotta parametrica con METODO SHOW collegata ad ArticleController

Route::get('articles/show/{article}', [ArticleController::class, 'show'])->name('articles.show');



// Route::get('/articles/edit/{article}', EditArticle::class)
//     ->name('articles.edit');

Route::get('/articles/edit/{article}', [ArticleController::class, 'edit'])
    ->name('articles.edit');



    Route::get('posts', [PublicController::class,'posts'])->name('posts');