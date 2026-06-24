<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;





class ArticleController extends Controller
{
    //semplice vista per crear articolo

    public function create(){
        return view('articles.create');
    }


// FN per la lista completa da vedere/ pagina index

    public function index()

    
    
    {
// metto chiamata al DB-> MA con LIVEWIRE E COMPONENTS, OPERAZIONE va ad una vista back-end 
    // $articles = Article::all();



        return view('articles.index');
    }


// CAMBI I PARAMETRI


// funzione mostra

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }


// funzione modifica

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }
}
