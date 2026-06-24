
    <div class="row my-5">

{{-- con il metodo live; vedo a display --}}

        <input wire:model.live="search" type="text" placeholder="cerca tra postr.." class="mb-4 mt-5">
    
    {{-- colegato a basrra di ricerca per eventuali posts a visione; --}}
    
        @if(session()->has('alert'))
<div class="alert alert-warning">
    {{ session('alert') }}
</div>

    @endif

    {{-- fine ricerca sessione dei posts --}}
    @foreach ($posts as $post )
<div class="col-12 col-md-4 mb-5">
    

<div class="card mx-auto" style="width: 200px; height: 300px;">
    

<div class="card-body">
    <h4 class="card-title">{{ $posts->title }}</h4>


    <div class="row justify-content-center align-items-center">

        <p>{{ $posts->content }}</p>
    </div>
</div>
</div>


</div>        
    @endforeach
    
    
    
    
    
    
    
    
    
    
    
    </div>
