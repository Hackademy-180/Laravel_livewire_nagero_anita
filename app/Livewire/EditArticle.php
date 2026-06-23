<?php

namespace App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;
class EditArticle extends Component
{

    #[Validate('required', message: 'Il titolo è obbligatorio')]
    #[Validate('required|min:5', message: 'Il titolo è troppo corto')]

    public $title;
    #[Validate('required|min:3')]
    public $subtitle;
    #[Validate('required|min:3')]
    public $body;

    public $article;


    // VALORIZZARE DEGLI ATTRIBUTI NELLA VISUALIZZAZIONE DEL COMPONENTE
    public function mount()
    {
        $this->title = $this->article->title;
        $this->subtitle = $this->article->subtitle ;
        $this->body = $this->article->body;  
    }

    public function render()
    {

    // meotdo errato : $this->title = $this->$article->title;
    //   presa metodo mounth. 



        return view('livewire.edit-article');
    }


    public function updateArticle()
    {
        $this->validate();
        // Article::create([

        //     'title' => $this->title,
        //     'subtitle' => $this->subtitle,
        //     'body' => $this->body,

        // ]);



$this->article->update([
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'body' => $this->body,
   ]);

// $this->clearForm();
        $this->reset();

        // CONCATENDO ALTRE OP DENTRO LA STSSA FN

        session()->flash('message', 'Articolo aggiornato con successo!');
    }




}
