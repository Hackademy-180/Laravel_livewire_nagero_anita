<div>
{{-- spostata logica da controller a componente, provo a vedere il risulto a video --}}
    {{-- @dd(articles) --}}
    {{-- Stop trying to control. --}}


<div class="container my-5 mt-4 d-flex justify-content-center">

  <div class="row">
      <h1 class="text-center mb-4">Lista Articoli</h1>
      

        <div class="col-12 col-md-10">



    <table class="table table-success table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Titolo</th>
      <th scope="col">Sottotitolo</th>
      <th scope="col">Gestisci</th>
    
    {{-- metto ad una vista show il body! --}}
    
    </tr>
  </thead>


  <tbody>
@foreach ( $articles as $article )
    

    <tr>
        <th scope="row">{{ $article->id }}</th>
        <td>{{ $article->title }}</td>
        <td>{{ $article->subtitle }}</td>
        <td>



            {{-- bottnìoni collegati alla card di show- sistema 'crud' --}}
<a class="btn btn-info" href="{{ route('articles.show', compact('article')) }}">Mostra</a>


{{-- bottone modifica da collegare e cambiare dunque a link accessibile --}}
<a href="{{ route('articles.edit', compact('article')) }}" class="btn btn-warning">Modifica</a>


{{-- BOTTONE ELIMINA CON IL METODO DESTROY PER RIMUOVERE ELEM. --}}
<button wire:click="destroy({{$article }})" class="btn btn-danger">Elimina</button>

        </td>
    </tr>
    


    @endforeach
  </tbody>
</table>
</div>



      </div>
    </div>
</div>



