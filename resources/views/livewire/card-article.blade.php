<div>
   {{-- IMPOSTATA CARD ARTICOLO dapprima a show.blade a componente di livewire  --}}

<div class="container mt-5 d-flex justify-content-center">
    <div class="row">
        <div class="col-12 col-md-6">

<div class="card border-info shadow" style="width: 20rem;">
  <div class="card-body text-center">
    <h5 class="card-title text-primary">{{ $article->title }}</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">{{ $article->subtitle }}</h6>
    <p class="card-text">{{ $article->body }}</p>
    <a href="{{ route('articles.index') }}" class="card-link">Torna Indietro</a>
    <a href="#" class="card-link">Another link</a>
  </div>
</div>
      </div>
    </div>
</div>


</div>
