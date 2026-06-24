<?php

namespace App\Livewire;

use App\Models\Article;

use Livewire\Attributes\Validate;
use Livewire\Component;





class CreateArticle extends Component
{

    // #[Validate('required|min:5', message: 'Il titolo è troppo corto')]


    #[Validate(['required', 'min:5'], message: ['required'=> 'Il titolo è obbligatorio',
    'min'=>'Il titolo ha per oblligo 5 caratteri'])]
    public $title;

    #[Validate(['required', 'min:3'])]
    public $subtitle;

    #[Validate(['required', 'min:3'])]
    public $body;



    // associo al campo input /Valore che Ut inserisce e valorizzare i  valori publici con ciò che noi faremo di riempimento, 
    // livewire ha un modo di associare 
    // comp- tag.input ad 1 attributo di livewire,direttiva 
    // ed è wire:model:permette l'associazione di un attributo che nostro, valorizzare i campi input con le PROPIETA'!
    // wire_model  COLLEGO ATTRIBUTI fa da gancio per valorizzare attrib publici del form





    public function store(){
$this->validate();
Article::create([

            'title' =>$this->title,
            'subtitle' => $this->subtitle,
            'body' => $this->body,

]);

$this->clearForm();

// CONCATENDO ALTRE OP DENTRO LA STSSA FN

session()->flash('message', 'Articolo creato con successo!');
}


// + FUNZIONI: OBBIETTIVO = SEO ; Separetion Of Concern

protected function clearForm(){
    
    $this->title = "";
    $this->subtitle = "";
    $this->body= "";

// oltre a reset crei questo
}
























    public function render()
    {
        return view('livewire.create-article');
    }
}









// fornm bkend   questo form gestira la request istruendo il database, 