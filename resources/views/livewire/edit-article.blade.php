<div>
   {{-- COMPONENTE DI CARTELLA LIVEWIRE --}}


   {{-- @dd($article) --}}
<div>

    <div class="container-fulid  my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
{{-- al attributo form inserimento di un sostitutivo del action,
 fa 1 fnz (ex.store, save;--)  COLLEGO UNA COLLECTION!--}}


 @if (session('message'))  
   <div class="alert alert-success">     
       {{ session('message') }}  
      </div>
      @endif 
            
<form class="d-flex shadow p-5 rounded-5 bg-secondary" wire:submit="updateArticle">


                
                {{--    TITOLO --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo: </label>
                        <input wire:model="title" type="text" class="form-control" id="title" >
                <div> @error('title') {{ $message }} @enderror</div>
                    </div>

                    {{-- SOTTOTITOLO --}}
                      <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo: </label>
                        <input  wire:model="subtitle" type="text" class="form-control" id="subtitle" >
                <div> @error('subtitle') {{ $message }} @enderror</div>
                    </div>

                    {{-- TEXT-AREA --}}
                       <div class="mb-3">
                        <label for="body" class="form-label">Textarea </label>Corpo articolo:
                        <textarea  wire:model="body" name="body" class="form-control" id="body" cols="20" rows="10" ></textarea>
                <div> @error('body') {{ $message }} @enderror</div>
                   
                  
                    <button type="submit" class="btn btn-primary">Inserisci l'Articolo</button>
                </form>
            </div>


{{-- form frnt-end!  tutto di livello publico , che no andiamo a scrivere action, metod, csrf,.. compito della requeeste, ma questi a gestire processi e generando request--}}


        </div>
    </div>
</div>














</div>
