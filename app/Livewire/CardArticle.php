<?php

namespace App\Livewire;

use Livewire\Component;

class CardArticle extends Component
{



    // Laravel passa $article al componente Livewire/riceve variabile!
    public $article;


    public function render()
    {
        return view('livewire.card-article');
    }
}
