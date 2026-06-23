<?php
// FUNZIONI METODI CHIAMATI ACTIONS, IN FINE OTTERRAI IL RENDER!!
namespace App\Livewire;

use Livewire\Component;


// Counter è un componente del livewire counter e gestisce le 4 azioni che hanno come identificazione : increse/decrese,
//increseByNumber e decreseByNumber($n)   , hanno parametri e quindi la carattristiche di incremento o decremento;
// variabili inizializzate con il $ il php, crei la dinamicità a 


// nei modelli esiste incapsulo e visibilità dati, nascondi al'interno dettagli d'un oggetto, proteggi i dati appartenenti;

// extends favorisce questo sistema dell'ered.  flusso per le propr. e metodi, riuso del codice, (cl.figli eredita da cl.padre propr. e metodi.)
class Counter extends Component
{

//proprietà public : metodo accessibile  d'ovunque. ( da interno ed esterno classe) Livewire la sincronizza in automatico con le view

//valore / contatore
public int $counter= 0;
// o anche, solo public $count = 0;

// AZIONE INCREMENTA (+1)!

public function increase(): void{
    $this->counter++;
}
    // AZIONE -1
    public function decrease(): void
    {
        $this->counter--;
    }



    // od anche maggiore spoecifico riguardi oggetto; // public function decrement()
    // {
    //     $this->count--;
    // }




    // PARAMETRO CHE PASSO A VIEW, AZIONE CON +X

    public function increaseByNumber(int $number): void {

$this->counter += $number;

}
    // AZIONE -X
    public function decreaseByNumber(int $number): void
    {

        $this->counter -= $number;
    }




    // funzione come ultima, restituisce 1 view di componente
    public function render()
    {
        return view('livewire.counter');
    }
}
