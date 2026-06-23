<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;



// PER LA FUNZIONE DI ELIMINARE ARTICOLO DA TABELLA, COMPONENTE MODELLO


class TableArticle extends Component
{

// DEPENDENCY INJECTION elimino dal database, 

public function destroy(Article $article){

// funzione legata a table-article.blade al bottone di eliminazione
$article->delete();
}




    public function render()
    {


         $articles = Article::all();


        return view('livewire.table-article', compact('articles'));
    }
}
