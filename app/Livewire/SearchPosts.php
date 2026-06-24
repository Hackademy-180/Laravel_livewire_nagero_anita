<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;



// CLASSE
class SearchPosts extends Component
{


// ATTRIBUTO PUBLICO, CON STRINGA CON CAMPO VUOTO


public $search = "";

    public function render()
    {

// funzione ciclo per funzionare la barra di ricerca;

    if(!$this->search){

        $posts = Post::all();

        // otherwise:
}else{
// con ricerca get;circondato da percentuali come unica stringa alla ricerca e con metodo di concatenazione; 
// DETTAGLI; SE NEL CASO HAI UNA RICERCA;
// ALTRO CICLO IMMESSO; Query- da verificarsi esistenza; 
if(!Post::where('title', 'like', '%' .$this->search. '%' )->exists()){

// Quindi; se non ci sono: 
$posts = Post::all();
session()->flash('alert', 'Nessun post che corrisponda a ricerca!');
// otherwise, altrimenti...Se;..
}else{

    
    $posts = Post::where('title', 'like', '%' . $this->search . '%')->get;
    }
    }

    // Collegare a ricerca dei post un altro ciclo;





        return view('livewire.search-posts', compact('posts'));
    }
}
